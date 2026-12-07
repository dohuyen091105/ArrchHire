<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ArchHire - Thông báo quản trị</title>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
  <style>body{font-family:'Be Vietnam Pro',sans-serif}::-webkit-scrollbar{width:6px;height:6px}::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px}</style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex">
  <?php include __DIR__ . '/menu.php'; ?>
  <div class="pl-64 flex-1 min-w-0">
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-sm text-slate-500"><a href="dashboard.php" class="hover:text-blue-600">Quản trị</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="font-semibold text-slate-900">Thông báo</span></div>
      <div class="flex items-center gap-4">
        <a href="notifications.php" aria-label="Mở thông báo" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <?php if ($unreadNotifications > 0): ?><span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white"><?= e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?></span><?php endif; ?>
        </a>
        <div class="h-6 w-px bg-slate-200"></div>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>
    <main class="max-w-5xl mx-auto p-8 space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div><h1 class="text-2xl font-bold tracking-tight text-slate-900">Thông báo</h1><p class="mt-1 text-sm text-slate-500">Cập nhật về kiểm duyệt tin, xác minh doanh nghiệp và hoạt động hệ thống.</p></div>
        <?php if ($unreadCount > 0): ?><form action="<?= e(route('admin.notifications.read-all')) ?>" method="POST"><?= csrf_field() ?><?= method_field('PUT') ?><button class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Đánh dấu tất cả đã đọc</button></form><?php endif; ?>
      </div>
      <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Chưa đọc</p><p id="unread-count" class="mt-2 text-2xl font-bold text-blue-600"><?= e($unreadCount) ?></p></div>
        <a href="moderation.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-blue-300"><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tin chờ kiểm duyệt</p><p class="mt-2 text-2xl font-bold text-rose-600"><?= e($pendingJobsCount) ?></p><p class="mt-1 text-xs text-blue-600">Mở trang kiểm duyệt →</p></a>
        <a href="verify-companies.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-blue-300"><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Hồ sơ chờ xác minh</p><p class="mt-2 text-2xl font-bold text-amber-600"><?= e($pendingCompaniesCount) ?></p><p class="mt-1 text-xs text-blue-600">Mở trang xác minh →</p></a>
      </section>
      <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between"><div><h2 class="font-bold text-slate-900">Gần đây</h2><p class="text-xs text-slate-500 mt-1">Chọn thông báo để đánh dấu đã đọc.</p></div><select id="notification-filter" onchange="filterNotifications()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs"><option value="all">Tất cả</option><option value="unread">Chưa đọc</option><option value="read">Đã đọc</option></select></div>
        <div id="notification-list" class="divide-y divide-slate-100">
          <?php foreach ($notifications as $notification): ?>
            <?php $notificationUrl = match ($notification->reference_type) { 'job' => route('admin.page', ['page' => 'job-detail', 'id' => $notification->reference_id]), 'company' => route('admin.page', ['page' => 'company-detail', 'id' => $notification->reference_id]), default => route('admin.page', ['page' => 'dashboard']) }; ?>
            <div class="notification-row flex gap-4 p-5 hover:bg-slate-50 <?= $notification->is_read ? '' : 'bg-blue-50/40' ?>" data-read="<?= $notification->is_read ? 'true' : 'false' ?>">
              <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><span class="material-symbols-outlined">notifications</span></span>
              <span class="min-w-0 flex-1"><span class="flex items-center gap-2 font-semibold text-slate-900"><?= e($notification->title) ?><?php if (! $notification->is_read): ?><span class="unread-dot h-2 w-2 rounded-full bg-blue-600"></span><?php endif; ?></span><span class="mt-1 block text-sm text-slate-500"><?= e($notification->message) ?></span><span class="mt-2 block text-xs text-slate-400"><?= e(\Illuminate\Support\Carbon::parse($notification->created_at)->format('d/m/Y H:i')) ?></span><a href="<?= e($notificationUrl) ?>" class="mt-2 inline-block text-xs text-blue-600 hover:underline">Mở nội dung</a></span>
              <?php if (! $notification->is_read): ?><form action="<?= e(route('admin.notifications.read', $notification->id)) ?>" method="POST"><?= csrf_field() ?><?= method_field('PUT') ?><button class="p-2 text-slate-400 hover:text-blue-600" aria-label="Đánh dấu đã đọc"><span class="material-symbols-outlined">mark_email_read</span></button></form><?php endif; ?>
            </div>
          <?php endforeach; ?>
          <?php if (false): ?>
          <a href="moderation.php" onclick="markRead(this,event)" data-read="false" class="notification-row flex gap-4 p-5 hover:bg-slate-50 bg-blue-50/40"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><span class="material-symbols-outlined">pending_actions</span></span><span class="min-w-0 flex-1"><span class="flex items-center gap-2 font-semibold text-slate-900">Có tin tuyển dụng mới cần kiểm duyệt<span class="unread-dot h-2 w-2 rounded-full bg-blue-600"></span></span><span class="mt-1 block text-sm text-slate-500">24 tin đang chờ quản trị viên xem xét nội dung và mức lương.</span><span class="mt-2 block text-xs text-slate-400">Vừa cập nhật · Kiểm duyệt tin</span></span><span class="material-symbols-outlined text-slate-400">chevron_right</span></a>
          <a href="verify-companies.php" onclick="markRead(this,event)" data-read="false" class="notification-row flex gap-4 p-5 hover:bg-slate-50 bg-blue-50/40"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><span class="material-symbols-outlined">domain_verification</span></span><span class="min-w-0 flex-1"><span class="flex items-center gap-2 font-semibold text-slate-900">Doanh nghiệp gửi hồ sơ xác minh<span class="unread-dot h-2 w-2 rounded-full bg-blue-600"></span></span><span class="mt-1 block text-sm text-slate-500">6 doanh nghiệp đang chờ đối soát thông tin pháp lý.</span><span class="mt-2 block text-xs text-slate-400">20 phút trước · Xác minh doanh nghiệp</span></span><span class="material-symbols-outlined text-slate-400">chevron_right</span></a>
          <a href="manage-companies.php" onclick="markRead(this,event)" data-read="false" class="notification-row flex gap-4 p-5 hover:bg-slate-50 bg-blue-50/40"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><span class="material-symbols-outlined">business</span></span><span class="min-w-0 flex-1"><span class="flex items-center gap-2 font-semibold text-slate-900">Nhà tuyển dụng mới tham gia<span class="unread-dot h-2 w-2 rounded-full bg-blue-600"></span></span><span class="mt-1 block text-sm text-slate-500">Nexus AI Global Lab vừa hoàn tất đăng ký tài khoản doanh nghiệp.</span><span class="mt-2 block text-xs text-slate-400">1 giờ trước · Nhà tuyển dụng</span></span><span class="material-symbols-outlined text-slate-400">chevron_right</span></a>
          <a href="dashboard.php" onclick="markRead(this,event)" data-read="true" class="notification-row flex gap-4 p-5 hover:bg-slate-50"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><span class="material-symbols-outlined">shield</span></span><span class="min-w-0 flex-1"><span class="flex items-center gap-2 font-semibold text-slate-900">Báo cáo an toàn hệ thống</span><span class="mt-1 block text-sm text-slate-500">AI Guard đã tự động xử lý 182 tin hợp lệ trong ngày.</span><span class="mt-2 block text-xs text-slate-400">Hôm nay · Hệ thống</span></span><span class="material-symbols-outlined text-slate-400">chevron_right</span></a>
          <?php endif; ?>
        </div>
        <p id="notification-empty" class="<?= $notifications->isEmpty() ? '' : 'hidden' ?> p-8 text-center text-sm text-slate-500"><?= $notifications->isEmpty() ? 'Chưa có thông báo nào.' : 'Không có thông báo phù hợp.' ?></p>
        <p class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500">Thông báo và trạng thái đọc được lưu trong cơ sở dữ liệu.</p>
      </section>
    </main>
  </div>
  <script>
    function filterNotifications() {
      const filter = document.getElementById('notification-filter').value;
      let visible = 0;
      document.querySelectorAll('.notification-row').forEach(row => {
        const show = filter === 'all' || row.dataset.read === (filter === 'read' ? 'true' : 'false');
        row.hidden = !show;
        if (show) visible++;
      });
      document.getElementById('notification-empty').classList.toggle('hidden', visible > 0);
    }
  </script>
</body>
</html>
