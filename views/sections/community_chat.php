<section class="chat-section py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold">💬 Chat cộng đồng</h2>
      <p class="text-muted">Nơi giao lưu, chia sẻ niềm đam mê cầu lông</p>
    </div>

    <div class="card shadow-sm mx-auto" style="max-width:800px;">
      <div class="card-header bg-primary text-white">
        <i class="fas fa-comments me-2"></i> Cộng đồng cầu lông
      </div>
      <div id="chat-box" class="card-body" style="height:400px;overflow-y:auto;">
        <!-- Tin nhắn sẽ load bằng AJAX -->
      </div>
      <?php if (isLoggedIn()): ?>
      <div class="card-footer">
        <form id="chat-form" class="d-flex">
          <input type="text" id="message" class="form-control me-2" placeholder="Nhập tin nhắn..." required>
          <button class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
        </form>
      </div>
      <?php else: ?>
      <div class="card-footer text-center">
        <a href="index.php?page=login" class="btn btn-outline-primary">Đăng nhập để trò chuyện</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<script>
setInterval(() => {
  fetch('controllers/ChatController.php?action=getMessages')
    .then(res => res.text())
    .then(html => document.getElementById('chat-box').innerHTML = html);
}, 2500);

document.getElementById('chat-form')?.addEventListener('submit', e => {
  e.preventDefault();
  const msg = document.getElementById('message').value.trim();
  if (!msg) return;
  fetch('controllers/ChatController.php?action=send', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `message=${encodeURIComponent(msg)}`
  }).then(() => document.getElementById('message').value = '');
});
</script>
