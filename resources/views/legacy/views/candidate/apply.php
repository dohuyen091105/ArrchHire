<?php
$defaultCv = $cvs->firstWhere('is_default', true);
$salaryLabel = 'Thỏa thuận';
$employmentLabels = [
    'full_time' => 'Toàn thời gian',
    'part_time' => 'Bán thời gian',
    'hybrid' => 'Hybrid',
    'remote' => 'Từ xa',
    'internship' => 'Thực tập',
];
if ($job->salary_min && $job->salary_max) {
    $salaryLabel = number_format($job->salary_min / 1000000, 0).' - '.number_format($job->salary_max / 1000000, 0).' triệu';
} elseif ($job->salary_min) {
    $salaryLabel = 'Từ '.number_format($job->salary_min / 1000000, 0).' triệu';
} elseif ($job->salary_max) {
    $salaryLabel = 'Đến '.number_format($job->salary_max / 1000000, 0).' triệu';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ứng tuyển <?= e($job->title) ?> - ArchHire</title>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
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
            'outline-variant': '#c5c5d3',
            error: '#ba1a1a'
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
<body class="candidate-page flex min-h-screen bg-background font-body-md text-on-surface antialiased">
  <?php include __DIR__ . '/menu.php'; ?>
  <button id="sidebar-backdrop" type="button" class="fixed inset-0 z-40 hidden bg-slate-950/40 md:hidden" aria-label="Đóng menu"></button>

  <div class="flex min-w-0 flex-1 flex-col pl-0 md:pl-64">
    <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-outline-variant/30 bg-surface-container-lowest px-4 shadow-sm sm:px-8">
      <div class="flex min-w-0 items-center gap-2 text-sm text-on-surface-variant">
        <button id="mobile-menu-toggle" type="button" class="rounded-lg p-2 hover:bg-surface-container-low md:hidden" aria-label="Mở menu" aria-expanded="false">
          <span class="material-symbols-outlined">menu</span>
        </button>
        <a href="/views/candidate/jobs.php" class="hidden hover:text-primary sm:inline">Việc làm</a>
        <span class="material-symbols-outlined hidden text-base sm:inline">chevron_right</span>
        <a href="/views/candidate/job-detail.php?id=<?= e($job->id) ?>" class="truncate hover:text-primary"><?= e($job->title) ?></a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="shrink-0 font-semibold text-primary">Ứng tuyển</span>
      </div>
      <div class="flex items-center gap-3">
        <a href="/views/candidate/notifications.php" class="rounded-lg p-2 text-on-surface-variant hover:bg-surface-container-low" aria-label="Thông báo">
          <span class="material-symbols-outlined">notifications</span>
        </a>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-5 p-4 sm:p-6 lg:p-8">
      <?php if (session('status')): ?>
        <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= e(session('status')) ?></div>
      <?php endif; ?>
      <?php if ($errors->any()): ?>
        <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
          <p class="font-semibold">Không thể gửi đơn. Kiểm tra lại các thông tin sau:</p>
          <ul class="mt-1 list-inside list-disc">
            <?php foreach ($errors->all() as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-secondary">Ứng tuyển việc làm</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-primary">Gửi hồ sơ ứng tuyển</h1>
        <p class="mt-1 text-sm text-on-surface-variant">Kiểm tra thông tin và chọn CV bạn muốn gửi đến nhà tuyển dụng.</p>
      </div>

      <?php if ($isApplied): ?>
        <section class="rounded-xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
          <div class="flex items-start gap-3">
            <span class="material-symbols-outlined text-2xl">info</span>
            <div>
              <h2 class="font-semibold">Bạn đã ứng tuyển công việc này</h2>
              <p class="mt-1 text-sm">Theo dõi trạng thái hoặc cập nhật CV trong trang chi tiết đơn ứng tuyển.</p>
              <a href="/views/candidate/applications.php" class="mt-3 inline-flex items-center gap-2 font-semibold underline">Đến danh sách đơn ứng tuyển</a>
            </div>
          </div>
        </section>
      <?php else: ?>
        <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
          <section class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 shadow-sm sm:p-7">
            <form action="<?= e(route('candidate.applications.store')) ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
              <?= csrf_field() ?>
              <input type="hidden" name="job_id" value="<?= e($job->id) ?>"/>

              <section class="space-y-4">
                <div>
                  <h2 class="font-semibold text-primary">Thông tin liên hệ</h2>
                  <p class="mt-1 text-xs text-on-surface-variant">Nhà tuyển dụng dùng thông tin này để liên hệ với bạn.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                  <label class="block space-y-1.5 text-sm font-medium">
                    <span>Họ và tên <span class="text-error">*</span></span>
                    <input type="text" name="full_name" value="<?= e(old('full_name', $candidate->full_name)) ?>" autocomplete="name" required maxlength="150" class="w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100"/>
                  </label>
                  <label class="block space-y-1.5 text-sm font-medium">
                    <span>Email <span class="text-error">*</span></span>
                    <input type="email" name="email" value="<?= e(old('email', $user->email)) ?>" autocomplete="email" required maxlength="255" class="w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100"/>
                  </label>
                  <label class="block space-y-1.5 text-sm font-medium">
                    <span>Số điện thoại <span class="text-error">*</span></span>
                    <input type="tel" name="phone" value="<?= e(old('phone', $candidate->phone)) ?>" autocomplete="tel" required maxlength="20" class="w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100"/>
                  </label>
                  <label class="block space-y-1.5 text-sm font-medium">
                    <span>Địa chỉ</span>
                    <input type="text" name="address" value="<?= e(old('address', $candidate->address)) ?>" autocomplete="street-address" maxlength="255" class="w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100"/>
                  </label>
                </div>
              </section>

              <section class="space-y-4 border-t border-outline-variant/30 pt-5">
                <div>
                  <h2 class="font-semibold text-primary">CV ứng tuyển</h2>
                  <p class="mt-1 text-xs text-on-surface-variant">Chọn CV đã có hoặc tải CV mới (PDF, DOC, DOCX; tối đa 5MB).</p>
                </div>
                <?php if ($cvs->isNotEmpty()): ?>
                  <label class="block space-y-1.5 text-sm font-medium">
                    <span>CV đã tải lên</span>
                    <select name="cv_id" class="w-full rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-secondary">
                      <option value="">Chọn CV đã lưu</option>
                      <?php foreach ($cvs as $cv): ?>
                        <option value="<?= e($cv->id) ?>" <?= (string) old('cv_id', $defaultCv?->id) === (string) $cv->id ? 'selected' : '' ?>>
                          <?= e($cv->file_name) ?><?= $cv->is_default ? ' · Mặc định' : '' ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </label>
                <?php endif; ?>
                <label class="block space-y-1.5 text-sm font-medium">
                  <span>Tải CV mới <?= $cvs->isEmpty() ? '<span class="text-error">*</span>' : '<span class="font-normal text-on-surface-variant">(không bắt buộc nếu đã chọn CV ở trên)</span>' ?></span>
                  <input type="file" name="cv" <?= $cvs->isEmpty() ? 'required' : '' ?> accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="block w-full rounded-lg border border-outline-variant bg-white p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:font-semibold file:text-secondary"/>
                </label>
              </section>

              <section class="space-y-4 border-t border-outline-variant/30 pt-5">
                <div>
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                      <h2 class="font-semibold text-primary">Thư giới thiệu</h2>
                      <p class="mt-1 text-xs text-on-surface-variant">Nêu ngắn gọn lý do bạn phù hợp với vị trí.</p>
                    </div>
                    <button type="button" id="btn-ai-cover-letter" class="inline-flex items-center gap-2 rounded-lg border border-violet-200 bg-violet-50 px-3 py-2 text-xs font-semibold text-violet-700 hover:bg-violet-100">
                      <span class="material-symbols-outlined text-[16px]">auto_awesome</span>
                      Viết bằng AI
                    </button>
                  </div>
                </div>
                <textarea name="cover_letter" rows="4" maxlength="1000" placeholder="Xin chào nhà tuyển dụng, tôi là..." class="w-full resize-y rounded-lg border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-secondary focus:ring-2 focus:ring-blue-100"><?= e(old('cover_letter')) ?></textarea>
                <p class="text-right text-xs text-on-surface-variant"><span id="cover-letter-count">0</span>/1000 ký tự</p>
              </section>

              <div class="space-y-4 border-t border-outline-variant/30 pt-5">
                <label class="flex items-start gap-2 text-xs leading-5 text-on-surface-variant">
                  <input type="checkbox" name="agree_terms" value="1" required class="mt-0.5 accent-secondary"/>
                  <span>Tôi xác nhận thông tin trên là chính xác và đồng ý gửi hồ sơ đến nhà tuyển dụng.</span>
                </label>
                <div class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center">
                  <a href="/views/candidate/job-detail.php?id=<?= e($job->id) ?>" class="inline-flex items-center justify-center rounded-lg border border-outline-variant px-4 py-2.5 text-sm font-semibold text-on-surface hover:bg-surface-container-low">Quay lại tin tuyển dụng</a>
                  <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-secondary px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-primary">
                    <span class="material-symbols-outlined text-lg">send</span>
                    Gửi đơn ứng tuyển
                  </button>
                </div>
              </div>
            </form>
          </section>

          <aside class="space-y-4">
            <section class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest p-5 shadow-sm">
              <p class="text-xs font-semibold uppercase tracking-wide text-secondary">Vị trí ứng tuyển</p>
              <h2 class="mt-2 text-lg font-bold text-primary"><?= e($job->title) ?></h2>
              <p class="mt-1 text-sm text-on-surface-variant"><?= e($job->company_name ?? 'Nhà tuyển dụng') ?></p>
              <dl class="mt-4 space-y-3 border-t border-outline-variant/30 pt-4 text-sm">
                <div class="flex gap-2"><dt class="text-on-surface-variant">Địa điểm:</dt><dd class="font-medium"><?= e($job->location ?: 'Linh hoạt') ?></dd></div>
                <div class="flex gap-2"><dt class="text-on-surface-variant">Mức lương:</dt><dd class="font-medium"><?= e($salaryLabel) ?></dd></div>
                <div class="flex gap-2"><dt class="text-on-surface-variant">Hình thức:</dt><dd class="font-medium"><?= e($employmentLabels[$job->employment_type] ?? 'Linh hoạt') ?></dd></div>
              </dl>
              <a href="/views/candidate/job-detail.php?id=<?= e($job->id) ?>" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-secondary hover:text-primary">
                Xem chi tiết việc làm <span class="material-symbols-outlined text-base">arrow_forward</span>
              </a>
            </section>

            <section class="rounded-2xl border border-blue-100 bg-blue-50/70 p-5">
              <h2 class="flex items-center gap-2 font-semibold text-primary">
                <span class="material-symbols-outlined">lightbulb</span>
                Trước khi gửi
              </h2>
              <ul class="mt-3 space-y-2 text-xs leading-5 text-on-surface-variant">
                <li>Kiểm tra email và số điện thoại để nhà tuyển dụng liên hệ.</li>
                <li>Chọn CV phù hợp với yêu cầu công việc.</li>
                <li>Thư giới thiệu nên ngắn gọn và nêu rõ kỹ năng liên quan.</li>
              </ul>
            </section>
          </aside>
        </div>
      <?php endif; ?>
    </main>
  </div>

  <script>
    const sidebar = document.getElementById('sidebar-candidate');
    const backdrop = document.getElementById('sidebar-backdrop');
    const menuToggle = document.getElementById('mobile-menu-toggle');
    if (sidebar && backdrop && menuToggle) {
      const closeMenu = () => {
        sidebar.classList.remove('is-open');
        backdrop.classList.add('hidden');
        menuToggle.setAttribute('aria-expanded', 'false');
      };
      menuToggle.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('is-open');
        backdrop.classList.toggle('hidden', !isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
      });
      backdrop.addEventListener('click', closeMenu);
      document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeMenu();
      });
    }

    const coverLetter = document.querySelector('[name="cover_letter"]');
    const coverLetterCount = document.getElementById('cover-letter-count');
    if (coverLetter && coverLetterCount) {
      const updateCount = () => { coverLetterCount.textContent = String(coverLetter.value.length); };
      coverLetter.addEventListener('input', updateCount);
      updateCount();
    }

    const aiCoverLetterButton = document.getElementById('btn-ai-cover-letter');
    aiCoverLetterButton?.addEventListener('click', async () => {
      aiCoverLetterButton.disabled = true;
      aiCoverLetterButton.textContent = 'Đang viết...';
      try {
        const response = await fetch('<?= route('candidate.ai.cover-letter') ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '<?= csrf_token() ?>'
          },
          body: JSON.stringify({ job_id: <?= (int) $job->id ?> })
        });
        const result = await response.json();
        if (result.status !== 'success') throw new Error(result.message || 'Không thể tạo thư giới thiệu.');
        if (coverLetter) {
          coverLetter.value = String(result.data.cover_letter || '').slice(0, 1000);
          coverLetter.dispatchEvent(new Event('input'));
        }
      } catch (error) {
        alert(error.message);
      } finally {
        aiCoverLetterButton.disabled = false;
        aiCoverLetterButton.textContent = '✨ Viết bằng AI';
      }
    });
  </script>
</body>
</html>
