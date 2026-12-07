<?php
$jobStatus = match ($job->status) {
    'approved' => ['Đang mở', 'bg-emerald-50 text-emerald-800'],
    'pending', 'reviewing' => ['Chờ duyệt', 'bg-amber-50 text-amber-800'],
    'paused' => ['Đã tạm dừng', 'bg-slate-100 text-slate-700'],
    'closed' => ['Đã đóng', 'bg-slate-100 text-slate-700'],
    'rejected' => ['Bị từ chối', 'bg-rose-50 text-rose-800'],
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
      <div class="flex items-center gap-2 text-sm text-slate-500"><a href="/views/employer/jobs.php" class="hover:text-blue-600">Tin tuyển dụng</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="font-semibold text-slate-900">Chi tiết tin</span></div>
      <div class="flex items-center gap-3">
        <a href="/views/employer/notifications.php" aria-label="Thông báo" class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100"><span class="material-symbols-outlined">notifications</span><?php if ($unreadNotifications > 0): ?><span class="absolute right-0 top-0 h-2 w-2 rounded-full bg-rose-500"></span><?php endif; ?></a>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>
    <main class="space-y-5">
      <a href="/views/employer/jobs.php" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900"><span class="material-symbols-outlined">arrow_back</span>Quay lại tin tuyển dụng</a>
      <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
        <div class="space-y-5">
          <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex flex-wrap items-start justify-between gap-4"><div><p class="text-sm text-slate-500"><?= e($company->name) ?></p><h1 class="mt-1 text-2xl font-bold text-slate-900"><?= e($job->title) ?></h1></div><span class="rounded-full px-3 py-1.5 text-sm font-semibold <?= e($jobStatus[1]) ?>"><?= e($jobStatus[0]) ?></span></div>
            <dl class="grid gap-4 border-y border-slate-100 py-5 sm:grid-cols-2 lg:grid-cols-3">
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Mức lương</dt><dd class="mt-1 font-semibold"><?= e($salaryText) ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Địa điểm</dt><dd class="mt-1 font-semibold"><?= e($job->location ?: 'Chưa cập nhật') ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Danh mục</dt><dd class="mt-1 font-semibold"><?= e($job->category_name ?: 'Chưa phân loại') ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hình thức</dt><dd class="mt-1 font-semibold"><?= e($job->employment_type) ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cấp bậc</dt><dd class="mt-1 font-semibold"><?= e($job->experience ?: 'Không yêu cầu') ?></dd></div>
              <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hạn ứng tuyển</dt><dd class="mt-1 font-semibold"><?= $job->deadline ? e(\Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y')) : 'Không giới hạn' ?></dd></div>
            </dl>
            <div><h2 class="font-bold text-slate-900">Mô tả công việc</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($job->description ?: 'Chưa có mô tả.') ?></p></div>
            <div><h2 class="font-bold text-slate-900">Yêu cầu ứng viên</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($job->requirements ?: 'Chưa có yêu cầu.') ?></p></div>
            <div><h2 class="font-bold text-slate-900">Quyền lợi</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($job->benefits ?: 'Chưa có thông tin quyền lợi.') ?></p></div>
          </section>
          <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold text-slate-900">Ứng viên gần đây</h2><p class="mt-1 text-xs text-slate-500">Tối đa 10 hồ sơ ứng tuyển vào vị trí này.</p></div>
            <div class="divide-y divide-slate-100">
              <?php foreach ($recentApplications as $application): ?><?php $applicantName = $application->applicant_name ?: $application->full_name; ?>
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4"><div><a href="<?= e(route('employer.page', ['page' => 'application-detail', 'id' => $application->id])) ?>" class="font-semibold text-slate-900 hover:text-blue-700"><?= e($applicantName) ?></a><p class="mt-1 text-xs text-slate-500"><?= e($application->applicant_email ?: $application->email) ?> · <?= e(\Illuminate\Support\Carbon::parse($application->applied_at)->format('d/m/Y')) ?></p></div><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700"><?= e($application->status) ?></span></div>
              <?php endforeach; ?>
              <?php if ($recentApplications->isEmpty()): ?><p class="px-5 py-8 text-center text-sm text-slate-500">Chưa có hồ sơ ứng tuyển cho tin này.</p><?php endif; ?>
            </div>
          </section>
        </div>
        <aside class="space-y-4">
          <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Thông tin tin tuyển dụng</h2>
            <dl class="mt-4 space-y-3 text-sm">
              <div class="flex justify-between gap-3"><dt class="text-slate-500">Mã tin</dt><dd class="font-semibold">#<?= e($job->id) ?></dd></div>
              <div class="flex justify-between gap-3"><dt class="text-slate-500">Ngày đăng</dt><dd class="font-semibold"><?= e(\Illuminate\Support\Carbon::parse($job->created_at)->format('d/m/Y')) ?></dd></div>
              <div class="flex justify-between gap-3"><dt class="text-slate-500">Tổng hồ sơ</dt><dd class="font-semibold"><?= e($job->applications_count) ?></dd></div>
            </dl>
            <div class="mt-5 grid grid-cols-2 gap-2">
              <a href="<?= e(route('employer.page', ['page' => 'post-job', 'edit' => $job->id])) ?>" class="rounded-lg bg-blue-600 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-blue-700">Chỉnh sửa tin</a>
              <a href="<?= e(route('employer.page', ['page' => 'review-applications', 'job_id' => $job->id])) ?>" class="rounded-lg border border-slate-200 px-3 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Xem hồ sơ</a>
            </div>
          </section>
          <?php if (in_array($job->status, ['approved', 'paused'], true)): ?>
            <form action="<?= e(route('employer.jobs.status', $job->id)) ?>" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="<?= $job->status === 'approved' ? 'paused' : 'approved' ?>">
              <button type="submit" class="w-full rounded-lg px-4 py-2.5 text-sm font-semibold <?= $job->status === 'approved' ? 'bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-600 text-white hover:bg-emerald-700' ?>"><?= $job->status === 'approved' ? 'Tạm dừng nhận hồ sơ' : 'Mở lại tin tuyển dụng' ?></button>
            </form>
          <?php endif; ?>
        </aside>
      </div>
    </main>
  </div>
</body>
</html>
