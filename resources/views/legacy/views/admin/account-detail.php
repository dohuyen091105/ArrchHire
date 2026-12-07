<?php
$accountRoleLabel = match ($account->role) {
    'candidate' => 'Ứng viên',
    'employer' => 'Nhà tuyển dụng',
    'admin' => 'Quản trị viên',
    default => $account->role,
};
$accountStatus = strtolower($account->status ?: 'active');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chi tiết tài khoản - ArchHire</title>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex">
  <?php include __DIR__.'/menu.php'; ?>
  <div class="pl-64 flex min-h-screen min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-8">
      <div class="flex items-center gap-2 text-sm text-slate-500"><a href="/views/admin/accounts.php" class="hover:text-blue-600">Tài khoản</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="font-semibold text-slate-900">Chi tiết tài khoản</span></div>
      <?php include __DIR__ . '/header-user.php'; ?>
    </header>
    <main class="space-y-5">
      <a href="/views/admin/accounts.php" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900"><span class="material-symbols-outlined">arrow_back</span>Quay lại danh sách tài khoản</a>
      <?php if (session('success')): ?><p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e(session('success')) ?></p><?php endif; ?>
      <?php if ($errors->any()): ?><p role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($errors->first()) ?></p><?php endif; ?>
      <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
          <div class="flex items-center gap-4"><div class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-100 text-lg font-bold text-blue-800"><?= e(mb_strtoupper(mb_substr($account->name ?: $account->email, 0, 2))) ?></div><div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tài khoản #<?= e($account->id) ?></p><h1 class="text-2xl font-bold text-slate-900"><?= e($account->name) ?></h1><p class="text-sm text-slate-500"><?= e($account->email) ?></p></div></div>
          <dl class="grid gap-4 border-y border-slate-100 py-5 sm:grid-cols-2">
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Vai trò</dt><dd class="mt-1 font-semibold"><?= e($accountRoleLabel) ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Trạng thái</dt><dd class="mt-1 font-semibold <?= $accountStatus === 'blocked' ? 'text-rose-700' : 'text-emerald-700' ?>"><?= $accountStatus === 'blocked' ? 'Đã khóa' : 'Đang hoạt động' ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ngày tạo</dt><dd class="mt-1 font-semibold"><?= e(\Illuminate\Support\Carbon::parse($account->created_at)->format('d/m/Y H:i')) ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cập nhật lần cuối</dt><dd class="mt-1 font-semibold"><?= e(\Illuminate\Support\Carbon::parse($account->updated_at ?: $account->created_at)->format('d/m/Y H:i')) ?></dd></div>
          </dl>
          <div>
            <h2 class="font-bold text-slate-900">Hoạt động trên hệ thống</h2>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
              <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Doanh nghiệp</p><p class="mt-1 text-xl font-bold"><?= e($accountStats['companies']) ?></p></div>
              <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Tin tuyển dụng</p><p class="mt-1 text-xl font-bold"><?= e($accountStats['jobs']) ?></p></div>
              <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Đơn ứng tuyển</p><p class="mt-1 text-xl font-bold"><?= e($accountStats['applications']) ?></p></div>
            </div>
          </div>
          <?php if ($accountCompany): ?><a href="<?= e(route('admin.page', ['page' => 'company-detail', 'id' => $accountCompany->id])) ?>" class="inline-flex items-center gap-2 font-semibold text-blue-700 hover:underline">Mở hồ sơ doanh nghiệp: <?= e($accountCompany->name) ?><span class="material-symbols-outlined text-base">arrow_forward</span></a><?php endif; ?>
          <?php if ($accountCandidate): ?><p class="text-sm text-slate-600">Hồ sơ ứng viên: <?= e($accountCandidate->full_name) ?><?= $accountCandidate->job_title ? ' · '.e($accountCandidate->job_title) : '' ?></p><?php endif; ?>
        </section>
        <aside class="space-y-4">
          <?php if ((int) $account->id !== (int) $user->id): ?>
            <form action="<?= e(route('admin.users.role', $account->id)) ?>" method="POST" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <?= csrf_field() ?><?= method_field('PATCH') ?><h2 class="font-bold text-slate-900">Cập nhật vai trò</h2>
              <select name="role" required class="admin-action-select w-full"><?php foreach (['candidate' => 'Ứng viên', 'employer' => 'Nhà tuyển dụng', 'admin' => 'Quản trị viên'] as $role => $label): ?><option value="<?= e($role) ?>" <?= $account->role === $role ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select>
              <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Lưu vai trò</button>
            </form>
            <form action="<?= e(route('admin.users.status', $account->id)) ?>" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="<?= $accountStatus === 'blocked' ? 'active' : 'blocked' ?>">
              <button type="submit" class="w-full rounded-lg px-4 py-2.5 text-sm font-semibold <?= $accountStatus === 'blocked' ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' ?>"><?= $accountStatus === 'blocked' ? 'Mở khóa tài khoản' : 'Khóa tài khoản' ?></button>
            </form>
          <?php else: ?>
            <p class="rounded-2xl border border-blue-100 bg-blue-50 p-5 text-sm text-blue-900">Bạn đang xem tài khoản hiện tại. Hệ thống không cho phép tự thay đổi vai trò hoặc trạng thái tài khoản.</p>
          <?php endif; ?>
        </aside>
      </div>
    </main>
  </div>
</body>
</html>
