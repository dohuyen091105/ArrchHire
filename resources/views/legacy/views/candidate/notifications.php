<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Thông báo ứng viên</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>

  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] }, colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#2563eb', 600: '#1d4ed8', 700: '#1e40af', 900: '#0f172a' } } } } };
  </script>
  <style>body { font-family: 'Be Vietnam Pro', sans-serif; } ::-webkit-scrollbar { width: 6px; } ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }</style>
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page bg-slate-50 text-slate-800 antialiased min-h-screen flex">
  <?php include __DIR__ . '/menu.php'; ?>
  <div class="pl-0 md:pl-64 flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm"><a href="dashboard.php" class="hover:text-blue-600">Ứng viên</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="text-slate-900 font-semibold">Thông báo</span></div>
      <div class="flex items-center gap-3">
        <a href="/views/candidate/profile.php#tab-settings" class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50"><span class="material-symbols-outlined text-[18px]">settings</span>Cài đặt thông báo</a>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>
    <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-6 p-4 sm:p-6 lg:p-8">
      <section class="rounded-xl bg-gradient-to-r from-slate-900 to-blue-900 p-6 text-white shadow-sm flex items-center justify-between gap-4">
        <div><p class="text-blue-200 text-xs font-semibold uppercase tracking-wider">Không gian ứng viên ArchHire</p><h1 class="text-2xl font-bold mt-1">Thông báo của bạn</h1><p class="text-sm text-slate-300 mt-2">Cập nhật mới về hồ sơ ứng tuyển và cơ hội việc làm phù hợp.</p></div>
        <span class="hidden sm:flex w-14 h-14 rounded-2xl bg-white/10 items-center justify-center"><span class="material-symbols-outlined text-3xl text-blue-200">notifications_active</span></span>
      </section>
      <div id="notification-feedback" class="hidden rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status" aria-live="polite"></div>
      <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2"><h2 class="font-bold text-slate-900">Hộp thư thông báo</h2><span id="unread-count" class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">0 mới</span></div>
          <form action="<?= e(route('candidate.notifications.read-all')) ?>" method="POST">
            <?= csrf_field() ?>
            <?= method_field('PUT') ?>
            <button id="mark-all-read" type="submit" class="text-xs font-semibold text-blue-600 hover:text-blue-800">Đánh dấu tất cả đã đọc</button>
          </form>
        </div>
        <div id="notifications-list" class="divide-y divide-slate-100">
          <?php foreach ($notifications as $notification): ?>
            <article class="notification-item flex gap-4 p-5 hover:bg-slate-50/70 <?= ! $notification->is_read ? 'bg-blue-50/40' : '' ?>">
              <span class="w-10 h-10 shrink-0 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center"><span class="material-symbols-outlined"><?= $notification->type === 'interview' ? 'event_available' : 'notifications' ?></span></span>
              <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2"><h3 class="text-sm font-bold text-slate-900"><?= e($notification->title) ?></h3>
                  <?php if (! $notification->is_read): ?><span class="h-2 w-2 rounded-full bg-blue-600" aria-label="Chưa đọc"></span><?php endif; ?>
                </div>
                <p class="mt-1 text-xs text-slate-600"><?= e($notification->message) ?></p>
                <p class="mt-2 text-[10px] text-slate-400"><?= e(\Illuminate\Support\Carbon::parse($notification->created_at)->format('d/m/Y H:i')) ?></p>
                <a href="<?= $notification->type === 'job' ? '/views/candidate/jobs.php' : '/views/candidate/applications.php' ?>" class="mt-3 inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600 hover:text-blue-800">Xem chi tiết <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
              </div>
              <?php if (! $notification->is_read): ?>
                <form action="<?= e(route('candidate.notifications.read', $notification->id)) ?>" method="POST">
                  <?= csrf_field() ?>
                  <?= method_field('PUT') ?>
                  <button type="submit" class="self-start rounded-lg p-2 text-slate-400 hover:bg-blue-50 hover:text-blue-600" aria-label="Đánh dấu đã đọc"><span class="material-symbols-outlined text-[18px]">mark_email_read</span></button>
                </form>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
        <?php if ($notifications->isEmpty()): ?>
          <div class="p-10 text-center"><span class="material-symbols-outlined text-4xl text-slate-300">notifications_off</span><p class="mt-2 text-sm font-semibold text-slate-600">Chưa có thông báo</p><p class="mt-1 text-xs text-slate-400">Thông báo mới sẽ xuất hiện tại đây.</p></div>
        <?php endif; ?>
        <p class="border-t border-slate-100 px-5 py-3 text-[10px] text-slate-400">Thông báo được lưu theo tài khoản ứng viên.</p>
      </section>
    </main>
  </div>
  <script>
    const unreadCount = <?= (int) $notifications->where('is_read', false)->count() ?>;
    document.getElementById('unread-count').textContent = `${unreadCount} mới`;
  </script>
</body>
</html>
