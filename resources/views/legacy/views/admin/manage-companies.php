<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ArchHire - Quản lý nhà tuyển dụng</title>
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
      <div class="flex items-center gap-2 text-sm text-slate-500"><a href="dashboard.php" class="hover:text-blue-600">Quản trị</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="font-semibold text-slate-900">Nhà tuyển dụng</span></div>
      <div class="flex items-center gap-4">
        <a href="notifications.php" aria-label="Mở thông báo" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <?php if ($unreadNotifications > 0): ?><span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white"><?= e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?></span><?php endif; ?>
        </a>
        <div class="h-6 w-px bg-slate-200"></div>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>
    <main class="max-w-7xl mx-auto p-8 space-y-6">
      <div><h1 class="text-2xl font-bold tracking-tight text-slate-900">Quản lý nhà tuyển dụng</h1><p class="mt-1 text-sm text-slate-500">Theo dõi hồ sơ doanh nghiệp, trạng thái hoạt động và tiến độ xác minh trên ArchHire.</p></div>
      <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tổng doanh nghiệp</p><p class="mt-2 text-2xl font-bold text-slate-900"><?= e($companies->count()) ?></p><p class="mt-1 text-xs text-slate-500">Nhà tuyển dụng trên sàn</p></div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Đã xác minh</p><p class="mt-2 text-2xl font-bold text-emerald-600"><?= e($companies->where('verification_status', 'verified')->count()) ?></p><p class="mt-1 text-xs text-emerald-600">Đủ hồ sơ pháp lý</p></div>
        <a href="verify-companies.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:border-blue-300"><p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Chờ xác minh</p><p class="mt-2 text-2xl font-bold text-amber-600"><?= e($companies->whereIn('verification_status', ['pending', 'reviewing'])->count()) ?></p><p class="mt-1 text-xs text-blue-600">Mở danh sách xác minh →</p></a>
      </section>
      <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
          <div class="relative w-full sm:max-w-md"><span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400">search</span><input id="company-search" oninput="filterCompanies()" class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-10 pr-3 text-sm outline-none focus:border-blue-500" placeholder="Tìm tên công ty, email, mã số thuế"></div>
          <select id="company-status" onchange="filterCompanies()" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm"><option value="all">Tất cả trạng thái</option><option value="verified">Đã xác minh</option><option value="pending">Chờ xác minh</option><option value="revision">Cần bổ sung</option><option value="paused">Tạm khóa</option></select>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Doanh nghiệp</th><th class="px-5 py-3">Mã số thuế</th><th class="px-5 py-3">Tin tuyển dụng</th><th class="px-5 py-3">Trạng thái</th><th class="px-5 py-3 text-right">Thao tác</th></tr></thead>
            <tbody id="company-rows" class="divide-y divide-slate-100">
              <?php foreach ($companies as $company): ?>
                <?php $companyFilterStatus = $company->status === 'blocked' ? 'paused' : (match ($company->verification_status) { 'verified' => 'verified', 'needs_revision' => 'revision', default => 'pending' }); ?>
                <?php $companyStatusLabel = $company->status === 'blocked' ? 'Tạm khóa' : (match ($company->verification_status) { 'verified' => 'Đã xác minh', 'needs_revision' => 'Cần bổ sung', 'reviewing' => 'Đang xem xét', default => 'Chờ xác minh' }); ?>
                <tr class="company-row" data-status="<?= e($companyFilterStatus) ?>"><td class="px-5 py-4"><a href="<?= e(route('admin.page', ['page' => 'company-detail', 'id' => $company->id])) ?>" class="font-semibold text-slate-900 hover:text-blue-700"><?= e($company->name) ?></a><p class="text-xs text-slate-500"><?= e($company->owner_email ?: $company->email) ?></p></td><td class="px-5 py-4 text-slate-600"><?= e($company->tax_id ?: '—') ?></td><td class="px-5 py-4"><?= e($company->jobs_count) ?> tin</td><td class="px-5 py-4"><span class="status-label inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?= $company->status === 'blocked' ? 'bg-rose-50 text-rose-700' : ($company->verification_status === 'verified' ? 'bg-emerald-50 text-emerald-700' : ($company->verification_status === 'needs_revision' ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-700')) ?>"><?= e($companyStatusLabel) ?></span></td><td class="px-5 py-4"><div class="flex items-center justify-end gap-2"><?php if ($company->status !== 'blocked'): ?><form action="<?= e(route('admin.companies.status', $company->id)) ?>" method="POST"><?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="blocked"><button type="submit" class="admin-action-icon admin-action-icon--danger" title="Tạm khóa doanh nghiệp" aria-label="Tạm khóa doanh nghiệp"><span class="material-symbols-outlined text-base">block</span></button></form><?php else: ?><form action="<?= e(route('admin.companies.status', $company->id)) ?>" method="POST"><?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="approved"><button type="submit" class="admin-action-icon admin-action-icon--success" title="Mở khóa doanh nghiệp" aria-label="Mở khóa doanh nghiệp"><span class="material-symbols-outlined text-base">lock_open</span></button></form><?php endif; ?><a href="<?= e(route('admin.page', ['page' => 'company-detail', 'id' => $company->id])) ?>" class="admin-action-link" title="Mở chi tiết doanh nghiệp" aria-label="Mở chi tiết doanh nghiệp"><span class="material-symbols-outlined text-base">open_in_new</span><span>Chi tiết</span></a></div></td></tr>
              <?php endforeach; ?>
              <?php if (false): ?>
              <tr class="company-row" data-status="verified"><td class="px-5 py-4"><p class="font-semibold text-slate-900">VinaFintech Solution JSC</p><p class="text-xs text-slate-500">hr@vinafintech.vn</p></td><td class="px-5 py-4 text-slate-600">0109823412</td><td class="px-5 py-4">18 tin</td><td class="px-5 py-4"><span class="status-label inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Đã xác minh</span></td><td class="px-5 py-4 text-right"><button onclick="toggleCompany(this)" class="company-action text-xs font-semibold text-rose-600 hover:underline">Tạm khóa</button></td></tr>
              <tr class="company-row" data-status="pending"><td class="px-5 py-4"><p class="font-semibold text-slate-900">Nexus AI Global Lab</p><p class="text-xs text-slate-500">talent@nexusai.vn</p></td><td class="px-5 py-4 text-slate-600">0317742058</td><td class="px-5 py-4">7 tin</td><td class="px-5 py-4"><span class="status-label inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Chờ xác minh</span></td><td class="px-5 py-4 text-right"><a href="verify-companies.php" class="text-xs font-semibold text-blue-600 hover:underline">Xem hồ sơ</a></td></tr>
              <tr class="company-row" data-status="verified"><td class="px-5 py-4"><p class="font-semibold text-slate-900">TechViet Solutions</p><p class="text-xs text-slate-500">careers@techviet.vn</p></td><td class="px-5 py-4 text-slate-600">0105519204</td><td class="px-5 py-4">12 tin</td><td class="px-5 py-4"><span class="status-label inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Đã xác minh</span></td><td class="px-5 py-4 text-right"><button onclick="toggleCompany(this)" class="company-action text-xs font-semibold text-rose-600 hover:underline">Tạm khóa</button></td></tr>
              <tr class="company-row" data-status="paused"><td class="px-5 py-4"><p class="font-semibold text-slate-900">FinInvest Tech</p><p class="text-xs text-slate-500">admin@fininvest.vn</p></td><td class="px-5 py-4 text-slate-600">0201986631</td><td class="px-5 py-4">3 tin</td><td class="px-5 py-4"><span class="status-label inline-flex rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700">Tạm khóa</span></td><td class="px-5 py-4 text-right"><button onclick="toggleCompany(this)" class="company-action text-xs font-semibold text-blue-600 hover:underline">Mở khóa</button></td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <p id="company-empty" class="<?= $companies->isEmpty() ? '' : 'hidden' ?> p-8 text-center text-sm text-slate-500"><?= $companies->isEmpty() ? 'Chưa có doanh nghiệp nào.' : 'Không tìm thấy doanh nghiệp phù hợp.' ?></p>
        <div class="border-t border-slate-100 px-5 py-3 text-xs text-slate-500">Danh sách và trạng thái lấy từ cơ sở dữ liệu.</div>
      </section>
    </main>
  </div>
  <script>
    function filterCompanies() {
      const query = document.getElementById('company-search').value.toLowerCase();
      const status = document.getElementById('company-status').value;
      let visible = 0;
      document.querySelectorAll('.company-row').forEach(row => {
        const show = row.innerText.toLowerCase().includes(query) && (status === 'all' || row.dataset.status === status);
        row.hidden = !show;
        if (show) visible++;
      });
      document.getElementById('company-empty').classList.toggle('hidden', visible > 0);
    }
  </script>
</body>
</html>
