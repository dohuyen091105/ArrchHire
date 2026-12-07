<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quên mật khẩu – ArchHire</title>
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="icon" type="image/x-icon" href="/images/logo.ico">
</head>
<body class="auth-page">
  <header class="site-header auth-header">
    <a class="brand" href="../../index.php" aria-label="ArchHire IT - Trang chủ"><span class="brand-mark" style="overflow:hidden;padding:0"><img src="/images/logo.ico" alt="ArchHire" style="width:100%;height:100%;object-fit:contain"></span><span>ArchHire <span class="brand-accent">IT</span></span></a>
    <div class="header-help">Đã nhớ mật khẩu? <a href="login.php">Đăng nhập</a></div>
  </header>
  <main class="auth-layout">
    <aside class="auth-aside">
      <span class="eyebrow light"><span class="eyebrow-dot"></span>KHÔI PHỤC TÀI KHOẢN</span>
      <h1>Trở lại với<br>những <span>cơ hội.</span></h1>
      <p>Nhập email đã dùng đăng ký. Khi chức năng gửi email được kết nối, bạn sẽ nhận được hướng dẫn đặt lại mật khẩu.</p>
      <div class="aside-note"><span class="note-check">✓</span><span><strong>Tài khoản của bạn luôn được bảo vệ</strong><small>Chỉ sử dụng email đã đăng ký để khôi phục quyền truy cập.</small></span></div>
      <div class="aside-decoration">AH<span>+</span></div>
    </aside>
    <section class="auth-panel">
      <div class="form-wrap">
        <div class="form-heading"><span class="form-kicker">KHÔI PHỤC QUYỀN TRUY CẬP</span><h2>Quên mật khẩu?</h2><p>Nhập địa chỉ email của bạn để bắt đầu khôi phục tài khoản.</p></div>
        <div class="notice" id="forgot-notice" role="status" aria-live="polite"></div>
        <form id="forgot-form" novalidate>
          <label for="forgot-email">Email</label>
          <div class="input-wrap"><span class="input-icon" aria-hidden="true">✉</span><input id="forgot-email" name="email" type="email" placeholder="name@example.com" autocomplete="email" required></div>
          <div class="field-error" data-error-for="forgot-email"></div>
          <button class="btn btn-primary btn-full" type="submit">Gửi hướng dẫn khôi phục <span aria-hidden="true">→</span></button>
        </form>
        <div class="form-bottom">Quay lại <a href="login.php">Đăng nhập</a></div>
        <div class="form-bottom">Chưa có tài khoản? <a href="register.php">Đăng ký</a></div>
        <p class="demo-hint">Giao diện hiện chưa kết nối backend để gửi email đặt lại mật khẩu.</p>
      </div>
    </section>
  </main>
  <script src="/js/script.js"></script>
</body>
</html>
