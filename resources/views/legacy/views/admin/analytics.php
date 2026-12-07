<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Thống kê & Báo cáo Tổng quan</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] },
          colors: {
            brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#2563eb', 600: '#1d4ed8', 700: '#1e40af', 900: '#0f172a' }
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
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
        <span>Tổng quan</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Thống kê & Báo cáo</span>
      </div>

      <div class="flex items-center gap-4">
        <a href="notifications.php" aria-label="Mở thông báo" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <?php if ($unreadNotifications > 0): ?><span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white"><?= e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?></span><?php endif; ?>
        </a>

        <div class="h-6 w-px bg-slate-200"></div>

        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="p-8 space-y-6 max-w-7xl mx-auto w-full">
      
      <!-- TIÊU ĐỀ & LỌC THỜI GIAN -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Báo cáo & Thống kê Hệ thống</h1>
          <p class="text-sm text-slate-500 mt-1">Theo dõi các chỉ số tăng trưởng người dùng, tuyển dụng và hoạt động kiểm duyệt sàn ArchHire.</p>
        </div>

        <div class="flex items-center gap-3">
          <span class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-600">Tổng số liệu · xu hướng 12 tháng</span>
          <button onclick="exportAnalyticsCsv()" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-all shadow-sm">
            <span class="material-symbols-outlined text-[18px]">download</span>
            <span>Xuất CSV</span>
          </button>
        </div>
      </div>

      <!-- KPI METRICS SUMMARY CARDS -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-400 uppercase">Ứng viên</span>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">Tổng số</span>
          </div>
          <div class="text-2xl font-bold text-slate-900 mt-2"><?= e($stats['candidates']) ?></div>
          <p class="text-xs text-slate-500 mt-1">Ứng viên đã đăng ký</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-400 uppercase">Tin đăng xuất bản</span>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">Tổng số</span>
          </div>
          <div class="text-2xl font-bold text-blue-600 mt-2"><?= e($stats['approved_jobs']) ?></div>
          <p class="text-xs text-slate-500 mt-1">Tổng tin đăng: <?= e($stats['jobs']) ?></p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-400 uppercase">Doanh nghiệp Tích Xanh</span>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">Tổng số</span>
          </div>
          <div class="text-2xl font-bold text-slate-900 mt-2"><?= e($stats['verified_companies']) ?></div>
          <p class="text-xs text-slate-500 mt-1">Doanh nghiệp đã xác minh / <?= e($stats['companies']) ?></p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-400 uppercase">Hồ sơ ứng tuyển</span>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">Tổng số</span>
          </div>
          <div class="text-2xl font-bold text-indigo-600 mt-2"><?= e($stats['applications']) ?></div>
          <p class="text-xs text-slate-500 mt-1">Tổng lượt ứng tuyển trên hệ thống</p>
        </div>
      </div>

      <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
          <div><h2 class="font-bold text-slate-900">Tin đăng theo tháng</h2><p class="text-xs text-slate-500">Số tin được tạo trong 12 tháng gần nhất.</p></div>
          <?php $maxMonthlyJobs = max($monthlyJobs->pluck('total')->all() ?: [1]); ?>
          <?php if ($monthlyJobs->isEmpty()): ?><p class="py-8 text-center text-sm text-slate-500">Chưa có dữ liệu tuyển dụng theo tháng.</p><?php endif; ?>
          <?php foreach ($monthlyJobs as $month): ?><div class="flex items-center gap-3 text-xs"><span class="w-16 text-slate-500"><?= e(sprintf('%02d/%d', $month->month, $month->year)) ?></span><div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-blue-600" style="width: <?= e(max(3, (int) round($month->total / $maxMonthlyJobs * 100))) ?>%"></div></div><strong class="w-8 text-right text-slate-700"><?= e($month->total) ?></strong></div><?php endforeach; ?>
        </div>
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
          <div><h2 class="font-bold text-slate-900">Tin theo danh mục</h2><p class="text-xs text-slate-500">Tổng tin tuyển dụng gắn với từng danh mục.</p></div>
          <?php if ($categoryStats->isEmpty()): ?><p class="py-8 text-center text-sm text-slate-500">Chưa có danh mục nghề nghiệp.</p><?php endif; ?>
          <?php foreach ($categoryStats as $categoryStat): ?><div class="flex items-center justify-between border-b border-slate-100 py-2 text-xs"><span class="font-medium text-slate-700"><?= e($categoryStat->name) ?></span><strong class="text-blue-600"><?= e($categoryStat->total) ?> tin</strong></div><?php endforeach; ?>
        </div>
      </section>

    </main>
  </div>
  <?php
    $analyticsRows = [
        ['Chỉ số', 'Giá trị'],
        ['Ứng viên', (int) $stats['candidates']],
        ['Tin tuyển dụng', (int) $stats['jobs']],
        ['Tin đã xuất bản', (int) $stats['approved_jobs']],
        ['Doanh nghiệp', (int) $stats['companies']],
        ['Doanh nghiệp đã xác minh', (int) $stats['verified_companies']],
        ['Hồ sơ ứng tuyển', (int) $stats['applications']],
    ];
    foreach ($monthlyJobs as $month) {
        $analyticsRows[] = ['Tin đăng tháng '.sprintf('%02d/%d', $month->month, $month->year), (int) $month->total];
    }
    foreach ($categoryStats as $categoryStat) {
        $analyticsRows[] = ['Danh mục '.$categoryStat->name, (int) $categoryStat->total];
    }
  ?>
  <script>
    const analyticsRows = <?= json_encode($analyticsRows, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    function exportAnalyticsCsv() {
      const csv = analyticsRows.map(row => row.map(value => `"${String(value).replaceAll('"', '""')}"`).join(',')).join('\r\n');
      const downloadUrl = URL.createObjectURL(new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8' }));
      const link = document.createElement('a');
      link.href = downloadUrl;
      link.download = 'archhire-analytics.csv';
      link.click();
      URL.revokeObjectURL(downloadUrl);
    }
  </script>
</body>
</html>