  <?php $admin_page = match (request()->route('page')) { 'job-detail' => 'moderation.php', 'company-detail' => 'manage-companies.php', 'account-detail' => 'accounts.php', default => request()->route('page').'.php' }; ?>
  <?php $admin_unread_notifications = isset($unreadNotifications) ? $unreadNotifications : DB::table('notifications')->where('user_id', auth()->id())->where('is_read', false)->count(); ?>
  <?php if (session('success') || $errors->any()): ?>
    <div class="fixed z-[80] left-[5.5rem] right-4 top-20 space-y-2 md:left-[17rem] md:right-6">
      <?php if (session('success')): ?><p role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e(session('success')) ?></p><?php endif; ?>
      <?php foreach ($errors->all() as $error): ?><p role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($error) ?></p><?php endforeach; ?>
    </div>
  <?php endif; ?>
  <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col fixed inset-y-0 left-0 z-50 shadow-xl transition-all">
    <!-- Brand Logo -->
    <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shadow-md overflow-hidden">
          <img src="/images/logo.ico" alt="ArchHire" class="w-full h-full object-contain">
        </div>
        <div class="flex flex-col">
          <span class="font-bold text-white text-base leading-none tracking-tight">ArchHire</span>
        </div>
      </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto">
      <div>
        <div class="px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Tổng quan</div>
        <a href="dashboard.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo $admin_page === 'dashboard.php' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?> transition-colors text-sm font-medium">
          <span class="material-symbols-outlined text-[20px]">grid_view</span>
          <span>Bảng điều khiển</span>
        </a>
      </div>

      <div>
        <div class="px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Kiểm duyệt</div>
        <a href="moderation.php" class="flex items-center justify-between px-3 py-2.5 rounded-lg <?php echo $admin_page === 'moderation.php' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?> transition-colors text-sm font-medium">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-[20px]">fact_check</span>
            <span>Quản lý tin tuyển dụng</span>
          </div>
          <span class="bg-rose-500/20 text-rose-400 text-xs font-semibold px-2 py-0.5 rounded-full"><?= e(DB::table('jobs')->whereIn('status', ['pending', 'reviewing'])->count()) ?></span>
        </a>
        <a href="verify-companies.php" class="flex items-center justify-between px-3 py-2.5 rounded-lg <?php echo $admin_page === 'verify-companies.php' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?> transition-colors text-sm font-medium mt-1">
          <div class="flex items-center gap-3">
            <span class="material-symbols-outlined text-[20px]">verified</span>
            <span>Xác minh công ty</span>
          </div>
          <span class="bg-blue-500/20 text-blue-400 text-xs font-semibold px-2 py-0.5 rounded-full"><?= e(DB::table('companies')->whereIn('verification_status', ['pending', 'reviewing'])->count()) ?></span>
        </a>
      </div>

      <div>
        <div class="px-3 text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Quản trị</div>
        <a href="accounts.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo $admin_page === 'accounts.php' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?> transition-colors text-sm font-medium mt-1">
          <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
          <span>Quản lý tài khoản</span>
        </a>
        <a href="manage-companies.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo $admin_page === 'manage-companies.php' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?> transition-colors text-sm font-medium mt-1">
          <span class="material-symbols-outlined text-[20px]">business</span>
          <span>Quản lý nhà tuyển dụng</span>
        </a>
        <a href="manage-categories.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo $admin_page === 'manage-categories.php' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?> transition-colors text-sm font-medium mt-1">
          <span class="material-symbols-outlined text-[20px]">category</span>
          <span>Quản lý danh mục</span>
        </a>
        <a href="analytics.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo $admin_page === 'analytics.php' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?> transition-colors text-sm font-medium mt-1">
          <span class="material-symbols-outlined text-[20px]">analytics</span>
          <span>Thống kê &amp; Báo cáo</span>
        </a>
        <a href="notifications.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg <?php echo $admin_page === 'notifications.php' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?> transition-colors text-sm font-medium mt-1">
          <span class="material-symbols-outlined text-[20px]">notifications</span>
          <span>Thông báo</span>
          <?php if ($admin_unread_notifications > 0): ?><span class="ml-auto w-2 h-2 rounded-full bg-rose-500"></span><?php endif; ?>
        </a>
      </div>

    </nav>

    <!-- Logout -->
    <div class="p-3 border-t border-slate-800 space-y-3">
      <form action="<?= e(route('admin.avatar.update')) ?>" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
        <?= csrf_field() ?><?= method_field('PUT') ?>
        <?php if (auth()->user()->avatar): ?>
          <img src="<?= e(str_starts_with(auth()->user()->avatar, '/uploads/') ? auth()->user()->avatar : Storage::disk('public')->url(auth()->user()->avatar)) ?>" alt="Ảnh đại diện quản trị" class="w-9 h-9 rounded-full object-cover border border-slate-700"/>
        <?php else: ?>
          <div class="w-9 h-9 rounded-full bg-slate-700 text-white text-xs font-bold flex items-center justify-center">
            <?= e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 2))) ?>
          </div>
        <?php endif; ?>
        <label class="min-w-0 flex-1 cursor-pointer rounded-lg px-2 py-2 text-xs font-medium text-slate-300 hover:bg-slate-800">
          Đổi ảnh đại diện
          <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif" class="sr-only" onchange="this.form.submit()"/>
        </label>
      </form>
      <form action="<?= e(route('logout')) ?>" method="POST">
        <?= csrf_field() ?>
        <button type="submit" class="flex w-full items-center gap-3 px-3 py-2.5 rounded-lg text-rose-400 hover:bg-rose-500/10 transition-colors text-sm font-medium">
          <span class="material-symbols-outlined text-[20px]">logout</span>
          <span>Đăng xuất</span>
        </button>
      </form>
    </div>
  </aside>