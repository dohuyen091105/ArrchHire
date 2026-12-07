<?php
$formatSalary = static function ($minimum, $maximum): string {
    $minimum = (float) ($minimum ?? 0);
    $maximum = (float) ($maximum ?? 0);
    if ($minimum && $maximum) {
        return number_format($minimum / 1000000, 0).' - '.number_format($maximum / 1000000, 0).' triệu';
    }
    if ($minimum) {
        return 'Từ '.number_format($minimum / 1000000, 0).' triệu';
    }
    if ($maximum) {
        return 'Đến '.number_format($maximum / 1000000, 0).' triệu';
    }

    return 'Thỏa thuận';
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Tổng quan Ứng viên</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>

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
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page bg-slate-50 text-slate-800 antialiased min-h-screen flex">

  <!-- SIDEBAR NAVIGATION -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-0 md:pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <span>Ứng viên</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Tổng quan hoạt động tìm việc</span>
      </div>

      <div class="flex items-center gap-4">
        <button id="notifications-button" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
        </button>

        <div class="h-6 w-px bg-slate-200"></div>

        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-6 p-4 sm:p-6 lg:p-8">
      <?php if (session('status') || $errors->any()): ?>
        <div role="status" class="rounded-lg border px-4 py-3 text-sm <?= $errors->any() ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' ?>"><?= e(session('status') ?? $errors->first()) ?></div>
      <?php endif; ?>

      <!-- WELCOME BANNER -->
      <section class="rounded-xl bg-gradient-to-r from-slate-900 to-blue-900 p-6 text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
        <div>
          <h1 class="text-2xl font-bold tracking-tight">Xin chào, <?= e($user->name) ?> 👋</h1>
          <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-300">Theo dõi hồ sơ ứng tuyển, khám phá cơ hội nghề nghiệp và cập nhật hồ sơ cá nhân của bạn ngay tại đây.</p>
          <a href="jobs.php" class="inline-flex items-center gap-2 mt-5 px-4 py-2.5 rounded-lg bg-white text-slate-900 text-sm font-semibold hover:bg-blue-50 transition-colors">
            <span class="material-symbols-outlined text-[18px]">search</span> Tìm việc làm
          </a>
        </div>
        <div class="hidden md:flex w-20 h-20 rounded-2xl bg-white/10 border border-white/10 items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[44px] text-blue-200">work</span>
        </div>
      </section>

      <!-- QUICK JOB SEARCH -->
      <section class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="mb-4">
          <h2 class="text-base font-bold text-slate-900">Tìm kiếm việc làm</h2>
          <p class="text-xs text-slate-500 mt-1">Tìm công việc theo chức danh, kỹ năng hoặc địa điểm mong muốn.</p>
        </div>
        <form action="jobs.php" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
          <div class="md:col-span-5 relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
            <input name="keyword" type="search" placeholder="Tên công việc, kỹ năng..." class="w-full bg-slate-50 text-sm pl-10 pr-3 py-3 rounded-lg border border-slate-200 outline-none focus:border-blue-500 focus:bg-white transition-all">
          </div>
          <div class="md:col-span-4 relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">location_on</span>
            <input name="location" type="text" placeholder="Địa điểm làm việc" class="w-full bg-slate-50 text-sm pl-10 pr-3 py-3 rounded-lg border border-slate-200 outline-none focus:border-blue-500 focus:bg-white transition-all">
          </div>
          <button type="submit" class="md:col-span-3 inline-flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined text-[18px]">search</span> Tìm việc ngay
          </button>
        </form>
      </section>

      <!-- CANDIDATE KPI -->
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div><span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Đơn ứng tuyển</span><div class="text-2xl font-bold text-slate-900 mt-1"><?= (int) ($applicationCounts->total ?? 0) ?></div><div class="text-xs text-blue-600 font-medium mt-1">Hồ sơ đã gửi</div></div>
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]">description</span></div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div><span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Việc làm đã lưu</span><div class="text-2xl font-bold text-slate-900 mt-1"><?= $savedCount ?></div><div class="text-xs text-rose-500 font-medium mt-1">Cơ hội bạn quan tâm</div></div>
          <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]">favorite</span></div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div><span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Lịch phỏng vấn</span><div class="text-2xl font-bold text-indigo-600 mt-1"><?= $upcomingInterviews->count() ?></div><div class="text-xs text-slate-500 mt-1">Cuộc hẹn sắp tới</div></div>
          <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]">event_available</span></div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div><span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Hoàn thiện hồ sơ</span><div class="text-2xl font-bold text-emerald-600 mt-1"><?= $profileCompletion ?>%</div><div class="text-xs text-emerald-600 font-medium mt-1">Hãy cập nhật thêm thông tin</div></div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[24px]">person</span></div>
        </div>
      </section>

      <!-- MAIN DASHBOARD GRID -->
      <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Recommended jobs -->
        <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4 min-w-0">
          <div class="flex items-center justify-between gap-3">
            <div><h2 class="text-base font-bold text-slate-900">Việc làm gợi ý</h2><p class="text-xs text-slate-500 mt-1">Một số cơ hội có thể phù hợp với bạn.</p></div>
            <a href="jobs.php" class="text-xs text-blue-600 font-semibold hover:underline whitespace-nowrap">Xem tất cả</a>
          </div>
          <div class="divide-y divide-slate-100">
            <?php foreach ($jobs as $job): ?>
              <article class="py-4">
                <div class="flex items-start gap-3">
                  <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700"><?= e(\Illuminate\Support\Str::substr($job->company_name ?? 'J', 0, 3)) ?></div>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-2"><div><h3 class="text-sm font-bold text-slate-900"><?= e($job->title) ?></h3><p class="mt-1 text-xs text-slate-500"><?= e($job->company_name ?? 'Nhà tuyển dụng') ?></p></div>
                      <form action="<?= e(route('candidate.jobs.save')) ?>" method="POST"><?= csrf_field() ?><input type="hidden" name="job_id" value="<?= e($job->id) ?>"><button type="submit" class="p-1.5 text-rose-500" aria-label="<?= in_array($job->id, $savedJobIds) ? 'Bỏ lưu' : 'Lưu việc làm' ?>"><span class="material-symbols-outlined"><?= in_array($job->id, $savedJobIds) ? 'favorite' : 'favorite_border' ?></span></button></form>
                    </div>
                    <p class="mt-2 text-xs text-slate-500"><?= e($job->location ?: 'Linh hoạt') ?> · <?= e($formatSalary($job->salary_min, $job->salary_max)) ?></p>
                    <a href="/views/candidate/job-detail.php?id=<?= e($job->id) ?>" class="mt-2 inline-flex text-xs font-semibold text-blue-600 hover:underline">Xem chi tiết</a>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
            <?php if (false): ?>
            <article class="py-4 first:pt-1">
              <div class="flex items-start gap-3">
                <div class="w-11 h-11 rounded-lg bg-blue-50 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">JH</div>
                <div class="min-w-0 flex-1">
                  <div class="flex items-start justify-between gap-2"><div><h3 class="text-sm font-bold text-slate-900">PHP Developer</h3><p class="text-xs text-slate-500 mt-1">ArchHire Technology</p></div><button type="button" class="save-job p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50" aria-pressed="false" title="Lưu việc làm"><span class="material-symbols-outlined text-[20px]">favorite</span></button></div>
                  <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500"><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">location_on</span>TP. Hồ Chí Minh</span><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">payments</span>15 - 22 triệu</span></div>
                  <div class="mt-3 flex flex-wrap gap-2"><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">PHP</span><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">Laravel</span><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">MySQL</span></div>
                  <a href="job-detail.php?id=1" class="inline-flex items-center gap-1 mt-3 text-xs font-semibold text-blue-600 hover:underline">Xem chi tiết <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                </div>
              </div>
            </article>
            <article class="py-4">
              <div class="flex items-start gap-3">
                <div class="w-11 h-11 rounded-lg bg-orange-50 text-orange-700 font-bold text-xs flex items-center justify-center shrink-0">FPT</div>
                <div class="min-w-0 flex-1">
                  <div class="flex items-start justify-between gap-2"><div><h3 class="text-sm font-bold text-slate-900">Frontend Developer</h3><p class="text-xs text-slate-500 mt-1">FPT Software</p></div><button type="button" class="save-job p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50" aria-pressed="false" title="Lưu việc làm"><span class="material-symbols-outlined text-[20px]">favorite</span></button></div>
                  <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500"><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">location_on</span>TP. Hồ Chí Minh</span><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">payments</span>18 - 25 triệu</span></div>
                  <div class="mt-3 flex flex-wrap gap-2"><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">JavaScript</span><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">React</span><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">HTML/CSS</span></div>
                  <a href="job-detail.php?id=2" class="inline-flex items-center gap-1 mt-3 text-xs font-semibold text-blue-600 hover:underline">Xem chi tiết <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                </div>
              </div>
            </article>
            <article class="py-4 pb-1">
              <div class="flex items-start gap-3">
                <div class="w-11 h-11 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0">TV</div>
                <div class="min-w-0 flex-1">
                  <div class="flex items-start justify-between gap-2"><div><h3 class="text-sm font-bold text-slate-900">Backend Developer</h3><p class="text-xs text-slate-500 mt-1">TechViet Solutions</p></div><button type="button" class="save-job p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50" aria-pressed="false" title="Lưu việc làm"><span class="material-symbols-outlined text-[20px]">favorite</span></button></div>
                  <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500"><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">location_on</span>Hà Nội</span><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">payments</span>17 - 24 triệu</span></div>
                  <div class="mt-3 flex flex-wrap gap-2"><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">PHP</span><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">API</span><span class="rounded bg-slate-100 px-2 py-1 text-[10px] text-slate-600">MySQL</span></div>
                  <a href="job-detail.php?id=3" class="inline-flex items-center gap-1 mt-3 text-xs font-semibold text-blue-600 hover:underline">Xem chi tiết <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                </div>
              </div>
            </article>
            <?php endif; ?>
          </div>
        </div>

        <!-- Right column: profile and upcoming interview -->
        <div class="lg:col-span-5 space-y-6 min-w-0">
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between"><h3 class="font-bold text-slate-900 text-sm">Hồ sơ cá nhân</h3><a href="profile.php" class="text-xs text-blue-600 font-semibold hover:underline">Cập nhật</a></div>
            <div class="flex items-center gap-3"><div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-800"><?= e(\Illuminate\Support\Str::substr($candidate->full_name, 0, 2)) ?></div><div><p class="text-sm font-bold text-slate-900"><?= e($candidate->full_name) ?></p><p class="mt-1 text-xs text-slate-500"><?= e($candidate->job_title ?: 'Ứng viên') ?></p></div></div>
            <div class="flex items-center justify-between text-xs"><span class="text-slate-500">Mức độ hoàn thiện</span><span class="font-bold text-blue-700"><?= $profileCompletion ?>%</span></div>
            <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden"><div class="h-full rounded-full bg-blue-600" style="width:<?= $profileCompletion ?>%"></div></div>
            <p class="text-xs text-slate-500 leading-5">Bổ sung kỹ năng và kinh nghiệm làm việc để giúp nhà tuyển dụng hiểu rõ hơn về bạn.</p>
            <a href="profile.php" class="w-full inline-flex justify-center items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-blue-700"><span class="material-symbols-outlined text-[17px]">edit</span> Hoàn thiện hồ sơ</a>
          </div>

          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between"><h3 class="font-bold text-slate-900 text-sm">Lịch phỏng vấn sắp tới</h3><a href="applications.php" class="text-xs text-blue-600 font-semibold hover:underline">Chi tiết</a></div>
            <?php if ($upcomingInterviews->isEmpty()): ?>
              <p class="text-xs text-slate-500">Chưa có lịch phỏng vấn sắp tới.</p>
            <?php endif; ?>
            <?php foreach ($upcomingInterviews as $interview): ?>
              <div class="flex gap-3 rounded-lg border border-blue-100 bg-blue-50/60 p-3">
                <div class="w-11 h-11 rounded-lg bg-white text-blue-700 flex flex-col items-center justify-center shrink-0 border border-blue-100"><span class="text-[10px] font-semibold"><?= e(\Illuminate\Support\Carbon::parse($interview->scheduled_at)->format('M')) ?></span><span class="text-lg font-bold leading-5"><?= e(\Illuminate\Support\Carbon::parse($interview->scheduled_at)->format('d')) ?></span></div>
                <div class="min-w-0"><p class="text-xs font-bold text-slate-900"><?= e($interview->job_title) ?></p><p class="text-[11px] text-slate-500 mt-1"><?= e($interview->company_name ?? 'Nhà tuyển dụng') ?></p><p class="text-[11px] text-blue-700 mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">schedule</span><?= e(\Illuminate\Support\Carbon::parse($interview->scheduled_at)->format('d/m/Y H:i')) ?> · <?= e($interview->location ?: 'Theo thông tin nhà tuyển dụng') ?></p></div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-xs text-blue-900 flex items-start gap-3">
            <span class="material-symbols-outlined text-blue-600 text-[20px] shrink-0">tips_and_updates</span>
            <div><p class="font-bold">Mẹo tìm việc</p><p class="mt-1 leading-5">Cập nhật CV thường xuyên và điều chỉnh hồ sơ theo từng vị trí ứng tuyển để tăng cơ hội được chú ý.</p></div>
          </div>
        </div>
      </section>

      <!-- RECENT APPLICATIONS -->
      <section class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex items-center justify-between gap-3"><div><h2 class="text-base font-bold text-slate-900">Đơn ứng tuyển gần đây</h2><p class="text-xs text-slate-500 mt-1">Theo dõi trạng thái hồ sơ đã gửi đến nhà tuyển dụng.</p></div><a href="applications.php" class="text-xs text-blue-600 font-semibold hover:underline whitespace-nowrap">Xem tất cả</a></div>
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm"><thead><tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold text-xs"><th class="py-3 px-3">Vị trí ứng tuyển</th><th class="py-3 px-3">Công ty</th><th class="py-3 px-3">Ngày nộp</th><th class="py-3 px-3">Trạng thái</th><th class="py-3 px-3 text-right">Thao tác</th></tr></thead><tbody class="divide-y divide-slate-100">
          <?php if ($recentApplications->isEmpty()): ?>
            <tr><td colspan="5" class="py-6 text-center text-xs text-slate-500">Chưa có đơn ứng tuyển nào.</td></tr>
          <?php endif; ?>
          <?php foreach ($recentApplications as $application): ?>
            <?php [$statusLabel, $statusClasses] = match ($application->status) {
                'pending' => ['Chờ duyệt', 'border-amber-200 bg-amber-50 text-amber-800'],
                'reviewing' => ['Đang xem xét', 'border-blue-200 bg-blue-50 text-blue-800'],
                'interview' => ['Mời phỏng vấn', 'border-violet-200 bg-violet-50 text-violet-800'],
                'accepted' => ['Đã duyệt / Trúng tuyển', 'border-emerald-200 bg-emerald-50 text-emerald-800'],
                'rejected' => ['Không được duyệt', 'border-rose-200 bg-rose-50 text-rose-800'],
                'withdrawn' => ['Đã hủy', 'border-slate-200 bg-slate-100 text-slate-700'],
                default => [$application->status, 'border-slate-200 bg-slate-100 text-slate-700'],
            }; ?>
            <tr class="hover:bg-slate-50"><td class="py-3.5 px-3 text-xs font-semibold text-slate-900"><?= e($application->job_title) ?></td><td class="py-3.5 px-3 text-xs text-slate-600"><?= e($application->company_name ?? 'Nhà tuyển dụng') ?></td><td class="py-3.5 px-3 text-xs text-slate-600 whitespace-nowrap"><?= e(\Illuminate\Support\Carbon::parse($application->applied_at)->format('d/m/Y')) ?></td><td class="py-3.5 px-3"><span class="status-pill border <?= e($statusClasses) ?>"><?= e($statusLabel) ?></span></td><td class="py-3.5 px-3 text-right"><a href="/views/candidate/application-detail.php?id=<?= e($application->id) ?>" class="text-xs font-semibold text-blue-600 hover:underline">Chi tiết</a></td></tr>
          <?php endforeach; ?>
        </tbody></table></div>
      </section>

    </main>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-5 right-5 z-50 hidden bg-slate-900 text-white text-xs px-4 py-3 rounded-lg shadow-xl flex items-center gap-2">
    <span class="material-symbols-outlined text-blue-400 text-[18px]">info</span>
    <span id="toast-message">Thông báo hệ thống</span>
  </div>

  <!-- JAVASCRIPT: CANDIDATE DASHBOARD INTERACTIONS -->
  <script>
    (() => {
      const toast = document.getElementById('toast');
      const toastMessage = document.getElementById('toast-message');
      let toastTimer;
      function notify(message) {
        toastMessage.textContent = message;
        toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
      }
      document.querySelectorAll('.save-job').forEach(button => {
        button.addEventListener('click', () => {
          const saved = button.getAttribute('aria-pressed') === 'true';
          button.setAttribute('aria-pressed', String(!saved));
          const icon = button.querySelector('.material-symbols-outlined');
          icon.style.fontVariationSettings = !saved ? "'FILL' 1" : "'FILL' 0";
          button.classList.toggle('text-rose-600', !saved);
          button.classList.toggle('text-slate-400', saved);
          notify(!saved ? 'Đã lưu việc làm vào danh sách quan tâm.' : 'Đã bỏ lưu việc làm.');
        });
      });
      const notificationButton = document.getElementById('notifications-button');
      if (notificationButton) notificationButton.addEventListener('click', () => {
        window.location.href = 'notifications.php';
      });
    })();
  </script>
</body>
</html>
