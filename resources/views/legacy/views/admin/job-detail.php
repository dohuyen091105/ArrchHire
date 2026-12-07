<?php
$jobStatus = match ($job->status) {
    'pending' => ['Chờ duyệt', 'bg-amber-50 text-amber-800'],
    'reviewing' => ['Đang xem xét', 'bg-blue-50 text-blue-800'],
    'approved' => ['Đã duyệt', 'bg-emerald-50 text-emerald-800'],
    'needs_revision' => ['Cần chỉnh sửa', 'bg-orange-50 text-orange-800'],
    'rejected' => ['Từ chối', 'bg-rose-50 text-rose-800'],
    default => [$job->status, 'bg-slate-100 text-slate-700'],
};
$salaryMin = $job->salary_min !== null ? number_format((float) $job->salary_min, 0, ',', '.') : null;
$salaryMax = $job->salary_max !== null ? number_format((float) $job->salary_max, 0, ',', '.') : null;
$salaryText = $salaryMin !== null && $salaryMax !== null
    ? $salaryMin.' - '.$salaryMax.' VNĐ'
    : ($salaryMin !== null ? 'Từ '.$salaryMin.' VNĐ' : ($salaryMax !== null ? 'Tối đa '.$salaryMax.' VNĐ' : 'Thỏa thuận'));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chi tiết tin tuyển dụng - ArchHire</title>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex">
  <?php include __DIR__.'/menu.php'; ?>
  <div class="pl-64 flex min-h-screen min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-8">
      <div class="flex items-center gap-2 text-sm text-slate-500"><a href="/views/admin/moderation.php" class="hover:text-blue-600">Kiểm duyệt tin</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="font-semibold text-slate-900">Chi tiết tin</span></div>
      <?php include __DIR__ . '/header-user.php'; ?>
    </header>
    <main class="space-y-5">
      <a href="/views/admin/moderation.php" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900"><span class="material-symbols-outlined">arrow_back</span>Quay lại kiểm duyệt</a>
      <?php if (session('success')): ?><p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e(session('success')) ?></p><?php endif; ?>
      <?php if ($errors->any()): ?><p role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($errors->first()) ?></p><?php endif; ?>
      <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div><p class="text-sm text-slate-500"><?= e($job->company_name ?: 'Doanh nghiệp') ?></p><h1 class="mt-1 text-2xl font-bold text-slate-900"><?= e($job->title) ?></h1></div>
            <span class="rounded-full px-3 py-1.5 text-sm font-semibold <?= e($jobStatus[1]) ?>"><?= e($jobStatus[0]) ?></span>
          </div>
          <dl class="grid gap-4 border-y border-slate-100 py-5 sm:grid-cols-2 lg:grid-cols-3">
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Mức lương</dt><dd class="mt-1 font-semibold"><?= e($salaryText) ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Địa điểm</dt><dd class="mt-1 font-semibold"><?= e($job->location ?: 'Chưa cập nhật') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Danh mục</dt><dd class="mt-1 font-semibold"><?= e($job->category_name ?: 'Chưa phân loại') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hình thức</dt><dd class="mt-1 font-semibold"><?= e($job->employment_type ?: 'Chưa cập nhật') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kinh nghiệm</dt><dd class="mt-1 font-semibold"><?= e($job->experience ?: 'Không yêu cầu') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hạn ứng tuyển</dt><dd class="mt-1 font-semibold"><?= $job->deadline ? e(\Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y')) : 'Không giới hạn' ?></dd></div>
          </dl>
          <div><h2 class="font-bold text-slate-900">Mô tả công việc</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($job->description ?: 'Chưa có mô tả.') ?></p></div>
          <div><h2 class="font-bold text-slate-900">Yêu cầu</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($job->requirements ?: 'Chưa có thông tin yêu cầu.') ?></p></div>
          <div><h2 class="font-bold text-slate-900">Quyền lợi</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($job->benefits ?: 'Chưa có thông tin quyền lợi.') ?></p></div>
        </section>
        <aside class="space-y-4">
          <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Thông tin kiểm duyệt</h2>
            <dl class="mt-4 space-y-3 text-sm">
              <div class="flex justify-between gap-3"><dt class="text-slate-500">Mã tin</dt><dd class="font-semibold">#<?= e($job->id) ?></dd></div>
              <div class="flex justify-between gap-3"><dt class="text-slate-500">Ngày đăng</dt><dd class="font-semibold"><?= e(\Illuminate\Support\Carbon::parse($job->created_at)->format('d/m/Y H:i')) ?></dd></div>
              <div class="flex justify-between gap-3"><dt class="text-slate-500">Đơn ứng tuyển</dt><dd class="font-semibold"><?= e($job->applications_count) ?></dd></div>
              <div class="flex justify-between gap-3"><dt class="text-slate-500">Doanh nghiệp</dt><dd class="font-semibold"><?= e($job->company_verification_status ?: 'Chưa xác minh') ?></dd></div>
            </dl>
          </section>
          <form action="<?= e(route('admin.jobs.moderate', $job->id)) ?>" method="POST" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <?= csrf_field() ?><?= method_field('PATCH') ?>
            <h2 class="font-bold text-slate-900">Cập nhật quyết định</h2>
            <label class="block text-sm font-medium text-slate-700">Trạng thái
              <select name="status" required class="admin-action-select mt-1.5 w-full">
                <option value="approved" <?= $job->status === 'approved' ? 'selected' : '' ?>>Duyệt tin</option>
                <option value="needs_revision" <?= $job->status === 'needs_revision' ? 'selected' : '' ?>>Yêu cầu chỉnh sửa</option>
                <option value="rejected" <?= $job->status === 'rejected' ? 'selected' : '' ?>>Từ chối tin</option>
              </select>
            </label>
            <label class="block text-sm font-medium text-slate-700">Phản hồi
              <textarea name="feedback" rows="4" maxlength="2000" class="admin-action-input mt-1.5 w-full rounded-xl" placeholder="Ghi chú gửi nhà tuyển dụng"><?= e(old('feedback')) ?></textarea>
            </label>
            <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Lưu quyết định</button>
          </form>
        </aside>
      </div>
    </main>
  </div>
</body>
</html>
