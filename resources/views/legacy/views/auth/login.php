<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập – ArchHire</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="/css/style.css">
  <link rel="icon" type="image/x-icon" href="/images/logo.ico">

  <!-- Lucide Icons 2D -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    .input-icon,
    .note-check {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .input-icon svg {
      width: 18px;
      height: 18px;
      stroke-width: 1.7;
    }

    .note-check svg {
      width: 17px;
      height: 17px;
      stroke-width: 2;
    }

    .btn svg {
      width: 18px;
      height: 18px;
      vertical-align: middle;
      margin-left: 6px;
    }
  </style>
</head>

<body class="auth-page">

  <header class="site-header auth-header">
    <a class="brand" href="../../index.php">
      <span class="brand-mark" style="overflow:hidden;padding:0">
        <img src="/images/logo.ico" alt="ArchHire" style="width:100%;height:100%;object-fit:contain">
      </span>
      <span>Arch<span class="brand-accent">Hire</span></span>
    </a>

    <div class="header-help">
      Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
    </div>
  </header>

  <main class="auth-layout">

    <aside class="auth-aside">
      <span class="eyebrow light">
        <span class="eyebrow-dot"></span>
        CHÀO MỪNG TRỞ LẠI
      </span>

      <h1>Cơ hội mới<br>bắt đầu từ <span>đây.</span></h1>

      <p>
        Đăng nhập để tiếp tục khám phá việc làm, quản lý hồ sơ
        và kết nối với những cơ hội phù hợp.
      </p>

      <div class="aside-note">
        <span class="note-check">
          <i data-lucide="check"></i>
        </span>
        <span>
          <strong>Một tài khoản, nhiều cơ hội</strong>
          <small>Hành trình nghề nghiệp của bạn bắt đầu tại đây.</small>
        </span>
      </div>

      <div class="aside-decoration">AH<span>+</span></div>
    </aside>

    <section class="auth-panel">
      <div class="form-wrap">

        <div class="form-heading">
          <span class="form-kicker">TÀI KHOẢN CỦA BẠN</span>
          <h2>Đăng nhập</h2>
          <p>Nhập thông tin để truy cập tài khoản.</p>
        </div>

        <?php if ($errors->any()): ?>
          <div class="notice show error" role="alert"><?= e($errors->first()) ?></div>
        <?php else: ?>
          <div class="notice" id="login-notice" role="status" aria-live="polite"></div>
        <?php endif; ?>

        <form id="login-form" action="<?= e(route('login.store')) ?>" method="POST" novalidate>
          <?= csrf_field() ?>

          <!-- Email -->
          <label for="login-email">Email</label>
          <div class="input-wrap">
            <span class="input-icon">
              <i data-lucide="mail"></i>
            </span>
            <input id="login-email" name="email" type="email" placeholder="name@example.com" autocomplete="email" value="<?= e(old('email')) ?>" required>
          </div>
          <div class="field-error" data-error-for="login-email"><?php if ($errors->has('email')): ?><?= e($errors->first('email')) ?><?php endif; ?></div>

          <!-- Mật khẩu -->
          <div class="label-row">
            <label for="login-password">Mật khẩu</label>
            <a class="text-link" href="forgot-password.php">Quên mật khẩu?</a>
          </div>

          <div class="input-wrap">
            <span class="input-icon">
              <i data-lucide="lock-keyhole"></i>
            </span>
            <input id="login-password" name="password" type="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
            <button class="password-toggle" type="button" data-toggle="login-password" aria-label="Hiện mật khẩu">
              Hiện
            </button>
          </div>
          <div class="field-error" data-error-for="login-password"><?php if ($errors->has('password')): ?><?= e($errors->first('password')) ?><?php endif; ?></div>

          <!-- Ghi nhớ đăng nhập -->
          <label class="remember-row">
            <input type="checkbox" id="remember" name="remember" value="1">
            <span>Ghi nhớ đăng nhập trên thiết bị này</span>
          </label>

          <!-- Nút đăng nhập -->
          <button class="btn btn-primary btn-full" type="submit">
            Đăng nhập
            <i data-lucide="arrow-right" aria-hidden="true"></i>
          </button>

        </form>

        <div class="form-bottom">
          Chưa có tài khoản?
          <a href="register.php">Tạo tài khoản miễn phí</a>
        </div>

      </div>
    </section>

  </main>

  <script src="/js/script.js?v=20261030"></script>
  <script>
    lucide.createIcons();
  </script>

</body>
</html>