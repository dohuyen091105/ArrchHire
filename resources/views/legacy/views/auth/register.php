<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng ký – ArchHire</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="/css/style.css">
  <link rel="icon" type="image/x-icon" href="/images/logo.ico">

  <!-- Lucide icons 2D -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    .input-icon,
    .role-symbol,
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

    .role-symbol svg {
      width: 24px;
      height: 24px;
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

    .password-toggle svg {
      width: 17px;
      height: 17px;
      vertical-align: middle;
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
      Đã có tài khoản? <a href="login.php">Đăng nhập</a>
    </div>
  </header>

  <main class="auth-layout register-layout">

    <aside class="auth-aside">
      <span class="eyebrow light">
        <span class="eyebrow-dot"></span>
        BẮT ĐẦU NGAY HÔM NAY
      </span>

      <h1>Mở ra cánh cửa<br>cho <span>tương lai.</span></h1>

      <p>
        Tạo tài khoản để khám phá việc làm, xây dựng hồ sơ
        và tìm kiếm ứng viên phù hợp.
      </p>

      <div class="aside-note">
        <span class="note-check">
          <i data-lucide="check"></i>
        </span>
        <span>
          <strong>Tham gia cộng đồng nghề nghiệp</strong>
          <small>Chọn đúng vai trò để bắt đầu trải nghiệm.</small>
        </span>
      </div>

      <div class="aside-decoration">JC<span>+</span></div>
    </aside>

    <section class="auth-panel">
      <div class="form-wrap register-form-wrap">

        <div class="form-heading">
          <span class="form-kicker">TẠO TÀI KHOẢN MỚI</span>
          <h2>Đăng ký</h2>
          <p>Điền thông tin cơ bản để bắt đầu.</p>
        </div>

        <?php if ($errors->any()): ?>
          <div class="notice show error" role="alert"><?= e($errors->first()) ?></div>
        <?php else: ?>
          <div class="notice" id="register-notice" role="status" aria-live="polite"></div>
        <?php endif; ?>

        <form id="register-form" action="<?= e(route('register.store')) ?>" method="POST" novalidate>
          <?= csrf_field() ?>

          <!-- Chọn vai trò -->
          <fieldset class="role-fieldset">
            <legend>Bạn tham gia với vai trò nào?</legend>

            <div class="role-options">

              <label class="role-option <?= old('role', 'candidate') === 'candidate' ? 'selected' : '' ?>" data-role-option>
                <input type="radio" name="role" value="candidate" <?= old('role', 'candidate') === 'candidate' ? 'checked' : '' ?>>
                <span class="role-symbol">
                  <i data-lucide="user-round"></i>
                </span>
                <span class="role-copy">
                  <strong>Ứng viên</strong>
                  <small>Tìm kiếm việc làm</small>
                </span>
                <span class="role-radio"></span>
              </label>

              <label class="role-option <?= old('role') === 'employer' ? 'selected' : '' ?>" data-role-option>
                <input type="radio" name="role" value="employer" <?= old('role') === 'employer' ? 'checked' : '' ?>>
                <span class="role-symbol employer-symbol">
                  <i data-lucide="building-2"></i>
                </span>
                <span class="role-copy">
                  <strong>Nhà tuyển dụng</strong>
                  <small>Tìm kiếm nhân tài</small>
                </span>
                <span class="role-radio"></span>
              </label>

            </div>
          </fieldset>

          <!-- Họ và tên -->
          <label for="full-name">Họ và tên</label>
          <div class="input-wrap">
            <span class="input-icon">
              <i data-lucide="user-round"></i>
            </span>
            <input id="full-name" name="fullName" type="text" placeholder="Nguyễn Văn A" autocomplete="name" value="<?= e(old('fullName')) ?>" required minlength="2">
          </div>
          <div class="field-error" data-error-for="full-name"><?php if ($errors->has('fullName')): ?><?= e($errors->first('fullName')) ?><?php endif; ?></div>

          <!-- Email -->
          <label for="register-email">Email</label>
          <div class="input-wrap">
            <span class="input-icon">
              <i data-lucide="mail"></i>
            </span>
            <input id="register-email" name="email" type="email" placeholder="name@example.com" autocomplete="email" value="<?= e(old('email')) ?>" required>
          </div>
          <div class="field-error" data-error-for="register-email"><?php if ($errors->has('email')): ?><?= e($errors->first('email')) ?><?php endif; ?></div>

          <!-- Mật khẩu -->
          <label for="register-password">Mật khẩu</label>
          <div class="input-wrap">
            <span class="input-icon">
              <i data-lucide="lock-keyhole"></i>
            </span>
            <input id="register-password" name="password" type="password" placeholder="Ít nhất 8 ký tự" autocomplete="new-password" required minlength="8">
            <button class="password-toggle" type="button" data-toggle="register-password" aria-label="Hiện mật khẩu">
              Hiện
            </button>
          </div>
          <div class="field-error" data-error-for="register-password"><?php if ($errors->has('password')): ?><?= e($errors->first('password')) ?><?php endif; ?></div>

          <!-- Xác nhận mật khẩu -->
          <label for="confirm-password">Xác nhận mật khẩu</label>
          <div class="input-wrap">
            <span class="input-icon">
              <i data-lucide="shield-check"></i>
            </span>
            <input id="confirm-password" name="password_confirmation" type="password" placeholder="Nhập lại mật khẩu" autocomplete="new-password" required>
          </div>
          <div class="field-error" data-error-for="confirm-password"></div>

          <!-- Điều khoản -->
          <label class="remember-row terms-row">
            <input type="checkbox" id="terms" name="terms" value="1" required>
            <span>
              Tôi đồng ý với
              <a href="#" class="text-link">Điều khoản sử dụng</a>
              và
              <a href="#" class="text-link">Chính sách bảo mật</a>.
            </span>
          </label>
          <div class="field-error" data-error-for="terms"><?php if ($errors->has('terms')): ?><?= e($errors->first('terms')) ?><?php endif; ?></div>

          <!-- Nút đăng ký -->
          <button class="btn btn-primary btn-full" type="submit">
            Tạo tài khoản
            <i data-lucide="arrow-right" aria-hidden="true"></i>
          </button>

        </form>

        <div class="form-bottom">
          Đã có tài khoản? <a href="login.php">Đăng nhập</a>
        </div>

      </div>
    </section>

  </main>

  <script src="/js/script.js"></script>
  <script>
    lucide.createIcons();
  </script>

</body>
</html>