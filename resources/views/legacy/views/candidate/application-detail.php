<?php
$statusDisplay = match ($application->status) {
    'pending' => ['Chờ duyệt', 'border-amber-200 bg-amber-50 text-amber-800'],
    'reviewing' => ['Đang xem xét', 'border-blue-200 bg-blue-50 text-blue-800'],
    'interview' => ['Mời phỏng vấn', 'border-violet-200 bg-violet-50 text-violet-800'],
    'accepted' => ['Đã duyệt / Trúng tuyển', 'border-emerald-200 bg-emerald-50 text-emerald-800'],
    'rejected' => ['Từ chối', 'border-rose-200 bg-rose-50 text-rose-800'],
    'withdrawn' => ['Đã hủy', 'border-slate-200 bg-slate-100 text-slate-700'],
    default => ['Đã gửi', 'border-slate-200 bg-slate-100 text-slate-700'],
};
$canManageApplication = in_array($application->status, ['pending', 'reviewing', 'interview'], true);
$interviewNote = $application->interview_at
    ? 'Lịch phỏng vấn: '.\Illuminate\Support\Carbon::parse($application->interview_at)->format('d/m/Y H:i')
    : ($application->interview_location ?? 'Nhà tuyển dụng chưa gửi thêm thông tin.');
$meetingUrl = filter_var($application->meeting_url, FILTER_VALIDATE_URL) ? $application->meeting_url : null;
if ($meetingUrl && ! in_array(strtolower((string) parse_url($meetingUrl, PHP_URL_SCHEME)), ['http', 'https'], true)) {
    $meetingUrl = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chi tiết đơn ứng tuyển - ArchHire</title>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#00236f',
            secondary: '#0051d5',
            background: '#f9f9ff',
            'on-primary': '#ffffff',
            'on-surface': '#0e1c2f',
            'on-surface-variant': '#444651',
            'surface-container-lowest': '#ffffff',
            'surface-container-low': '#f0f3ff',
            'outline-variant': '#c5c5d3'
          }
        }
      }
    };
  </script>
  <style>
    @media (max-width: 767px) {
      #sidebar-candidate { transform: translateX(-100%); transition: transform 180ms ease; }
      #sidebar-candidate.is-open { transform: translateX(0); }
    }
  </style>
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page min-h-screen bg-background font-body-md text-on-surface antialiased flex">
  <?php include __DIR__ . '/menu.php'; ?>
  <button id="sidebar-backdrop" type="button" class="fixed inset-0 z-40 hidden bg-slate-950/40 md:hidden" aria-label="Đóng menu"></button>
  <div class="pl-0 md:pl-64 flex min-h-screen min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-outline-variant/30 bg-surface-container-lowest px-4 shadow-sm sm:px-8">
      <div class="flex items-center gap-2 text-body-sm text-on-surface-variant">
        <button id="mobile-menu-toggle" type="button" class="rounded-lg p-2 hover:bg-surface-container-low md:hidden" aria-label="Mở menu" aria-expanded="false">
          <span class="material-symbols-outlined">menu</span>
        </button>
        <a href="/views/candidate/applications.php" class="hover:text-primary">Đơn ứng tuyển</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="font-semibold text-primary">Chi tiết đơn</span>
      </div>
      <div class="flex items-center gap-2">
        <a href="/views/candidate/notifications.php" class="rounded-lg p-2 text-on-surface-variant hover:bg-surface-container" aria-label="Thông báo">
          <span class="material-symbols-outlined">notifications</span>
        </a>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-4 p-4 sm:p-6 lg:px-6 lg:py-5">
      <?php if (session('status')): ?>
        <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e(session('status')) ?></div>
      <?php endif; ?>
      <?php if ($errors->any()): ?>
        <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($errors->first()) ?></div>
      <?php endif; ?>
      <a href="/views/candidate/applications.php" class="inline-flex items-center gap-2 text-sm font-semibold text-secondary hover:text-primary">
        <span class="material-symbols-outlined text-lg">arrow_back</span>
        Quay lại danh sách đơn
      </a>
                    <section class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 shadow-sm">
            <h2 class="font-semibold text-primary">Trạng thái hồ sơ</h2>
            <p class="mt-2 text-sm leading-6 text-on-surface-variant">
              <?php if ($application->status === 'pending'): ?>
                Đơn đã được gửi và đang chờ nhà tuyển dụng xem xét.
              <?php elseif ($application->status === 'reviewing'): ?>
                Nhà tuyển dụng đã tiếp nhận hồ sơ và đang đánh giá.
              <?php elseif ($application->status === 'interview'): ?>
                Nhà tuyển dụng muốn trao đổi thêm. Kiểm tra lịch phỏng vấn bên dưới.
              <?php elseif ($application->status === 'accepted'): ?>
                Nhà tuyển dụng đã duyệt hồ sơ của bạn.
              <?php elseif ($application->status === 'rejected'): ?>
                Hồ sơ này đã được nhà tuyển dụng từ chối.
              <?php else: ?>
                Đơn ứng tuyển đã được bạn hủy.
              <?php endif; ?>
            </p>
          </section>
      <div class="grid items-start gap-4 lg:grid-cols-[minmax(550px,780px)_minmax(400px,1fr)]">
        <section class="space-y-4 rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 shadow-sm sm:p-6">
          <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
            <div class="min-w-0">
              <p class="text-sm text-on-surface-variant"><?= e($application->company_name ?? 'Nhà tuyển dụng') ?></p>
              <h1 class="mt-1 text-2xl font-bold text-primary"><?= e($application->job_title) ?></h1>
              <p class="mt-2 text-sm text-on-surface-variant"><?= e($application->location ?: 'Địa điểm chưa cập nhật') ?></p>
            </div>
            <span class="inline-flex w-fit shrink-0 items-center rounded-full border px-3 py-1.5 text-sm font-semibold <?= e($statusDisplay[1]) ?>">
              <?= e($statusDisplay[0]) ?>
            </span>
          </div>

          <dl class="grid gap-4 border-y border-outline-variant/30 py-4 sm:grid-cols-2">
            <div>
              <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">Ngày ứng tuyển</dt>
              <dd class="mt-1 font-semibold"><?= e(\Illuminate\Support\Carbon::parse($application->applied_at)->format('d/m/Y')) ?></dd>
            </div>
            <div>
              <dt class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">CV đã gửi</dt>
              <dd class="mt-1 font-semibold"><?= e($application->cv_name ?: 'CV đã gửi') ?></dd>
            </div>
          </dl>

          <div class="rounded-xl bg-surface-container-low p-4">
            <h2 class="font-semibold text-primary">Cập nhật từ nhà tuyển dụng</h2>
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-on-surface-variant"><?= e($interviewNote) ?></p>
            <?php if ($meetingUrl): ?>
              <a href="<?= e($meetingUrl) ?>" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-2 font-semibold text-secondary hover:text-primary">
                <span class="material-symbols-outlined text-lg">videocam</span>
                Mở liên kết phỏng vấn
              </a>
            <?php endif; ?>
          </div>

          <?php if ($canManageApplication): ?>
            <section class="space-y-3 border-t border-outline-variant/30 pt-5">
              <div>
                <h2 class="font-semibold text-primary">Cập nhật CV đã ứng tuyển</h2>
                <p class="mt-1 text-xs text-on-surface-variant">Chọn CV khác trong tài khoản hoặc tải lên CV mới. CV cũ vẫn được giữ trong thư viện.</p>
              </div>
              <form action="<?= e(route('candidate.applications.cv.update', $application->id)) ?>" method="POST" enctype="multipart/form-data" class="space-y-3">
                <?= csrf_field() ?>
                <?= method_field('PUT') ?>
                <?php if ($cvs->isNotEmpty()): ?>
                  <label class="block space-y-1.5 text-sm font-medium">
                    <span>CV trong tài khoản</span>
                    <select name="cv_id" class="w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm">
                      <option value="">Chọn CV đã lưu</option>
                      <?php foreach ($cvs as $cv): ?>
                        <option value="<?= e($cv->id) ?>" <?= (string) $application->cv_id === (string) $cv->id ? 'selected' : '' ?>>
                          <?= e($cv->file_name) ?><?= $cv->is_default ? ' · Mặc định' : '' ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </label>
                <?php endif; ?>
                <label class="block space-y-1.5 text-sm font-medium">
                  <span>Tải lên CV thay thế (PDF, DOC, DOCX; tối đa 5MB)</span>
                  <input type="file" name="cv" <?= $cvs->isEmpty() ? 'required' : '' ?> accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="block w-full rounded-lg border border-outline-variant bg-white p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-secondary"/>
                </label>
                <div class="flex flex-wrap gap-2">
                  <button type="submit" class="rounded-lg bg-secondary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary">Cập nhật CV</button>
                  <a href="/views/candidate/my-cv.php" class="inline-flex items-center rounded-lg border border-outline-variant px-4 py-2.5 text-sm font-semibold text-on-surface hover:bg-surface-container-low">Quản lý CV</a>
                </div>
              </form>
            </section>
          <?php endif; ?>

          <div class="flex flex-wrap gap-3 border-t border-outline-variant/30 pt-5">
            <a href="/views/candidate/job-detail.php?id=<?= e($application->job_id) ?>" class="inline-flex items-center gap-2 rounded-lg bg-secondary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary">
              Xem công việc
            </a>
            <a href="/views/candidate/applications.php" class="inline-flex items-center gap-2 rounded-lg border border-outline-variant px-4 py-2.5 text-sm font-semibold text-on-surface hover:bg-surface-container-low">
              Danh sách đơn
            </a>
            <?php if ($canManageApplication): ?>
              <form action="<?= e(route('candidate.applications.withdraw', $application->id)) ?>" method="POST">
                <?= csrf_field() ?>
                <?= method_field('DELETE') ?>
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-rose-200 px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50">
                  <span class="material-symbols-outlined text-lg">cancel</span>
                  Hủy đơn ứng tuyển
                </button>
              </form>
            <?php endif; ?>
          </div>

        </section>

        <aside class="space-y-4">

          <section class="rounded-2xl border border-violet-200 bg-violet-50 p-5">
            <h2 class="flex items-center gap-2 font-semibold text-primary">
              <span class="material-symbols-outlined text-violet-700">psychology</span>
              Ôn phỏng vấn bằng AI
            </h2>
            <p class="mt-2 text-sm leading-6 text-on-surface-variant">Nhận câu hỏi, chủ đề ôn tập và gợi ý trả lời theo vị trí công việc.</p>
            <button type="button" id="btn-ai-interview" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-violet-700">
              <span class="material-symbols-outlined text-lg">auto_awesome</span>
              Tạo gợi ý phỏng vấn
            </button>
            <div id="ai-interview-result" class="mt-4 hidden rounded-lg bg-white p-3 text-sm"></div>
          </section>
          <a href="/views/candidate/job-detail.php?id=<?= e($application->job_id) ?>" class="block rounded-2xl border border-blue-100 bg-blue-50/70 p-5 text-sm font-semibold text-primary hover:bg-blue-50">
            Xem lại mô tả công việc <span class="material-symbols-outlined align-middle text-lg">arrow_forward</span>
          </a>
        </aside>
      </div>
    </main>
  </div>
  <script>
    const candidateSidebar = document.getElementById('sidebar-candidate');
    const sidebarBackdrop = document.getElementById('sidebar-backdrop');
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const closeMobileMenu = () => {
      candidateSidebar.classList.remove('is-open');
      sidebarBackdrop.classList.add('hidden');
      mobileMenuToggle.setAttribute('aria-expanded', 'false');
    };
    mobileMenuToggle.addEventListener('click', () => {
      const isOpen = candidateSidebar.classList.toggle('is-open');
      sidebarBackdrop.classList.toggle('hidden', !isOpen);
      mobileMenuToggle.setAttribute('aria-expanded', String(isOpen));
    });
    sidebarBackdrop.addEventListener('click', closeMobileMenu);
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape') closeMobileMenu();
    });

    const interviewButton = document.getElementById('btn-ai-interview');
    const interviewResult = document.getElementById('ai-interview-result');
    interviewButton?.addEventListener('click', async () => {
      interviewButton.disabled = true;
      interviewButton.textContent = 'Đang tạo gợi ý...';
      try {
        const response = await fetch('<?= route('candidate.ai.interview-prep') ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
          },
          body: JSON.stringify({ job_id: <?= (int) $application->job_id ?> })
        });
        const result = await response.json();
        if (result.status !== 'success') throw new Error(result.message || 'Không thể tạo gợi ý.');
        const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
        const list = items => (Array.isArray(items) ? items : []).map(item => `<li class="mt-1">${escapeHtml(item)}</li>`).join('');
        interviewResult.innerHTML = `
          <p class="font-semibold text-primary">Câu hỏi gợi ý</p><ul class="mb-3 list-disc pl-5">${list(result.data.questions)}</ul>
          <p class="font-semibold text-primary">Mẹo trả lời</p><ul class="mb-3 list-disc pl-5">${list(result.data.answer_tips)}</ul>
          <p class="font-semibold text-primary">Chủ đề cần ôn</p><ul class="list-disc pl-5">${list(result.data.topics_to_review)}</ul>`;
        interviewResult.classList.remove('hidden');
      } catch (error) {
        alert(error.message);
      } finally {
        interviewButton.disabled = false;
        interviewButton.innerHTML = '<span class="material-symbols-outlined text-lg">auto_awesome</span> Tạo gợi ý phỏng vấn';
      }
    });
  </script>
</body>
</html>
