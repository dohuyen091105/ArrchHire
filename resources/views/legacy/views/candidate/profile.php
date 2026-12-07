<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire IT - Cài Đặt Hồ Sơ & Tài Khoản</title>

  <!-- Google Fonts & Material Symbols -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>

  <!-- Tailwind CSS CDN & Design System Config -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#00236f",
            "primary-container": "#1e3a8a",
            "secondary": "#0051d5",
            "secondary-fixed": "#dbe1ff",
            "tertiary": "#002f38",
            "background": "#f9f9ff",
            "surface": "#f9f9ff",
            "surface-container-lowest": "#ffffff",
            "surface-container-low": "#f0f3ff",
            "surface-container": "#e7eeff",
            "surface-container-high": "#dee8ff",
            "on-surface": "#0e1c2f",
            "on-surface-variant": "#444651",
            "outline": "#757682",
            "outline-variant": "#c5c5d3",
            "error": "#ba1a1a"
          },
          fontFamily: {
            sans: ['Be Vietnam Pro', 'sans-serif']
          }
        }
      }
    };
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { display: none; }
    .tab-btn.active {
      background-color: #ffffff;
      color: #00236f;
      font-weight: 700;
      box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    }
  </style>
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page bg-background font-sans text-on-surface antialiased min-h-screen flex">

  <!-- SIDEBAR NAVIGATION -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-0 md:pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-surface-container-lowest border-b border-outline-variant/30 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-on-surface-variant text-sm">
        <a href="jobs.php" class="hover:text-primary transition-colors">Ứng viên</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-primary font-semibold">Cài đặt tài khoản & Hồ sơ</span>
      </div>

      <div class="flex items-center gap-4">
        <button id="notifications-button" class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors" title="Thông báo">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
        </button>

        <div class="h-6 w-px bg-outline-variant/40"></div>

        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-6 p-4 sm:p-6 lg:p-8">

      <!-- PAGE TITLE HEADER -->
      <div>
        <h1 class="text-2xl font-bold text-primary tracking-tight">Cài đặt hồ sơ & Tài khoản</h1>
        <p class="text-sm text-on-surface-variant mt-1">Cập nhật thông tin cá nhân, quản lý mật khẩu và tùy chỉnh cài đặt riêng tư.</p>
        <?php if (session('status')): ?>
          <p role="status" class="mt-3 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700"><?= e(session('status')) ?></p>
        <?php endif; ?>
        <?php if ($errors->any()): ?>
          <div role="alert" class="mt-3 rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <p>Vui lòng kiểm tra lại thông tin:</p>
            <ul class="mt-1 list-inside list-disc">
              <?php foreach ($errors->all() as $error): ?>
                <li><?= e($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
      </div>

      <!-- TABS NAVIGATION BAR -->
      <div class="bg-surface-container-low p-1.5 rounded-xl flex items-center gap-1 border border-outline-variant/30 text-xs font-semibold text-on-surface-variant">
        <button class="tab-btn active flex-1 py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2" data-target="tab-info">
          <span class="material-symbols-outlined text-[18px]">person</span>
          <span>Thông tin cá nhân</span>
        </button>
        <button class="tab-btn flex-1 py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2" data-target="tab-security">
          <span class="material-symbols-outlined text-[18px]">lock</span>
          <span>Đổi mật khẩu & Bảo mật</span>
        </button>
        <button class="tab-btn flex-1 py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2" data-target="tab-settings">
          <span class="material-symbols-outlined text-[18px]">tune</span>
          <span>Cài đặt thông báo</span>
        </button>
      </div>

      <!-- TAB 1: THÔNG TIN CÁ NHÂN CƠ BẢN -->
      <section id="tab-info" class="tab-content bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-6">
        
        <form id="form-profile-info" action="<?= e(route('candidate.profile.update')) ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
          <?= csrf_field() ?>
          <?= method_field('PUT') ?>

        <!-- AVATAR UPLOAD SECTION -->
        <div class="flex items-center gap-6 pb-6 border-b border-outline-variant/20">
          <div class="relative">
            <div id="avatar-fallback" class="w-20 h-20 rounded-2xl bg-gradient-to-br from-primary-container to-primary text-white font-bold text-2xl flex items-center justify-center shadow-md <?= $candidate->avatar ? 'hidden' : '' ?>">
              <?= e(\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($candidate->full_name ?: $user->name, 0, 2))) ?>
            </div>
            <img id="avatar-preview" class="w-20 h-20 rounded-2xl object-cover shadow-md <?= $candidate->avatar ? '' : 'hidden' ?>" src="<?= e($candidate->avatar ? (str_starts_with($candidate->avatar, '/uploads/') ? $candidate->avatar : \Illuminate\Support\Facades\Storage::disk('public')->url($candidate->avatar)).'?v='.rawurlencode((string) $candidate->updated_at) : '') ?>" alt="Ảnh đại diện"/>
          </div>
          <div>
            <h3 class="text-sm font-bold text-on-surface">Ảnh đại diện</h3>
            <p class="text-xs text-on-surface-variant mt-0.5">Định dạng JPG, PNG hoặc GIF. Dung lượng tối đa 2MB.</p>
            <div class="flex gap-2 mt-2">
              <label for="avatar" class="cursor-pointer px-3 py-1.5 rounded-lg bg-surface-container text-primary text-xs font-semibold hover:bg-surface-container-high transition-colors">Tải ảnh mới</label>
              <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/gif" class="sr-only"/>
              <?php if ($candidate->avatar): ?>
                <label class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-error text-xs font-semibold hover:bg-rose-50">
                  <input type="checkbox" name="remove_avatar" value="1" class="accent-red-600"/>
                  Xóa ảnh hiện tại
                </label>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- PERSONAL INFO FORM -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            
            <!-- Họ và tên -->
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1" for="fullname">Họ và tên <span class="text-error">*</span></label>
              <input type="text" id="fullname" name="fullname" value="<?= e(old('fullname', $candidate->full_name)) ?>" maxlength="150" required class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all"/>
            </div>

            <!-- Chức danh / Vị trí mong muốn -->
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1" for="job_title">Chức danh / Vị trí chuyên môn</label>
              <input type="text" id="job_title" name="job_title" value="<?= e(old('job_title', $candidate->job_title)) ?>" maxlength="150" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all"/>
            </div>

            <!-- Email -->
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1" for="email">Địa chỉ Email <span class="text-error">*</span></label>
              <div class="relative">
                <input type="email" id="email" value="<?= e($user->email) ?>" class="w-full bg-surface-container-low/50 border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface-variant outline-none" readonly/>
                <span class="material-symbols-outlined absolute right-3 top-2.5 text-[18px] text-emerald-600" title="Email đã xác thực">verified</span>
              </div>
            </div>

            <!-- Số điện thoại -->
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1" for="phone">Số điện thoại <span class="text-error">*</span></label>
              <input type="tel" id="phone" name="phone" value="<?= e(old('phone', $candidate->phone)) ?>" maxlength="20" required class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all"/>
            </div>

            <!-- Ngày sinh -->
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1" for="dob">Ngày sinh</label>
              <input type="date" id="dob" name="dob" value="<?= e(old('dob', $candidate->date_of_birth?->format('Y-m-d'))) ?>" max="<?= e(now()->toDateString()) ?>" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all"/>
            </div>

            <!-- Giới tính -->
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1" for="gender">Giới tính</label>
              <select id="gender" name="gender" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all">
                  <option value="">Chưa cập nhật</option>
                  <option value="female" <?= old('gender', $candidate->gender) === 'female' ? 'selected' : '' ?>>Nữ</option>
                  <option value="male" <?= old('gender', $candidate->gender) === 'male' ? 'selected' : '' ?>>Nam</option>
                  <option value="other" <?= old('gender', $candidate->gender) === 'other' ? 'selected' : '' ?>>Khác</option>
              </select>
            </div>

            <!-- Tỉnh / Thành phố -->
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1" for="city">Tỉnh / Thành phố</label>
              <select id="city" name="city" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all">
                  <option value="">Chưa cập nhật</option>
                  <option value="hn" <?= old('city', $candidate->city) === 'hn' ? 'selected' : '' ?>>Hà Nội</option>
                  <option value="hcm" <?= old('city', $candidate->city) === 'hcm' ? 'selected' : '' ?>>TP. Hồ Chí Minh</option>
                  <option value="dn" <?= old('city', $candidate->city) === 'dn' ? 'selected' : '' ?>>Đà Nẵng</option>
                  <option value="other" <?= old('city', $candidate->city) === 'other' ? 'selected' : '' ?>>Khu vực khác</option>
              </select>
            </div>

            <!-- Địa chỉ chi tiết -->
            <div>
              <label class="block text-xs font-bold text-on-surface mb-1" for="address">Địa chỉ chi tiết</label>
              <input type="text" id="address" name="address" value="<?= e(old('address', $candidate->address)) ?>" maxlength="255" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all"/>
            </div>

          </div>

          <!-- Giới thiệu ngắn -->
          <div>
            <label class="block text-xs font-bold text-on-surface mb-1" for="bio">Giới thiệu bản thân / Mục tiêu nghề nghiệp</label>
            <textarea id="bio" name="bio" rows="3" maxlength="2000" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all"><?= e(old('bio', $candidate->bio)) ?></textarea>
          </div>

          <!-- Form Submit Button -->
          <div class="flex justify-end pt-2">
            <button type="submit" class="px-5 py-2.5 bg-secondary hover:bg-primary text-white rounded-lg text-xs font-bold transition-all shadow-sm flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]">save</span>
              Lưu thay đổi
            </button>
          </div>
        </form>

      </section>

      <!-- TAB 2: ĐỔI MẬT KHẨU & BẢO MẬT -->
      <section id="tab-security" class="tab-content hidden bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-6">
        
        <div>
          <h2 class="text-base font-bold text-primary flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-secondary">lock_reset</span>
            Đổi mật khẩu tài khoản
          </h2>
          <p class="text-xs text-on-surface-variant mt-0.5">Khuyên dùng mật khẩu mạnh bao gồm chữ hoa, chữ thường, số và ký tự đặc biệt.</p>
        </div>

        <form id="form-change-password" action="<?= e(route('candidate.password.update')) ?>" method="POST" class="max-w-md space-y-4">
          <?= csrf_field() ?>
          <?= method_field('PUT') ?>
          <!-- Mật khẩu hiện tại -->
          <div>
            <label class="block text-xs font-bold text-on-surface mb-1" for="current_password">Mật khẩu hiện tại <span class="text-error">*</span></label>
            <div class="relative">
              <input type="password" id="current_password" name="current_password" autocomplete="current-password" placeholder="••••••••" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all" required/>
              <button type="button" class="toggle-pwd absolute right-3 top-2.5 text-outline hover:text-on-surface"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
            </div>
          </div>

          <!-- Mật khẩu mới -->
          <div>
            <label class="block text-xs font-bold text-on-surface mb-1" for="new_password">Mật khẩu mới <span class="text-error">*</span></label>
            <div class="relative">
              <input type="password" id="new_password" name="new_password" autocomplete="new-password" placeholder="••••••••" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all" required/>
              <button type="button" class="toggle-pwd absolute right-3 top-2.5 text-outline hover:text-on-surface"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
            </div>
          </div>

          <!-- Nhập lại mật khẩu mới -->
          <div>
            <label class="block text-xs font-bold text-on-surface mb-1" for="confirm_password">Nhập lại mật khẩu mới <span class="text-error">*</span></label>
            <div class="relative">
              <input type="password" id="confirm_password" name="new_password_confirmation" autocomplete="new-password" placeholder="••••••••" class="w-full bg-surface-container-low border border-outline-variant/40 rounded-lg px-3.5 py-2.5 text-xs text-on-surface outline-none focus:border-secondary focus:bg-white transition-all" required/>
              <button type="button" class="toggle-pwd absolute right-3 top-2.5 text-outline hover:text-on-surface"><span class="material-symbols-outlined text-[18px]">visibility</span></button>
            </div>
          </div>

          <button type="submit" class="px-5 py-2.5 bg-secondary hover:bg-primary text-white rounded-lg text-xs font-bold transition-all shadow-sm flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px]">key</span>
            Cập nhật mật khẩu
          </button>
        </form>

      </section>

      <!-- TAB 3: CÀI ĐẶT THÔNG BÁO & QUYỀN RIÊNG TƯ -->
      <section id="tab-settings" class="tab-content hidden bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-6">
        
        <div>
          <h2 class="text-base font-bold text-primary flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px] text-secondary">notifications_active</span>
            Cài đặt thông báo & Quyền riêng tư
          </h2>
          <p class="text-xs text-on-surface-variant mt-0.5">Tùy chỉnh các loại thông báo gửi tới Email của bạn.</p>
        </div>

        <form id="form-settings" action="<?= e(route('candidate.settings.update')) ?>" method="POST" class="space-y-4 text-xs">
          <?= csrf_field() ?>
          <?= method_field('PUT') ?>
          
          <!-- Option 1 -->
          <div class="flex items-center justify-between p-3.5 bg-surface-container-low rounded-xl border border-outline-variant/30">
            <div>
              <p class="font-bold text-on-surface">Thông báo việc làm phù hợp hàng tuần</p>
              <p class="text-[11px] text-on-surface-variant">Nhận email danh sách các công việc IT hot đúng kỹ năng của bạn.</p>
            </div>
            <input type="checkbox" name="weekly_jobs" value="1" <?= ! empty($settings['weekly_jobs']) ? 'checked' : '' ?> class="w-4 h-4 accent-secondary cursor-pointer"/>
          </div>

          <!-- Option 2 -->
          <div class="flex items-center justify-between p-3.5 bg-surface-container-low rounded-xl border border-outline-variant/30">
            <div>
              <p class="font-bold text-on-surface">Cập nhật trạng thái đơn ứng tuyển</p>
              <p class="text-[11px] text-on-surface-variant">Nhận thông báo ngay khi Nhà tuyển dụng xem CV hoặc mời phỏng vấn.</p>
            </div>
            <input type="checkbox" name="application_updates" value="1" <?= ! empty($settings['application_updates']) ? 'checked' : '' ?> class="w-4 h-4 accent-secondary cursor-pointer"/>
          </div>

          <!-- Option 3 -->
          <div class="flex items-center justify-between p-3.5 bg-surface-container-low rounded-xl border border-outline-variant/30">
            <div>
              <p class="font-bold text-on-surface">Trạng thái tìm việc (Cho phép HR tìm kiếm)</p>
              <p class="text-[11px] text-on-surface-variant">Bật để nhà tuyển dụng có thể tìm thấy hồ sơ của bạn trên hệ thống.</p>
            </div>
            <input type="checkbox" name="profile_visible" value="1" <?= ! empty($settings['profile_visible']) ? 'checked' : '' ?> class="w-4 h-4 accent-secondary cursor-pointer"/>
          </div>

        <div class="flex justify-end pt-2">
          <button id="btn-save-settings" type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-secondary hover:bg-primary text-white rounded-lg text-xs font-bold transition-all shadow-sm">
            <span class="material-symbols-outlined text-[18px]">save</span>
            Lưu cài đặt
          </button>
        </div>
        </form>

      </section>

    </main>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-5 right-5 z-50 hidden bg-slate-900 text-white text-xs px-4 py-3 rounded-lg shadow-xl flex items-center gap-2">
    <span class="material-symbols-outlined text-blue-400 text-[18px]">info</span>
    <span id="toast-message">Thông báo hệ thống</span>
  </div>

  <!-- JAVASCRIPT INTERACTIONS -->
  <script>
    (() => {
      const toast = document.getElementById('toast');
      const toastMessage = document.getElementById('toast-message');
      let toastTimer;

      function notify(message) {
        if (!toast || !toastMessage) return;
        toastMessage.textContent = message;
        toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
      }

      // Tab Switching Logic
      const tabBtns = document.querySelectorAll('.tab-btn');
      const tabContents = document.querySelectorAll('.tab-content');

      tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          tabBtns.forEach(b => b.classList.remove('active'));
          tabContents.forEach(c => c.classList.add('hidden'));

          btn.classList.add('active');
          const target = document.getElementById(btn.dataset.target);
          if (target) target.classList.remove('hidden');
        });
      });

      const requestedTab = window.location.hash.slice(1);
      const requestedTabButton = [...tabBtns].find(btn => btn.dataset.target === requestedTab);
      if (requestedTabButton) requestedTabButton.click();

      const avatarInput = document.getElementById('avatar');
      avatarInput?.addEventListener('change', () => {
        const file = avatarInput.files[0];
        if (!file) return;
        const preview = document.getElementById('avatar-preview');
        const fallback = document.getElementById('avatar-fallback');
        if (preview && fallback) {
          preview.src = URL.createObjectURL(file);
          preview.classList.remove('hidden');
          fallback.classList.add('hidden');
        }
      });

      // Toggle Password Visibility
      document.querySelectorAll('.toggle-pwd').forEach(btn => {
        btn.addEventListener('click', () => {
          const input = btn.previousElementSibling;
          const icon = btn.querySelector('.material-symbols-outlined');
          if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
          } else {
            input.type = 'password';
            icon.textContent = 'visibility';
          }
        });
      });

      // Header notification button
      document.getElementById('notifications-button')?.addEventListener('click', () => {
        window.location.href = 'notifications.php';
      });
    })();
  </script>
</body>
</html>