<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Tổng quan Tuyển dụng & Quản lý Tin</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Be Vietnam Pro', 'sans-serif'],
          },
          colors: {
            brand: {
              50: '#eff6ff',
              100: '#dbeafe',
              500: '#2563eb',
              600: '#1d4ed8',
              700: '#1e40af',
              900: '#0f172a',
            }
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    ::-webkit-scrollbar-track { background: transparent; }
    .status-pill { display: inline-flex; align-items: center; gap: 0.35rem; border-radius: 9999px; padding: 0.2rem 0.65rem; font-size: 0.75rem; font-weight: 600; white-space: nowrap; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

  <!-- SIDEBAR NAVIGATION -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <span>Nhà tuyển dụng</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Tổng quan & Quản lý tin tuyển dụng</span>
      </div>

      <div class="flex items-center gap-4">
        <a href="notifications.php" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors" aria-label="Mở thông báo">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <?php if ($unreadNotifications > 0): ?><span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span><?php endif; ?>
        </a>

        <div class="h-6 w-px bg-slate-200"></div>

        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="p-8 space-y-6 max-w-7xl mx-auto w-full">
      
      <!-- BANNER THÔNG TIN DOANH NGHIỆP & NÚT ĐĂNG TIN -->
      <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 rounded-xl bg-blue-600 text-white font-bold text-xl flex items-center justify-center shrink-0 shadow-sm relative">
            <?= e(mb_strtoupper(mb_substr($company->name, 0, 2))) ?>
          </div>
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <h1 class="text-xl font-bold text-slate-900"><?= e($company->name) ?></h1>
              <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $company->verification_status === 'verified' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' ?> border flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]"><?= $company->verification_status === 'verified' ? 'verified' : 'pending' ?></span>
                <?= e(match ($company->verification_status) { 'verified' => 'Đã xác thực doanh nghiệp', 'needs_revision' => 'Cần bổ sung hồ sơ', 'rejected' => 'Hồ sơ chưa được xác thực', default => 'Đang chờ xác thực' }) ?>
              </span>
            </div>
            <p class="text-xs text-slate-500 mt-1"><?= e($company->address ?: 'Chưa cập nhật địa chỉ doanh nghiệp') ?></p>
          </div>
        </div>

        <a href="post-job.php" class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-all shadow-sm shrink-0">
          <span class="material-symbols-outlined text-[18px]">add_circle</span>
          <span>Đăng tin tuyển dụng mới</span>
        </a>
      </div>

      <!-- THỐNG KÊ KPI CHÍNH -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tin đang mở</span>
            <div class="text-2xl font-bold text-slate-900 mt-1"><?= e(($jobCounts['approved'] ?? 0) + ($jobCounts['pending'] ?? 0) + ($jobCounts['reviewing'] ?? 0)) ?> <span class="text-xs font-semibold text-slate-400">tin</span></div>
            <div class="text-xs text-emerald-600 font-medium mt-1"><?= e($jobCounts['approved'] ?? 0) ?> tin đang được duyệt</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">campaign</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Hồ sơ ứng tuyển mới</span>
            <div class="text-2xl font-bold text-blue-600 mt-1"><?= e($applications->count()) ?> <span class="text-xs font-semibold text-slate-400">CV</span></div>
            <div class="text-xs text-rose-500 font-semibold mt-1"><?= e($applicationCounts['pending'] ?? 0) ?> CV chờ xem</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">contact_page</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Lịch phỏng vấn</span>
            <div class="text-2xl font-bold text-indigo-600 mt-1"><?= e($interviewCount) ?> <span class="text-xs font-semibold text-slate-400">ứng viên</span></div>
            <div class="text-xs text-slate-500 mt-1">Lịch phỏng vấn đã tạo</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">event_available</span>
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tỷ lệ phản hồi</span>
            <div class="text-2xl font-bold text-emerald-600 mt-1"><?= $applications->count() ? e((int) round((($applicationCounts['accepted'] ?? 0) + ($applicationCounts['rejected'] ?? 0)) / $applications->count() * 100)).'%' : '0%' ?></div>
            <div class="text-xs text-emerald-600 font-medium mt-1">Hồ sơ đã có kết quả</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">speed</span>
          </div>
        </div>
      </div>

      <!-- BẢNG TIN TUYỂN DỤNG VÀ SIDEBAR WIDGETS -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Cột trái: Bảng danh sách tin (8 Cols) -->
        <div id="jobs" class="lg:col-span-8 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4 min-w-0">
          <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
              <h2 class="text-base font-bold text-slate-900 tracking-tight">Quản lý tin tuyển dụng đang hoạt động</h2>
              <p class="text-xs text-slate-500 mt-0.5">Giám sát hiệu suất ứng tuyển và tùy chỉnh trạng thái các vị trí IT.</p>
            </div>
            
            <div class="relative w-full md:w-64">
              <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
              <input id="job-search" type="search" placeholder="Tìm theo chức danh..." class="w-full bg-slate-50 text-xs pl-9 pr-3 py-2 rounded-lg border border-slate-200 outline-none focus:border-blue-500 focus:bg-white transition-all"/>
            </div>
          </div>

          <!-- Tab Lọc Trạng Thái -->
          <div class="flex items-center gap-1 overflow-x-auto pb-1 border-b border-slate-100 text-xs">
            <button class="filter-tab px-3 py-1.5 rounded-lg font-semibold bg-blue-600 text-white transition-all shrink-0" data-filter="all">Tất cả (<span data-count="all"><?= e($jobs->count()) ?></span>)</button>
            <button class="filter-tab px-3 py-1.5 rounded-lg font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0" data-filter="active">Đang mở (<span data-count="active"><?= e($jobCounts['approved'] ?? 0) ?></span>)</button>
            <button class="filter-tab px-3 py-1.5 rounded-lg font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0" data-filter="pending">Chờ duyệt (<span data-count="pending"><?= e(($jobCounts['pending'] ?? 0) + ($jobCounts['reviewing'] ?? 0)) ?></span>)</button>
            <button class="filter-tab px-3 py-1.5 rounded-lg font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0" data-filter="paused">Tạm dừng (<span data-count="paused"><?= e($jobCounts['paused'] ?? 0) ?></span>)</button>
          </div>

          <!-- Table Container -->
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                  <th class="py-3 px-3">Vị trí tuyển dụng</th>
                  <th class="py-3 px-3">Ngày đăng / Hạn</th>
                  <th class="py-3 px-3">Hồ sơ</th>
                  <th class="py-3 px-3">Trạng thái</th>
                  <th class="py-3 px-3 text-right">Thao tác</th>
                </tr>
              </thead>
              <tbody id="job-table-body" class="divide-y divide-slate-100 text-slate-700">
                <?php foreach ($jobs as $job): ?>
                  <?php
                    $status = match ($job->status) { 'approved' => 'active', 'paused' => 'paused', 'closed' => 'closed', default => 'pending' };
                    $statusLabel = match ($job->status) { 'approved' => 'Đang mở', 'paused' => 'Tạm dừng', 'closed' => 'Đã đóng', 'rejected' => 'Bị từ chối', 'reviewing', 'pending' => 'Chờ duyệt', default => $job->status };
                  ?>
                  <tr data-status="<?= e($status) ?>" data-title="<?= e(mb_strtolower($job->title)) ?>" class="hover:bg-slate-50 transition-colors">
                    <td class="py-3.5 px-3"><div class="flex items-center gap-3"><div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 font-bold text-xs flex items-center justify-center shrink-0"><?= e(mb_strtoupper(mb_substr($job->title, 0, 2))) ?></div><div><a href="<?= e(route('employer.page', ['page' => 'job-detail', 'id' => $job->id])) ?>" class="job-title text-left text-xs font-bold text-slate-900 hover:text-blue-700"><?= e($job->title) ?></a><div class="text-[11px] text-slate-400 mt-0.5"><?= e($job->employment_type) ?> • <?= $job->salary_min || $job->salary_max ? e(number_format((float) $job->salary_min, 0, ',', '.').' - '.number_format((float) $job->salary_max, 0, ',', '.').' VNĐ') : 'Thỏa thuận' ?></div></div></div></td>
                    <td class="py-3.5 px-3 whitespace-nowrap text-xs"><div class="font-medium text-slate-800"><?= e(\Illuminate\Support\Carbon::parse($job->created_at)->format('d/m/Y')) ?></div><div class="text-[11px] text-slate-400">Hạn: <?= $job->deadline ? e(\Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y')) : '—' ?></div></td>
                    <td class="py-3.5 px-3 whitespace-nowrap"><a href="<?= e(route('employer.page', ['page' => 'review-applications', 'job_id' => $job->id])) ?>" class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200"><?= e($job->applications_count) ?> CV</a></td>
                    <td class="py-3.5 px-3"><span class="status-pill bg-slate-100 text-slate-700 border border-slate-200"><?= e($statusLabel) ?></span></td>
                    <td class="py-3.5 px-3 text-right"><a href="post-job.php?edit=<?= e($job->id) ?>" class="p-1.5 text-slate-500 hover:text-blue-600" title="Sửa tin"><span class="material-symbols-outlined text-[18px]">edit</span></a><?php if (in_array($job->status, ['approved', 'paused'], true)): ?><form action="<?= e(route('employer.jobs.status', $job->id)) ?>" method="POST" class="inline"><?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="<?= $job->status === 'approved' ? 'paused' : 'approved' ?>"><button class="p-1.5 text-slate-500 hover:text-rose-600" title="<?= $job->status === 'approved' ? 'Tạm dừng tin' : 'Mở lại tin' ?>"><span class="material-symbols-outlined text-[18px]"><?= $job->status === 'approved' ? 'pause_circle' : 'play_circle' ?></span></button></form><?php endif; ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (false): ?>
                <!-- Row 1 -->
                <tr data-status="active" data-title="Senior Fullstack Developer Node.js React" class="hover:bg-slate-50 transition-colors">
                  <td class="py-3.5 px-3">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 font-bold text-xs flex items-center justify-center shrink-0">FS</div>
                      <div>
                        <button class="job-title text-left font-bold text-slate-900 hover:text-blue-600 transition-colors text-xs" data-action="edit">Senior Fullstack Developer (Node.js/React)</button>
                        <div class="text-[11px] text-slate-400 mt-0.5">Toàn thời gian • $2,000 - $3,200</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap text-xs">
                    <div class="font-medium text-slate-800">15/10/2026</div>
                    <div class="text-[11px] text-slate-400">Hạn: 15/11/2026</div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">24 CV</span>
                    <div class="text-[11px] text-rose-500 font-medium mt-0.5">6 chưa xem</div>
                  </td>
                  <td class="py-3.5 px-3">
                    <span class="status-pill bg-emerald-50 text-emerald-700 border border-emerald-200">Đang mở</span>
                  </td>
                  <td class="py-3.5 px-3 text-right whitespace-nowrap">
                    <div class="flex items-center justify-end gap-1">
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="candidates" title="Xem ứng viên"><span class="material-symbols-outlined text-[18px]">group</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="edit" title="Chỉnh sửa"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="pause" title="Tạm dừng"><span class="material-symbols-outlined text-[18px]">pause_circle</span></button>
                    </div>
                  </td>
                </tr>

                <!-- Row 2 -->
                <tr data-status="active" data-title="PHP Backend Developer Laravel MySQL" class="hover:bg-slate-50 transition-colors">
                  <td class="py-3.5 px-3">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 font-bold text-xs flex items-center justify-center shrink-0">BE</div>
                      <div>
                        <button class="job-title text-left font-bold text-slate-900 hover:text-blue-600 transition-colors text-xs" data-action="edit">PHP Backend Developer (Laravel / MySQL)</button>
                        <div class="text-[11px] text-slate-400 mt-0.5">Hybrid • 18 - 30 triệu VND</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap text-xs">
                    <div class="font-medium text-slate-800">18/10/2026</div>
                    <div class="text-[11px] text-slate-400">Hạn: 18/11/2026</div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">15 CV</span>
                    <div class="text-[11px] text-rose-500 font-medium mt-0.5">3 chưa xem</div>
                  </td>
                  <td class="py-3.5 px-3">
                    <span class="status-pill bg-emerald-50 text-emerald-700 border border-emerald-200">Đang mở</span>
                  </td>
                  <td class="py-3.5 px-3 text-right whitespace-nowrap">
                    <div class="flex items-center justify-end gap-1">
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="candidates" title="Xem ứng viên"><span class="material-symbols-outlined text-[18px]">group</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="edit" title="Chỉnh sửa"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="pause" title="Tạm dừng"><span class="material-symbols-outlined text-[18px]">pause_circle</span></button>
                    </div>
                  </td>
                </tr>

                <!-- Row 3 -->
                <tr data-status="active" data-title="DevOps Engineer AWS CI CD Kubernetes" class="hover:bg-slate-50 transition-colors">
                  <td class="py-3.5 px-3">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 font-bold text-xs flex items-center justify-center shrink-0">DO</div>
                      <div>
                        <button class="job-title text-left font-bold text-slate-900 hover:text-blue-600 transition-colors text-xs" data-action="edit">DevOps Engineer (AWS, CI/CD, Kubernetes)</button>
                        <div class="text-[11px] text-slate-400 mt-0.5">Remote • $1,800 - $2,800</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap text-xs">
                    <div class="font-medium text-slate-800">20/10/2026</div>
                    <div class="text-[11px] text-slate-400">Hạn: 20/11/2026</div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">07 CV</span>
                    <div class="text-[11px] text-slate-400 mt-0.5">Đã xem hết</div>
                  </td>
                  <td class="py-3.5 px-3">
                    <span class="status-pill bg-emerald-50 text-emerald-700 border border-emerald-200">Đang mở</span>
                  </td>
                  <td class="py-3.5 px-3 text-right whitespace-nowrap">
                    <div class="flex items-center justify-end gap-1">
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="candidates" title="Xem ứng viên"><span class="material-symbols-outlined text-[18px]">group</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="edit" title="Chỉnh sửa"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="pause" title="Tạm dừng"><span class="material-symbols-outlined text-[18px]">pause_circle</span></button>
                    </div>
                  </td>
                </tr>

                <!-- Row 4 -->
                <tr data-status="expired" data-title="QA Automation Engineer Selenium Playwright" class="hover:bg-slate-50 transition-colors">
                  <td class="py-3.5 px-3">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 font-bold text-xs flex items-center justify-center shrink-0">QA</div>
                      <div>
                        <button class="job-title text-left font-bold text-slate-900 hover:text-blue-600 transition-colors text-xs" data-action="edit">QA Automation Engineer (Selenium/Playwright)</button>
                        <div class="text-[11px] text-slate-400 mt-0.5">Toàn thời gian • 20 - 35 triệu VND</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap text-xs">
                    <div class="font-medium text-slate-800">01/09/2026</div>
                    <div class="text-[11px] text-amber-600 font-semibold">Đã hết hạn</div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">18 CV</span>
                  </td>
                  <td class="py-3.5 px-3">
                    <span class="status-pill bg-amber-50 text-amber-700 border border-amber-200">Hết hạn</span>
                  </td>
                  <td class="py-3.5 px-3 text-right whitespace-nowrap">
                    <div class="flex items-center justify-end gap-1">
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="candidates" title="Xem ứng viên"><span class="material-symbols-outlined text-[18px]">group</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="resume" title="Đăng lại"><span class="material-symbols-outlined text-[18px]">refresh</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="archive" title="Đóng tin"><span class="material-symbols-outlined text-[18px]">archive</span></button>
                    </div>
                  </td>
                </tr>

                <!-- Row 5 -->
                <tr data-status="draft" data-title="Mobile Developer Flutter" class="hover:bg-slate-50 transition-colors">
                  <td class="py-3.5 px-3">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 font-bold text-xs flex items-center justify-center shrink-0">MB</div>
                      <div>
                        <button class="job-title text-left font-bold text-slate-900 hover:text-blue-600 transition-colors text-xs" data-action="edit">Mobile Developer (Flutter)</button>
                        <div class="text-[11px] text-slate-400 mt-0.5">Hybrid • Thỏa thuận</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap text-xs text-slate-400">
                    <div>—</div>
                    <div class="text-[11px]">Chưa xuất bản</div>
                  </td>
                  <td class="py-3.5 px-3 whitespace-nowrap">
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-400">0 CV</span>
                  </td>
                  <td class="py-3.5 px-3">
                    <span class="status-pill bg-slate-100 text-slate-600 border border-slate-200">Bản nháp</span>
                  </td>
                  <td class="py-3.5 px-3 text-right whitespace-nowrap">
                    <div class="flex items-center justify-end gap-1">
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="edit" title="Chỉnh sửa"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                      <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="publish" title="Xuất bản"><span class="material-symbols-outlined text-[18px]">publish</span></button>
                    </div>
                  </td>
                </tr>

                <?php endif; ?>
              </tbody>
            </table>
            <p id="empty-jobs" class="hidden py-8 text-center text-xs text-slate-400">Không tìm thấy tin tuyển dụng phù hợp.</p>
          </div>

          <!-- Phân trang -->
          <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <span id="pagination-summary">Đang hiển thị <?= e($jobs->count()) ?> tin tuyển dụng</span>
            <div class="flex items-center gap-1">
              <button id="page-prev" type="button" class="p-1 rounded border border-slate-200 bg-white text-slate-400 hover:text-slate-700 disabled:opacity-50"><span class="material-symbols-outlined text-base">chevron_left</span></button>
              <div id="page-buttons" class="flex items-center gap-1"></div>
              <button id="page-next" type="button" class="p-1 rounded border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 disabled:opacity-50"><span class="material-symbols-outlined text-base">chevron_right</span></button>
            </div>
          </div>
        </div>

        <!-- Cột phải: Widgets Thống kê Nguồn CV & Hồ sơ chờ duyệt (4 Cols) -->
        <div class="lg:col-span-4 space-y-6">
          
          <!-- Widget Thống kê hồ sơ -->
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
              <h3 class="font-bold text-slate-900 text-sm">Thống kê hồ sơ ứng tuyển</h3>
              <span class="material-symbols-outlined text-slate-400 text-[20px]">analytics</span>
            </div>
            <p class="text-xs text-slate-500">Tổng hợp theo dữ liệu ứng tuyển vào các tin của doanh nghiệp.</p>
            <div class="grid grid-cols-2 gap-3">
              <div class="rounded-lg bg-blue-50 p-4"><span class="block text-xs text-blue-700">Tổng hồ sơ</span><strong class="mt-1 block text-2xl text-blue-900"><?= e($applications->count()) ?></strong></div>
              <div class="rounded-lg bg-slate-50 p-4"><span class="block text-xs text-slate-600">Trong 30 ngày</span><strong class="mt-1 block text-2xl text-slate-900"><?= e($recentApplicationCount) ?></strong></div>
            </div>
          </div>

          <!-- Widget Hồ sơ mới nộp -->
          <div id="candidates" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
              <div>
                <h3 class="font-bold text-slate-900 text-sm">Hồ sơ mới nộp</h3>
                <span id="pending-count" class="text-xs text-blue-600 font-semibold block mt-0.5"><?= e($applicationCounts['pending'] ?? 0) ?> hồ sơ đang chờ hành động</span>
              </div>
              <a href="review-applications.php" class="text-xs text-blue-600 font-semibold hover:underline">Xem tất cả</a>
            </div>

            <div id="candidate-list" class="space-y-3">
              <?php foreach ($applications->take(5) as $application): ?>
              <?php $applicantName = $application->applicant_name ?: $application->full_name; ?>
              <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs space-y-2">
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center shrink-0"><?= e(mb_strtoupper(mb_substr($applicantName, 0, 2))) ?></div>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between">
                      <h4 class="font-bold text-slate-900"><?= e($applicantName) ?></h4>
                      <span class="text-[10px] text-slate-400"><?= e(\Illuminate\Support\Carbon::parse($application->applied_at)->diffForHumans()) ?></span>
                    </div>
                    <p class="text-blue-600 font-semibold text-[11px] truncate"><?= e($application->job_title) ?></p>
                    <p class="text-slate-500 text-[11px] mt-0.5"><?= e($application->candidate_title ?: 'Ứng viên') ?> · <?= e(match ($application->status) { 'pending' => 'Chờ xem', 'reviewing' => 'Đã xem', 'interview' => 'Phỏng vấn', 'accepted' => 'Đã tuyển', 'rejected' => 'Từ chối', default => $application->status }) ?></p>
                  </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-1 border-t border-slate-200/60">
                  <?php if ($application->cv_path && $application->cv_type !== 'archhire-builder'): ?><a href="<?= e(route('employer.applications.cv', $application->id)) ?>" class="px-2.5 py-1 rounded bg-white border border-slate-300 font-semibold text-slate-700 hover:bg-slate-100">Tải CV</a><?php endif; ?>
                  <?php if ($application->status === 'pending'): ?><form action="<?= e(route('employer.applications.update', $application->id)) ?>" method="POST"><?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="reviewing"><button class="px-2.5 py-1 rounded bg-blue-600 font-semibold text-white hover:bg-blue-700">Đánh dấu đã xem</button></form><?php endif; ?>
                </div>
              </div>
              <?php endforeach; ?>
              <?php if ($applications->isEmpty()): ?><p class="rounded-lg border border-dashed border-slate-300 p-4 text-center text-xs text-slate-500">Chưa có hồ sơ ứng tuyển.</p><?php endif; ?>
            </div>
          </div>

        </div>

      </div>

    </main>
  </div>

  <!-- MODAL ĐĂNG / SỬA TIN TUYỂN DỤNG CHUẨN ARCHHIRE -->
  <div id="job-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-xl max-w-xl w-full shadow-2xl overflow-hidden flex flex-col">
      
      <!-- Modal Header -->
      <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-400 text-[20px]">post_add</span>
          <h3 id="modal-title" class="font-bold text-base">Đăng tin tuyển dụng nhanh</h3>
        </div>
        <button id="close-job-modal" class="text-slate-400 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <!-- Modal Form Body -->
      <form id="job-form" class="p-6 space-y-4 text-xs">
        <input id="editing-row" type="hidden">
        
        <div>
          <label for="job-name" class="block font-semibold text-slate-700 mb-1">Chức danh tuyển dụng <span class="text-rose-500">*</span></label>
          <input id="job-name" required maxlength="120" placeholder="VD: Senior Backend Engineer (Go / Microservices)" class="w-full border border-slate-300 bg-slate-50 focus:bg-white rounded-lg p-2.5 outline-none focus:border-blue-500 transition-colors"/>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label for="job-level" class="block font-semibold text-slate-700 mb-1">Cấp bậc</label>
            <select id="job-level" class="w-full border border-slate-300 bg-slate-50 focus:bg-white rounded-lg p-2.5 outline-none focus:border-blue-500 cursor-pointer">
              <option>Junior (1-2 năm)</option>
              <option>Middle (2-4 năm)</option>
              <option selected>Senior (4-7 năm)</option>
              <option>Tech Lead / Architect</option>
            </select>
          </div>

          <div>
            <label for="job-worktype" class="block font-semibold text-slate-700 mb-1">Hình thức làm việc</label>
            <select id="job-worktype" class="w-full border border-slate-300 bg-slate-50 focus:bg-white rounded-lg p-2.5 outline-none focus:border-blue-500 cursor-pointer">
              <option>Toàn thời gian (Tại văn phòng)</option>
              <option selected>Hybrid (Linh hoạt)</option>
              <option>Remote 100%</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label for="job-salary" class="block font-semibold text-slate-700 mb-1">Mức lương đề xuất</label>
            <input id="job-salary" placeholder="VD: $1,500 - $2,500 hoặc Thỏa thuận" class="w-full border border-slate-300 bg-slate-50 focus:bg-white rounded-lg p-2.5 outline-none focus:border-blue-500 transition-colors"/>
          </div>

          <div>
            <label for="job-deadline" class="block font-semibold text-slate-700 mb-1">Hạn nộp hồ sơ</label>
            <input id="job-deadline" type="date" class="w-full border border-slate-300 bg-slate-50 focus:bg-white rounded-lg p-2.5 outline-none focus:border-blue-500 cursor-pointer"/>
          </div>
        </div>

        <div>
          <label for="job-skills" class="block font-semibold text-slate-700 mb-1">Kỹ năng chính (phân cách bằng dấu phẩy)</label>
          <input id="job-skills" placeholder="Node.js, TypeScript, PostgreSQL, Docker, AWS" class="w-full border border-slate-300 bg-slate-50 focus:bg-white rounded-lg p-2.5 outline-none focus:border-blue-500 transition-colors"/>
        </div>

        <!-- Footer Actions -->
        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
          <span id="remaining-posts" class="text-[11px] text-slate-500">Còn 14 lượt đăng trong gói tháng</span>
          <div class="flex items-center gap-2">
            <button id="cancel-job-modal" type="button" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100">Hủy</button>
            <button id="save-job" type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-sm">Xuất bản tin ngay</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-5 right-5 z-50 hidden bg-slate-900 text-white text-xs px-4 py-3 rounded-lg shadow-xl flex items-center gap-2">
    <span class="material-symbols-outlined text-blue-400 text-[18px]">info</span>
    <span id="toast-message">Thông báo hệ thống</span>
  </div>

  <!-- JAVASCRIPT LOGIC DỮ LIỆU & THAO TÁC -->
  <script>
    (() => {
      const $ = (selector, root = document) => root.querySelector(selector);
      const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
      const modal = $("#job-modal");
      const form = $("#job-form");
      const tableBody = $("#job-table-body");
      const searchInput = $("#job-search");
      const toast = $("#toast");

      let activeFilter = "all";
      let currentPage = 1;
      const pageSize = 4;
      let toastTimer;

      function notify(message) {
        $("#toast-message").textContent = message;
        toast.classList.remove("hidden");
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add("hidden"), 3000);
      }

      function openModal(row = null) {
        form.reset();
        $("#editing-row").value = "";
        $("#modal-title").textContent = row ? "Chỉnh sửa tin tuyển dụng" : "Đăng tin tuyển dụng nhanh";
        $("#save-job").textContent = row ? "Lưu thay đổi" : "Xuất bản tin ngay";
        if (row) {
          $("#editing-row").value = row.dataset.title || "";
          $("#job-name").value = $(".job-title", row).textContent.trim();
        } else {
          $("#job-deadline").value = "2026-11-30";
        }
        modal.classList.remove("hidden");
        $("#job-name").focus();
      }

      function closeModal() {
        modal.classList.add("hidden");
      }

      function filteredRows() {
        const query = searchInput.value.trim().toLocaleLowerCase("vi");
        return $$("#job-table-body tr").filter(row => {
          const matchesFilter = activeFilter === "all" || row.dataset.status === activeFilter;
          const matchesSearch = (row.dataset.title || "").toLocaleLowerCase("vi").includes(query);
          return matchesFilter && matchesSearch;
        });
      }

      function updateCounts() {
        const rows = $$("#job-table-body tr");
        const counts = {
          all: rows.length,
          active: rows.filter(row => row.dataset.status === "active").length,
          pending: rows.filter(row => row.dataset.status === "pending").length,
          paused: rows.filter(row => row.dataset.status === "paused").length
        };
        $$("[data-count]").forEach(el => { el.textContent = counts[el.dataset.count] || 0; });
      }

      function renderTable() {
        const allRows = $$("#job-table-body tr");
        const rows = filteredRows();
        const pageCount = Math.max(1, Math.ceil(rows.length / pageSize));
        currentPage = Math.min(currentPage, pageCount);
        allRows.forEach(row => { row.classList.add("hidden"); });
        const start = (currentPage - 1) * pageSize;
        rows.slice(start, start + pageSize).forEach(row => row.classList.remove("hidden"));

        $("#empty-jobs").classList.toggle("hidden", rows.length > 0);
        $("#pagination-summary").textContent = rows.length
          ? `Hiển thị ${start + 1}–${Math.min(start + pageSize, rows.length)} trong tổng số ${rows.length} tin đăng`
          : "Không có tin tuyển dụng để hiển thị";

        const pageButtons = $("#page-buttons");
        pageButtons.replaceChildren();
        for (let page = 1; page <= pageCount; page++) {
          const button = document.createElement("button");
          button.type = "button";
          button.dataset.page = String(page);
          button.textContent = String(page);
          button.className = page === currentPage
            ? "w-7 h-7 rounded border border-blue-600 bg-blue-600 text-white font-bold"
            : "w-7 h-7 rounded border border-slate-200 bg-white text-slate-700 hover:bg-slate-100";
          pageButtons.append(button);
        }
        $("#page-prev").disabled = currentPage <= 1;
        $("#page-next").disabled = currentPage >= pageCount;
      }

      function setFilter(filter) {
        activeFilter = filter;
        currentPage = 1;
        $$(".filter-tab").forEach(button => {
          const selected = button.dataset.filter === filter;
          button.classList.toggle("bg-blue-600", selected);
          button.classList.toggle("text-white", selected);
          button.classList.toggle("font-semibold", selected);
          button.classList.toggle("font-medium", !selected);
          button.classList.toggle("text-slate-600", !selected);
        });
        renderTable();
      }

      function createJobRow(title, status = "active", salary = "Thỏa thuận") {
        const row = document.createElement("tr");
        const initials = title.split(/\s+/).slice(0, 2).map(word => word[0]).join("").toUpperCase();
        row.className = "hover:bg-slate-50 transition-colors";
        row.dataset.status = status;
        row.dataset.title = title.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
        row.innerHTML = `
          <td class="py-3.5 px-3">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 font-bold text-xs flex items-center justify-center shrink-0">${initials}</div>
              <div>
                <button class="job-title text-left font-bold text-slate-900 hover:text-blue-600 transition-colors text-xs" data-action="edit"></button>
                <div class="text-[11px] text-slate-400 mt-0.5">Hybrid • ${salary}</div>
              </div>
            </div>
          </td>
          <td class="py-3.5 px-3 whitespace-nowrap text-xs">
            <div class="font-medium text-slate-800">${new Date().toLocaleDateString("vi-VN")}</div>
            <div class="text-[11px] text-slate-400">Hạn: Chưa đặt</div>
          </td>
          <td class="py-3.5 px-3 whitespace-nowrap">
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">0 CV</span>
          </td>
          <td class="py-3.5 px-3">
            <span class="status-pill bg-emerald-50 text-emerald-700 border border-emerald-200">Đang mở</span>
          </td>
          <td class="py-3.5 px-3 text-right whitespace-nowrap">
            <div class="flex items-center justify-end gap-1">
              <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="candidates" title="Xem ứng viên"><span class="material-symbols-outlined text-[18px]">group</span></button>
              <button class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="edit" title="Chỉnh sửa"><span class="material-symbols-outlined text-[18px]">edit</span></button>
              <button class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors" data-action="pause" title="Tạm dừng"><span class="material-symbols-outlined text-[18px]">pause_circle</span></button>
            </div>
          </td>`;
        $(".job-title", row).textContent = title;
        return row;
      }

      $("#close-job-modal").addEventListener("click", closeModal);
      $("#cancel-job-modal").addEventListener("click", closeModal);

      form.addEventListener("submit", event => {
        event.preventDefault();
        const title = $("#job-name").value.trim();
        if (!title) return;

        const editingTitle = $("#editing-row").value;
        if (editingTitle) {
          const row = $$("#job-table-body tr").find(item => item.dataset.title === editingTitle);
          if (row) {
            $(".job-title", row).textContent = title;
          }
          notify("Đã lưu thay đổi tin tuyển dụng.");
        } else {
          const row = createJobRow(title, "active", $("#job-salary").value.trim() || "Thỏa thuận");
          tableBody.prepend(row);
          notify("Đã đăng tin tuyển dụng mới thành công!");
        }

        closeModal();
        updateCounts();
        setFilter("all");
      });

      $$(".filter-tab").forEach(button => button.addEventListener("click", () => setFilter(button.dataset.filter)));
      searchInput.addEventListener("input", () => { currentPage = 1; renderTable(); });
      $("#page-buttons").addEventListener("click", event => {
        const button = event.target.closest("[data-page]");
        if (!button) return;
        currentPage = Number(button.dataset.page);
        renderTable();
      });
      $("#page-prev").addEventListener("click", () => { currentPage--; renderTable(); });
      $("#page-next").addEventListener("click", () => { currentPage++; renderTable(); });

      tableBody.addEventListener("click", event => {
        const button = event.target.closest("[data-action]");
        if (!button) return;
        const row = button.closest("tr");
        const action = button.dataset.action;
        const title = $(".job-title", row)?.textContent.trim() || "Tin tuyển dụng";

        if (action === "edit") {
          openModal(row);
        } else if (action === "candidates") {
          notify(`Đang xem danh sách ứng viên cho: ${title}`);
        } else if (action === "pause") {
          row.dataset.status = "paused";
          const status = row.querySelector(".status-pill");
          status.textContent = "Tạm dừng";
          status.className = "status-pill bg-slate-100 text-slate-600 border border-slate-200";
          notify("Đã tạm dừng tin tuyển dụng.");
          updateCounts();
          setFilter(activeFilter);
        }
      });

      updateCounts();
      renderTable();
    })();
  </script>
</body>
</html>