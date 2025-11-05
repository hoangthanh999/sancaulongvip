<?php
class CartController
{
    private $orderModel;
    private $productModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->productModel = new Product();
    }

    // Trang giỏ hàng
    public function index()
    {
        $cart = $_SESSION['cart'] ?? [];
        $total = 0;
        $errors = [];

        // Kiểm tra và cập nhật thông tin sản phẩm
        foreach ($cart as $key => $item) {
            if ($item['type'] === 'PRODUCT') {
                $product = $this->productModel->getById($item['id']);

                if (!$product) {
                    unset($_SESSION['cart'][$key]);
                    $errors[] = "Sản phẩm '{$item['name']}' không còn tồn tại";
                    continue;
                }

                // Cập nhật giá mới nhất
                $_SESSION['cart'][$key]['price'] = $product['price'];
                $_SESSION['cart'][$key]['name'] = $product['name'];

                // Kiểm tra tồn kho
                if ($product['stock'] < $item['quantity']) {
                    $_SESSION['cart'][$key]['quantity'] = $product['stock'];
                    $errors[] = "Số lượng '{$product['name']}' đã được điều chỉnh theo tồn kho";
                }
            }

            $total += $_SESSION['cart'][$key]['price'] * $_SESSION['cart'][$key]['quantity'];
        }

        $cart = $_SESSION['cart'] ?? [];

        if (!empty($errors)) {
            $_SESSION['cart_errors'] = $errors;
        }

        require_once 'views/cart/index.php';
    }

    // Cập nhật số lượng
    public function update()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        $itemKey = $_POST['item_key'] ?? null;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if (!$itemKey || !isset($_SESSION['cart'][$itemKey])) {
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy sản phẩm']);
            exit;
        }

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$itemKey]);
            echo json_encode(['success' => true, 'message' => 'Đã xóa sản phẩm']);
            exit;
        }

        $item = $_SESSION['cart'][$itemKey];

        // Kiểm tra tồn kho nếu là sản phẩm
        if ($item['type'] === 'PRODUCT') {
            if (!$this->productModel->checkStock($item['id'], $quantity)) {
                echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho']);
                exit;
            }
        }

        $_SESSION['cart'][$itemKey]['quantity'] = $quantity;

        $total = 0;
        foreach ($_SESSION['cart'] as $cartItem) {
            $total += $cartItem['price'] * $cartItem['quantity'];
        }

        echo json_encode([
            'success' => true,
            'message' => 'Đã cập nhật giỏ hàng',
            'item_total' => number_format($item['price'] * $quantity, 0, ',', '.') . 'đ',
            'total' => number_format($total, 0, ',', '.') . 'đ'
        ]);
    }

    // Xóa khỏi giỏ hàng
    public function remove()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        $itemKey = $_POST['item_key'] ?? null;

        if ($itemKey && isset($_SESSION['cart'][$itemKey])) {
            $itemName = $_SESSION['cart'][$itemKey]['name'];
            unset($_SESSION['cart'][$itemKey]);

            $cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));

            echo json_encode([
                'success' => true,
                'message' => "Đã xóa '{$itemName}' khỏi giỏ hàng",
                'cart_count' => $cartCount
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy sản phẩm']);
        }
    }

    // Trang thanh toán
    public function checkout()
    {
        $cart = $_SESSION['cart'] ?? [];

        if (empty($cart)) {
            $_SESSION['error'] = 'Giỏ hàng trống';
            header('Location: /cart');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'] ?? null;

            if (!$userId) {
                $_SESSION['redirect_after_login'] = '/cart/checkout';
                $_SESSION['error'] = 'Vui lòng đăng nhập để tiếp tục';
                header('Location: /login');
                exit;
            }

            $promotionCode = $_POST['promotion_code'] ?? null;
            $paymentMethod = $_POST['payment_method'] ?? null;
            $notes = $_POST['notes'] ?? '';

            if (!$paymentMethod) {
                $_SESSION['error'] = 'Vui lòng chọn phương thức thanh toán';
                header('Location: /cart/checkout');
                exit;
            }

            try {
                $result = $this->orderModel->create(
                    $userId,
                    array_values($cart),
                    $promotionCode,
                    $paymentMethod,
                    $notes
                );

                if ($result['success']) {
                    unset($_SESSION['cart']);
                    $_SESSION['order_success'] = [
                        'order_id' => $result['order_id'],
                        'message' => 'Đặt hàng thành công'
                    ];
                    header('Location: /orders/' . $result['order_id']);
                } else {
                    $_SESSION['error'] = $result['message'];
                    header('Location: /cart/checkout');
                }
            } catch (Exception $e) {
                $_SESSION['error'] = 'Có lỗi xảy ra: ' . $e->getMessage();
                header('Location: /cart/checkout');
            }
            exit;
        }

        // Tính tổng tiền
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $discount = 0;
        $total = $subtotal - $discount;

        require_once 'views/cart/checkout.php';
    }

    // Áp dụng mã giảm giá
    public function applyPromotion()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        $code = $_POST['code'] ?? '';
        $total = isset($_POST['total']) ? (float)$_POST['total'] : 0;

        if (empty($code)) {
            echo json_encode(['success' => false, 'message' => 'Vui lòng nhập mã giảm giá']);
            exit;
        }

        // Gọi stored procedure kiểm tra promotion
        try {
            $db = (new Database())->getConnection();

            $stmt = $db->prepare("CALL ApplyPromotion(?, ?, ?, @discount, @message)");
            $stmt->execute([$code, $_SESSION['user_id'], $total]);

            $result = $db->query("SELECT @discount as discount, @message as message")->fetch(PDO::FETCH_ASSOC);

            if ($result['discount'] > 0) {
                $_SESSION['promotion'] = [
                    'code' => $code,
                    'discount' => $result['discount']
                ];

                echo json_encode([
                    'success' => true,
                    'message' => $result['message'],
                    'discount' => number_format($result['discount'], 0, ',', '.') . 'đ',
                    'new_total' => number_format($total - $result['discount'], 0, ',', '.') . 'đ'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => $result['message']]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống']);
        }
    }
}
