<?php
  $current_page = match (request()->route('page')) {
    'job-detail' => 'jobs.php',
    'application-detail' => 'review-applications.php',
    default => request()->route('page').'.php',
  };
?>
<?php
  $employerCompanyId = $company->id ?? DB::table('companies')->where('user_id', auth()->id())->value('id');
  $employerJobsCount = $employerCompanyId ? DB::table('jobs')->where('company_id', $employerCompanyId)->count() : 0;
  $employerApplicationsCount = $employerCompanyId ? DB::table('applications')->join('jobs', 'jobs.id', '=', 'applications.job_id')->where('jobs.company_id', $employerCompanyId)->count() : 0;
  $employerPendingApplicationsCount = $employerCompanyId ? DB::table('applications')->join('jobs', 'jobs.id', '=', 'applications.job_id')->where('jobs.company_id', $employerCompanyId)->where('applications.status', 'pending')->count() : 0;
  $employerInterviewsCount = $employerCompanyId ? DB::table('interviews')->join('applications', 'applications.id', '=', 'interviews.application_id')->join('jobs', 'jobs.id', '=', 'applications.job_id')->where('jobs.company_id', $employerCompanyId)->where('interviews.status', 'scheduled')->count() : 0;
  $employerUnreadNotificationsCount = DB::table('notifications')->where('user_id', auth()->id())->where('is_read', false)->count();
?>
<?php if (session('success') || $errors->any()): ?>
  <div class="fixed z-[80] left-[17rem] right-6 top-20 space-y-2">
    <?php if (session('success')): ?><p role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e(session('success')) ?></p><?php endif; ?>
    <?php foreach ($errors->all() as $error): ?><p role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($error) ?></p><?php endforeach; ?>
  </div>
<?php endif; ?>
<aside id="sidebar-recruiter" class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col justify-between bg-white border-r border-slate-200 shadow-sm">
  <div class="flex-1 overflow-y-auto">
    <!-- BRAND LOGO -->
    <div class="flex h-16 items-center gap-3 px-6 border-b border-slate-100">
      <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shadow-md overflow-hidden">
          <img src="/images/logo.ico" alt="ArchHire" class="w-full h-full object-contain">
        </div>
      <div>
        <div class="text-base font-bold tracking-tight text-slate-900">ArchHire</div>
        <div class="text-[11px] font-semibold text-blue-600 uppercase tracking-wider">Nhà tuyển dụng</div>
      </div>
    </div>

    <!-- MAIN NAVIGATION -->
    <div class="px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Bảng điều khiển</div>
    <nav class="space-y-1 px-3">
      <a href="dashboard.php" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all <?php echo ($current_page == 'dashboard.php') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">
        <span class="material-symbols-outlined text-[20px]">dashboard</span>
        <span>Tổng quan tuyển dụng</span>
      </a>

      <a href="company.php" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all <?php echo ($current_page == 'company.php') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">
        <span class="material-symbols-outlined text-[20px]">domain</span>
        <span>Hồ sơ công ty</span>
      </a>

        <a href="post-job.php" class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all <?php echo ($current_page == 'post-job.php') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-[20px]">work</span>
          <span>Đăng tin tuyển dụng</span>
        </span>
      </a> 
      <a href="jobs.php" class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all <?php echo ($current_page == 'jobs.php') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-[20px]">work</span>
          <span>Tin tuyển dụng của tôi</span>
        </span>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800"><?= e($employerJobsCount) ?></span>
      </a>

      <a href="candidates.php" class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all <?php echo ($current_page == 'candidates.php') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-[20px]">group</span>
          <span>Quản lý ứng viên</span>
        </span>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700"><?= e($employerPendingApplicationsCount) ?></span>
     
      </a>
        <a href="review-applications.php" class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all <?php echo ($current_page == 'review-applications.php') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-[20px]">work</span>
          <span>Xét hồ sơ ứng tuyển</span>
        </span>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800"><?= e($employerApplicationsCount) ?></span>
      </a> 

      <a href="interviews.php" class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all <?php echo ($current_page == 'interviews.php') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-[20px]">event_available</span>
          <span>Lịch phỏng vấn</span>
        </span>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-700"><?= e($employerInterviewsCount) ?></span>
      </a>
    </nav>

    <!-- NOTIFICATIONS & SETTINGS -->
    <div class="mt-6 px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">Tài khoản & Thông báo</div>
    <nav class="space-y-1 px-3">
      <a href="notifications.php" class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all <?php echo ($current_page == 'notifications.php') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">
        <span class="flex items-center gap-3">
          <span class="material-symbols-outlined text-[20px]">notifications</span>
          <span>Thông báo</span>
        </span>
        <?php if ($employerUnreadNotificationsCount > 0): ?><span class="w-2 h-2 rounded-full bg-rose-500"></span><?php endif; ?>
      </a>
    </nav>
  </div>

  <!-- FOOTER LOGOUT -->
  <div class="p-4 border-t border-slate-100 bg-slate-50/50">
    <div class="flex items-center gap-3 mb-3">
      <?php if ($company->logo ?? null): ?>
        <img src="<?= e(str_starts_with($company->logo, '/uploads/') ? $company->logo : Storage::disk('public')->url($company->logo)) ?>" alt="Logo <?= e(auth()->user()->name) ?>" class="w-8 h-8 rounded-lg object-contain border border-slate-200 bg-white"/>
      <?php else: ?>
        <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center"><?= e(mb_strtoupper(mb_substr(auth()->user()->name, 0, 2))) ?></div>
      <?php endif; ?>
      <div class="flex flex-col min-w-0">
        <span class="text-xs font-bold text-slate-900 truncate"><?= e(auth()->user()->name) ?></span>
        <span class="text-[10px] text-emerald-600 font-semibold flex items-center gap-0.5"><span class="material-symbols-outlined text-[12px]">verified</span><?= e(($company->verification_status ?? null) === 'verified' ? 'Đã xác minh' : 'Chưa xác minh') ?></span>
      </div>
    </div>
    <form action="<?= e(route('logout')) ?>" method="POST">
      <?= csrf_field() ?>
      <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-white border border-slate-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition-all shadow-sm">
        <span class="material-symbols-outlined text-[18px]">logout</span>
        <span>Đăng xuất</span>
      </button>
    </form>
  </div>
</aside>