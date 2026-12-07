<?php
$companyStatus = match ($company->verification_status) {
    'verified' => ['Đã xác minh', 'bg-emerald-50 text-emerald-800'],
    'needs_revision' => ['Cần bổ sung', 'bg-amber-50 text-amber-800'],
    'rejected' => ['Từ chối', 'bg-rose-50 text-rose-800'],
    'reviewing' => ['Đang xem xét', 'bg-blue-50 text-blue-800'],
    default => ['Chờ xác minh', 'bg-slate-100 text-slate-700'],
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chi tiết doanh nghiệp - ArchHire</title>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex">
  <?php include __DIR__.'/menu.php'; ?>
  <div class="pl-64 flex min-h-screen min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-8">
      <div class="flex items-center gap-2 text-sm text-slate-500"><a href="/views/admin/manage-companies.php" class="hover:text-blue-600">Doanh nghiệp</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="font-semibold text-slate-900">Chi tiết hồ sơ</span></div>
      <?php include __DIR__ . '/header-user.php'; ?>
    </header>
    <main class="space-y-5">
      <a href="/views/admin/manage-companies.php" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900"><span class="material-symbols-outlined">arrow_back</span>Quay lại doanh nghiệp</a>
      <?php if (session('success')): ?><p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e(session('success')) ?></p><?php endif; ?>
      <?php if ($errors->any()): ?><p role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($errors->first()) ?></p><?php endif; ?>
      <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
        <div class="space-y-5">
          <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-4">
              <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hồ sơ doanh nghiệp #<?= e($company->id) ?></p><h1 class="mt-1 text-2xl font-bold text-slate-900"><?= e($company->name) ?></h1><p class="mt-2 text-sm text-slate-600"><?= e($company->address ?: 'Chưa cập nhật địa chỉ') ?></p></div>
              <span class="rounded-full px-3 py-1.5 text-sm font-semibold <?= e($companyStatus[1]) ?>"><?= e($companyStatus[0]) ?></span>
            </div>
            <dl class="mt-6 grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Chủ tài khoản</dt><dd class="mt-1 font-semibold"><?= e($company->owner_name ?: 'Chưa liên kết tài khoản') ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</dt><dd class="mt-1 font-semibold"><?= e($company->owner_email ?: $company->email ?: 'Chưa cập nhật') ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Mã số thuế</dt><dd class="mt-1 font-semibold"><?= e($company->tax_id ?: 'Chưa khai báo') ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Quy mô</dt><dd class="mt-1 font-semibold"><?= e($company->company_size ?: 'Chưa cập nhật') ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ngày tạo</dt><dd class="mt-1 font-semibold"><?= e(\Illuminate\Support\Carbon::parse($company->created_at)->format('d/m/Y')) ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Trạng thái hoạt động</dt><dd class="mt-1 font-semibold"><?= e($company->status ?: 'active') ?></dd></div>
            </dl>
            <div class="mt-5 border-t border-slate-100 pt-5"><h2 class="font-bold text-slate-900">Giới thiệu</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($company->description ?: 'Chưa có nội dung giới thiệu.') ?></p></div>
            <?php if ($company->verification_feedback): ?><div class="mt-5 rounded-xl bg-amber-50 p-4 text-sm text-amber-900"><h2 class="font-semibold">Phản hồi xác minh gần nhất</h2><p class="mt-1 whitespace-pre-line"><?= e($company->verification_feedback) ?></p></div><?php endif; ?>
          </section>
          <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold text-slate-900">Tin tuyển dụng</h2><p class="mt-1 text-xs text-slate-500">Tối đa 10 tin gần đây thuộc doanh nghiệp này.</p></div>
            <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Vị trí</th><th class="px-5 py-3">Danh mục</th><th class="px-5 py-3">Trạng thái</th><th class="px-5 py-3">Ngày đăng</th></tr></thead><tbody class="divide-y divide-slate-100">
              <?php foreach ($companyJobs as $companyJob): ?><tr><td class="px-5 py-3 font-semibold text-slate-900"><a class="hover:text-blue-700" href="<?= e(route('admin.page', ['page' => 'job-detail', 'id' => $companyJob->id])) ?>"><?= e($companyJob->title) ?></a></td><td class="px-5 py-3"><?= e($companyJob->category_name ?: 'Chưa phân loại') ?></td><td class="px-5 py-3"><?= e($companyJob->status) ?></td><td class="px-5 py-3"><?= e(\Illuminate\Support\Carbon::parse($companyJob->created_at)->format('d/m/Y')) ?></td></tr><?php endforeach; ?>
              <?php if ($companyJobs->isEmpty()): ?><tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Doanh nghiệp chưa đăng tin tuyển dụng.</td></tr><?php endif; ?>
            </tbody></table></div>
          </section>
        </div>
        <aside class="space-y-4">
          <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Tài liệu xác minh</h2>
            <?php if ($company->business_license_path): ?><a href="<?= e(\Illuminate\Support\Facades\Storage::disk('public')->url($company->business_license_path)) ?>" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:underline"><span class="material-symbols-outlined">description</span><?= e(basename($company->business_license_path)) ?></a><?php else: ?><p class="mt-3 text-sm text-slate-500">Chưa tải giấy phép kinh doanh.</p><?php endif; ?>
          </section>
          <form action="<?= e(route('admin.companies.verify', $company->id)) ?>" method="POST" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <?= csrf_field() ?><?= method_field('PATCH') ?><h2 class="font-bold text-slate-900">Cập nhật xác minh</h2>
            <select name="verification_status" required class="admin-action-select w-full"><option value="verified">Xác minh doanh nghiệp</option><option value="needs_revision">Yêu cầu bổ sung</option><option value="rejected">Từ chối</option></select>
            <textarea name="feedback" rows="3" maxlength="2000" class="admin-action-input w-full rounded-xl" placeholder="Phản hồi gửi doanh nghiệp"><?= e(old('feedback', $company->verification_feedback)) ?></textarea>
            <button class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Lưu quyết định xác minh</button>
          </form>
          <form action="<?= e(route('admin.companies.status', $company->id)) ?>" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="<?= $company->status === 'blocked' ? 'approved' : 'blocked' ?>">
            <button type="submit" class="w-full rounded-lg px-4 py-2.5 text-sm font-semibold <?= $company->status === 'blocked' ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' ?>"><?= $company->status === 'blocked' ? 'Mở khóa doanh nghiệp' : 'Tạm khóa doanh nghiệp' ?></button>
          </form>
        </aside>
      </div>
    </main>
  </div>
</body>
</html>
