<?php
$applicantName = $application->applicant_name ?: $application->full_name;
$applicantEmail = $application->applicant_email ?: $application->account_email;
$applicantPhone = $application->applicant_phone ?: $application->candidate_phone;
$applicantAddress = $application->applicant_address ?: $application->candidate_address;
$selectedStatus = old('status', $application->status);
$interviewDate = $interview ? \Illuminate\Support\Carbon::parse($interview->scheduled_at)->format('Y-m-d') : '';
$interviewTime = $interview ? \Illuminate\Support\Carbon::parse($interview->scheduled_at)->format('H:i') : '';
$interviewType = old('type', $interview->type ?? 'online');
$interviewLocation = old('location', $interview
    ? ($interview->type === 'online' ? $interview->meeting_url : $interview->location)
    : '');
$interviewNotes = old('notes', $interview->notes ?? '');
$statusLabel = match ($application->status) {
    'pending' => ['Chờ xét duyệt', 'bg-amber-50 text-amber-800'],
    'reviewing' => ['Đã xem hồ sơ', 'bg-blue-50 text-blue-800'],
    'interview' => ['Đang phỏng vấn', 'bg-indigo-50 text-indigo-800'],
    'accepted' => ['Đã tuyển', 'bg-emerald-50 text-emerald-800'],
    'rejected' => ['Từ chối', 'bg-rose-50 text-rose-800'],
    'withdrawn' => ['Ứng viên đã rút hồ sơ', 'bg-slate-100 text-slate-700'],
    default => [$application->status, 'bg-slate-100 text-slate-700'],
};
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chi tiết hồ sơ ứng tuyển - ArchHire</title>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex">
  <?php include __DIR__.'/menu.php'; ?>
  <div class="pl-64 flex min-h-screen min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-8">
      <div class="flex items-center gap-2 text-sm text-slate-500"><a href="/views/employer/review-applications.php" class="hover:text-blue-600">Hồ sơ ứng tuyển</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="font-semibold text-slate-900">Chi tiết ứng viên</span></div>
      <div class="flex items-center gap-3">
        <a href="/views/employer/notifications.php" aria-label="Thông báo" class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100"><span class="material-symbols-outlined">notifications</span><?php if ($unreadNotifications > 0): ?><span class="absolute right-0 top-0 h-2 w-2 rounded-full bg-rose-500"></span><?php endif; ?></a>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>
    <main class="space-y-5">
      <a href="/views/employer/review-applications.php" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900"><span class="material-symbols-outlined">arrow_back</span>Quay lại hồ sơ ứng tuyển</a>
      <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
        <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4"><div class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-100 text-lg font-bold text-blue-800"><?= e(mb_strtoupper(mb_substr($applicantName, 0, 2))) ?></div><div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hồ sơ ứng tuyển #<?= e($application->id) ?></p><h1 class="mt-1 text-2xl font-bold text-slate-900"><?= e($applicantName) ?></h1><p class="text-sm text-slate-500"><?= e($application->candidate_title ?: 'Ứng viên') ?></p></div></div>
            <span class="rounded-full px-3 py-1.5 text-sm font-semibold <?= e($statusLabel[1]) ?>"><?= e($statusLabel[0]) ?></span>
          </div>
          <dl class="grid gap-4 border-y border-slate-100 py-5 sm:grid-cols-2">
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</dt><dd class="mt-1 font-semibold"><?= e($applicantEmail ?: 'Chưa cung cấp') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Điện thoại</dt><dd class="mt-1 font-semibold"><?= e($applicantPhone ?: 'Chưa cung cấp') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Thành phố</dt><dd class="mt-1 font-semibold"><?= e($application->city ?: 'Chưa cập nhật') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Địa chỉ</dt><dd class="mt-1 font-semibold"><?= e($applicantAddress ?: 'Chưa cập nhật') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ngày sinh</dt><dd class="mt-1 font-semibold"><?= $application->date_of_birth ? e(\Illuminate\Support\Carbon::parse($application->date_of_birth)->format('d/m/Y')) : 'Chưa cập nhật' ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Giới tính</dt><dd class="mt-1 font-semibold"><?= e($application->gender ?: 'Chưa cập nhật') ?></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Vị trí ứng tuyển</dt><dd class="mt-1 font-semibold"><a href="<?= e(route('employer.page', ['page' => 'job-detail', 'id' => $application->job_id])) ?>" class="text-blue-700 hover:underline"><?= e($application->job_title) ?></a></dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Ngày nộp</dt><dd class="mt-1 font-semibold"><?= e(\Illuminate\Support\Carbon::parse($application->applied_at)->format('d/m/Y H:i')) ?></dd></div>
          </dl>
          <div><h2 class="font-bold text-slate-900">Giới thiệu ứng viên</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($application->bio ?: 'Ứng viên chưa bổ sung phần giới thiệu.') ?></p></div>
          <div><h2 class="font-bold text-slate-900">Thư ứng tuyển</h2><p class="mt-2 whitespace-pre-line text-sm leading-7 text-slate-600"><?= e($application->cover_letter ?: 'Ứng viên không gửi thư ứng tuyển.') ?></p></div>
        </section>
        <aside class="space-y-4">
          <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">CV đính kèm</h2>
            <?php if ($application->cv_path && $application->cv_type !== 'archhire-builder'): ?>
              <p class="mt-2 truncate text-sm text-slate-600"><?= e($application->cv_name ?: 'CV ứng viên') ?></p>
              <a href="<?= e(route('employer.applications.cv.view', $application->id)) ?>" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-800 hover:bg-blue-100"><span class="material-symbols-outlined">visibility</span>Xem CV trực tiếp</a>
              <a href="<?= e(route('employer.applications.cv', $application->id)) ?>" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"><span class="material-symbols-outlined">download</span>Tải CV</a>
            <?php else: ?><p class="mt-2 text-sm text-slate-500">Hồ sơ không có CV tải xuống.</p><?php endif; ?>
            <p class="mt-4 text-xs text-slate-500">Trạng thái hiện tại: <span class="font-semibold"><?= e($statusLabel[0]) ?></span></p>
          </section>
          <?php if (! in_array($application->status, ['accepted', 'rejected', 'withdrawn'], true)): ?>
            <form action="<?= e(route('employer.applications.update', $application->id)) ?>" method="POST" class="space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
              <?= csrf_field() ?><?= method_field('PATCH') ?><h2 class="font-bold text-slate-900">Cập nhật hồ sơ</h2>
              <label for="application-status" class="sr-only">Trạng thái hồ sơ</label>
              <select id="application-status" name="status" required class="admin-action-select w-full">
                <?php foreach (['reviewing' => 'Đã xem', 'interview' => 'Mời phỏng vấn', 'accepted' => 'Trúng tuyển', 'rejected' => 'Từ chối'] as $status => $label): ?>
                  <option value="<?= e($status) ?>" <?= $selectedStatus === $status ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
              <div id="interview-fields" class="<?= $selectedStatus === 'interview' ? '' : 'hidden' ?> space-y-3 rounded-xl border border-indigo-100 bg-indigo-50/60 p-4">
                <h3 class="text-sm font-semibold text-indigo-900">Thông tin lịch phỏng vấn</h3>
                <div class="grid grid-cols-2 gap-3">
                  <div>
                    <label for="interview-date" class="mb-1 block text-xs font-medium text-slate-700">Ngày phỏng vấn</label>
                    <input id="interview-date" type="date" name="date" min="<?= e(now()->toDateString()) ?>" value="<?= e(old('date', $interviewDate)) ?>" <?= $selectedStatus === 'interview' ? 'required' : '' ?> class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"/>
                  </div>
                  <div>
                    <label for="interview-time" class="mb-1 block text-xs font-medium text-slate-700">Giờ phỏng vấn</label>
                    <input id="interview-time" type="time" name="time" value="<?= e(old('time', $interviewTime)) ?>" <?= $selectedStatus === 'interview' ? 'required' : '' ?> class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"/>
                  </div>
                </div>
                <div>
                  <label for="interview-type" class="mb-1 block text-xs font-medium text-slate-700">Hình thức</label>
                  <select id="interview-type" name="type" <?= $selectedStatus === 'interview' ? 'required' : '' ?> class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="online" <?= $interviewType === 'online' ? 'selected' : '' ?>>Trực tuyến</option>
                    <option value="offline" <?= $interviewType === 'offline' ? 'selected' : '' ?>>Trực tiếp</option>
                  </select>
                </div>
                <div>
                  <label for="interview-location" class="mb-1 block text-xs font-medium text-slate-700">Link hoặc địa điểm</label>
                  <input id="interview-location" type="text" name="location" maxlength="500" value="<?= e($interviewLocation) ?>" <?= $selectedStatus === 'interview' ? 'required' : '' ?> placeholder="Link họp trực tuyến hoặc địa chỉ phỏng vấn" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"/>
                  <p class="mt-1 text-[11px] text-slate-500">Với phỏng vấn trực tuyến, vui lòng nhập URL đầy đủ.</p>
                </div>
                <div>
                  <label for="interview-notes" class="mb-1 block text-xs font-medium text-slate-700">Ghi chú cho ứng viên</label>
                  <textarea id="interview-notes" name="notes" rows="2" maxlength="2000" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"><?= e($interviewNotes) ?></textarea>
                </div>
              </div>
              <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Lưu trạng thái</button>
            </form>
          <?php endif; ?>
          <?php if ($interview): ?><section class="rounded-2xl border border-indigo-100 bg-indigo-50 p-5"><h2 class="font-bold text-indigo-900">Lịch phỏng vấn</h2><p class="mt-2 text-sm text-indigo-800"><?= e(\Illuminate\Support\Carbon::parse($interview->scheduled_at)->format('d/m/Y H:i')) ?></p><?php if ($interview->meeting_url): ?><a href="<?= e($interview->meeting_url) ?>" target="_blank" rel="noopener noreferrer" class="mt-2 block break-all text-sm font-semibold text-blue-700 underline"><?= e($interview->meeting_url) ?></a><?php elseif ($interview->location): ?><p class="mt-2 text-sm text-indigo-800"><?= e($interview->location) ?></p><?php endif; ?><?php if ($interview->notes): ?><p class="mt-2 whitespace-pre-line text-sm text-indigo-800"><?= e($interview->notes) ?></p><?php endif; ?></section><?php endif; ?>
        </aside>
      </div>
    </main>
  </div>
  <script>
    const applicationStatus = document.getElementById('application-status');
    const interviewFields = document.getElementById('interview-fields');
    if (applicationStatus && interviewFields) {
      const interviewInputs = interviewFields.querySelectorAll('input, select');
      applicationStatus.addEventListener('change', () => {
        const needsInterview = applicationStatus.value === 'interview';
        interviewFields.classList.toggle('hidden', !needsInterview);
        interviewInputs.forEach(input => {
          input.required = needsInterview;
        });
      });
    }
  </script>
</body>
</html>
