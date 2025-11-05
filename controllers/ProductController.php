<?php
require_once 'models/Product.php';
require_once 'models/Category.php';

class ProductController
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    // ✅ Trang danh sách sản phẩm
    public function index()
    {
        $page = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;

        $categories = $this->categoryModel->getProductCategories();
        $bestSellers = $this->productModel->getBestSellers(5);

        if ($categoryId) {
            $products = $this->productModel->getByCategory($categoryId, $limit, $offset);
            $totalProducts = $this->productModel->countByCategory($categoryId);
            $currentCategory = $this->categoryModel->getById($categoryId);
        } else {
            $products = $this->productModel->getAll($limit, $offset);
            $totalProducts = $this->productModel->count();
            $currentCategory = [
                'id' => null,
                'name' => 'Tất cả sản phẩm',
                'slug' => 'all'
            ];
        }

        $totalPages = ceil($totalProducts / $limit);

        require_once 'views/products/index.php';
    }

    // ✅ Chi tiết sản phẩm
    public function detail()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if (!$id) {
            $_SESSION['error'] = 'Sản phẩm không tồn tại';
            header('Location: index.php?page=products');
            exit;
        }

        $product = $this->productModel->getById($id);

        if (!$product) {
            $_SESSION['error'] = 'Sản phẩm không tồn tại';
            header('Location: index.php?page=products');
            exit;
        }

        $relatedProducts = $this->productModel->getRelatedProducts(
            $product['id'],
            $product['category_id'],
            4
        );

        require_once 'views/products/detail.php';
    }

    // ✅ API: Thêm vào giỏ hàng
    public function addToCart()
    {
        // ✅ Bắt buộc phải là POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        header('Content-Type: application/json');

        $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : null;
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        // ✅ Validate input
        if (!$productId || $quantity < 1) {
            echo json_encode(['success' => false, 'message' => 'Thông tin không hợp lệ']);
            exit;
        }

        // ✅ Kiểm tra sản phẩm tồn tại
        $product = $this->productModel->getById($productId);

        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại']);
            exit;
        }

        // ✅ Kiểm tra tồn kho
        if (!$this->productModel->checkStock($productId, $quantity)) {
            echo json_encode(['success' => false, 'message' => 'Sản phẩm không đủ số lượng trong kho']);
            exit;
        }

        // ✅ Khởi tạo session cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // ✅ Thêm hoặc cập nhật sản phẩm trong giỏ
        $cartKey = 'product_' . $productId;

        if (isset($_SESSION['cart'][$cartKey])) {
            $newQuantity = $_SESSION['cart'][$cartKey]['quantity'] + $quantity;

            if (!$this->productModel->checkStock($productId, $newQuantity)) {
                echo json_encode(['success' => false, 'message' => 'Vượt quá số lượng tồn kho']);
                exit;
            }

            $_SESSION['cart'][$cartKey]['quantity'] = $newQuantity;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'type' => 'PRODUCT',
                'image' => $product['image_url'] ?? null
            ];
        }

        // ✅ Tính tổng số lượng trong giỏ
        $cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));

        echo json_encode([
            'success' => true,
            'message' => 'Đã thêm vào giỏ hàng',
            'cart_count' => $cartCount,
            'product_name' => $product['name']
        ]);
        exit;
    }
}
