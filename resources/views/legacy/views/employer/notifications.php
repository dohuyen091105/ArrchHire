<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Thông báo nhà tuyển dụng</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
  <script>
    tailwind.config = { theme: { extend: { fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] }, colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#2563eb', 600: '#1d4ed8', 700: '#1e40af', 900: '#0f172a' } } } } };
  </script>
  <style>body { font-family: 'Be Vietnam Pro', sans-serif; } ::-webkit-scrollbar { width: 6px; } ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">
  <?php include __DIR__ . '/menu.php'; ?>
  <div class="pl-64 flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm"><a href="dashboard.php" class="hover:text-blue-600">Nhà tuyển dụng</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="text-slate-900 font-semibold">Thông báo</span></div>
      <div class="flex items-center gap-3">
        <span class="text-xs font-semibold text-slate-500"><?= e($unreadNotifications) ?> chưa đọc</span>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>
    <main class="p-8 space-y-6 max-w-5xl mx-auto w-full">
      <section class="rounded-xl bg-gradient-to-r from-slate-900 to-blue-900 p-6 text-white shadow-sm flex items-center justify-between gap-4">
        <div><p class="text-blue-200 text-xs font-semibold uppercase tracking-wider"><?= e($company->name) ?></p><h1 class="text-2xl font-bold mt-1">Thông báo nhà tuyển dụng</h1><p class="text-sm text-slate-300 mt-2">Theo dõi hồ sơ ứng tuyển, lịch phỏng vấn và trạng thái tin đăng.</p></div>
        <span class="hidden sm:flex w-14 h-14 rounded-2xl bg-white/10 items-center justify-center"><span class="material-symbols-outlined text-3xl text-blue-200">notifications_active</span></span>
      </section>
      <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2"><h2 class="font-bold text-slate-900">Hoạt động gần đây</h2><span id="unread-count" class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700"><?= e($unreadNotifications) ?> mới</span></div>
          <form action="<?= e(route('employer.notifications.read-all')) ?>" method="POST"><?= csrf_field() ?><?= method_field('PUT') ?><button class="text-xs font-semibold text-blue-600 hover:text-blue-800">Đánh dấu tất cả đã đọc</button></form>
        </div>
        <div id="notifications-list" class="divide-y divide-slate-100">
          <?php foreach ($notifications as $notification): ?>
            <?php $notificationUrl = match ($notification->reference_type) {
                'job' => $notification->reference_id ? route('employer.page', ['page' => 'job-detail', 'id' => $notification->reference_id]) : route('employer.page', ['page' => 'jobs']),
                'company' => route('employer.page', ['page' => 'company']),
                'application' => $notification->reference_id ? route('employer.page', ['page' => 'application-detail', 'id' => $notification->reference_id]) : route('employer.page', ['page' => 'review-applications']),
                default => route('employer.page', ['page' => 'notifications']),
            }; ?>
            <article class="notification-item flex gap-4 p-5 hover:bg-slate-50/70 <?= $notification->is_read ? '' : 'bg-blue-50/40' ?>">
              <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined">notifications</span></span>
              <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="text-sm font-bold text-slate-900"><?= e($notification->title) ?></h3><?php if (! $notification->is_read): ?><span class="h-2 w-2 rounded-full bg-blue-600"></span><?php endif; ?></div><p class="text-xs text-slate-600 mt-1"><?= e($notification->message) ?></p><p class="text-[10px] text-slate-400 mt-2"><?= e(\Illuminate\Support\Carbon::parse($notification->created_at)->format('d/m/Y H:i')) ?></p><a href="<?= e($notificationUrl) ?>" class="inline-flex items-center gap-1 mt-3 text-[11px] font-semibold text-blue-600 hover:text-blue-800">Mở nội dung <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a></div>
              <?php if (! $notification->is_read): ?><form action="<?= e(route('employer.notifications.read', $notification->id)) ?>" method="POST"><?= csrf_field() ?><?= method_field('PUT') ?><button class="self-start rounded-lg p-2 text-slate-400 hover:bg-blue-50 hover:text-blue-600" aria-label="Đánh dấu đã đọc"><span class="material-symbols-outlined text-[18px]">mark_email_read</span></button></form><?php endif; ?>
            </article>
          <?php endforeach; ?>
          <?php if ($notifications->isEmpty()): ?>
          <div class="p-10 text-center"><span class="material-symbols-outlined text-4xl text-slate-300">notifications_off</span><p class="text-sm font-semibold text-slate-600 mt-2">Chưa có thông báo</p></div>
          <?php endif; ?>
          <?php if (false): ?>
          <article data-notification-id="employer-app-1" class="notification-item flex gap-4 p-5 hover:bg-slate-50/70">
            <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined">group_add</span></span>
            <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="text-sm font-bold text-slate-900">Có hồ sơ ứng tuyển mới</h3><span class="unread-dot h-2 w-2 rounded-full bg-blue-600"></span></div><p class="text-xs text-slate-600 mt-1"><strong>Trần Đình Hoàng</strong> vừa ứng tuyển vị trí Senior Fullstack Developer.</p><p class="text-[10px] text-slate-400 mt-2">Hôm nay, 09:20</p><a href="review-applications.php" class="inline-flex items-center gap-1 mt-3 text-[11px] font-semibold text-blue-600 hover:text-blue-800">Xét hồ sơ ứng tuyển <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a></div>
            <button type="button" data-action="read" class="self-start rounded-lg p-2 text-slate-400 hover:bg-blue-50 hover:text-blue-600" aria-label="Đánh dấu đã đọc"><span class="material-symbols-outlined text-[18px]">mark_email_read</span></button>
          </article>
          <article data-notification-id="employer-interview-1" class="notification-item flex gap-4 p-5 hover:bg-slate-50/70">
            <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined">event</span></span>
            <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="text-sm font-bold text-slate-900">Sắp đến lịch phỏng vấn</h3><span class="unread-dot h-2 w-2 rounded-full bg-blue-600"></span></div><p class="text-xs text-slate-600 mt-1">Bạn có lịch trao đổi với <strong>Lê Thảo My</strong> hôm nay lúc 14:30.</p><p class="text-[10px] text-slate-400 mt-2">Hôm nay, 08:00</p><a href="interviews.php" class="inline-flex items-center gap-1 mt-3 text-[11px] font-semibold text-blue-600 hover:text-blue-800">Mở lịch phỏng vấn <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a></div>
            <button type="button" data-action="read" class="self-start rounded-lg p-2 text-slate-400 hover:bg-blue-50 hover:text-blue-600" aria-label="Đánh dấu đã đọc"><span class="material-symbols-outlined text-[18px]">mark_email_read</span></button>
          </article>
          <article data-notification-id="employer-job-1" class="notification-item flex gap-4 p-5 hover:bg-slate-50/70">
            <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined">pending_actions</span></span>
            <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="text-sm font-bold text-slate-900">Tin đăng đang chờ kiểm duyệt</h3><span class="unread-dot h-2 w-2 rounded-full bg-blue-600"></span></div><p class="text-xs text-slate-600 mt-1">Tin <strong>Python AI Agent Developer</strong> đã được gửi và đang chờ Admin duyệt.</p><p class="text-[10px] text-slate-400 mt-2">29/10/2026, 16:10</p><a href="jobs.php" class="inline-flex items-center gap-1 mt-3 text-[11px] font-semibold text-blue-600 hover:text-blue-800">Quản lý tin tuyển dụng <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a></div>
            <button type="button" data-action="read" class="self-start rounded-lg p-2 text-slate-400 hover:bg-blue-50 hover:text-blue-600" aria-label="Đánh dấu đã đọc"><span class="material-symbols-outlined text-[18px]">mark_email_read</span></button>
          </article>
          <?php endif; ?>
        </div>
        <div id="notifications-empty" class="hidden p-10 text-center"><span class="material-symbols-outlined text-4xl text-slate-300">notifications_off</span><p class="text-sm font-semibold text-slate-600 mt-2">Chưa có thông báo</p></div>
        <p class="border-t border-slate-100 px-5 py-3 text-[10px] text-slate-400">Thông báo và trạng thái đọc được lưu trên hệ thống.</p>
      </section>
    </main>
  </div>
</body>
</html>
