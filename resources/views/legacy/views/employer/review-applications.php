<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Xét hồ sơ ứng tuyển</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] },
          colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#2563eb', 600: '#1d4ed8', 700: '#1e40af', 900: '#0f172a' } }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">
  <?php include __DIR__ . '/menu.php'; ?>

  <div class="pl-64 flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <a href="dashboard.php" class="hover:text-blue-600">Nhà tuyển dụng</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Xét hồ sơ ứng tuyển</span>
      </div>
      <div class="flex items-center gap-3">
      <a href="candidates.php" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">
        <span class="material-symbols-outlined text-[18px]">view_kanban</span>
        Pipeline ứng viên
      </a>
      <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <main class="p-8 space-y-6 max-w-7xl mx-auto w-full">
      <section class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-blue-600"> Quy trình tuyển dụng</p>
          <h1 class="text-2xl font-bold text-slate-900 mt-1">Xét hồ sơ ứng tuyển</h1>
          <p class="text-sm text-slate-500 mt-1">Theo dõi hồ sơ, đánh giá ứng viên và cập nhật bước tuyển dụng tiếp theo.</p>
        </div>
        <a href="jobs.php" class="inline-flex items-center gap-2 text-xs font-semibold text-blue-600 hover:text-blue-800">
          <span class="material-symbols-outlined text-[18px]">work</span>
          Xem tin tuyển dụng
        </a>
      </section>

      <div id="review-notice" class="hidden rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status" aria-live="polite"></div>

      <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tổng hồ sơ</p>
          <p id="count-all" class="text-2xl font-bold text-slate-900 mt-2"><?= e($applications->count()) ?></p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-amber-200 shadow-sm">
          <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Chờ xét duyệt</p>
          <p id="count-pending" class="text-2xl font-bold text-amber-700 mt-2"><?= e($applications->whereIn('status', ['pending', 'reviewing'])->count()) ?></p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-indigo-200 shadow-sm">
          <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Đang phỏng vấn</p>
          <p id="count-interview" class="text-2xl font-bold text-indigo-700 mt-2"><?= e($applications->where('status', 'interview')->count()) ?></p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-emerald-200 shadow-sm">
          <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Đã tuyển</p>
          <p id="count-hired" class="text-2xl font-bold text-emerald-700 mt-2"><?= e($applications->where('status', 'accepted')->count()) ?></p>
        </div>
      </section>

      <section class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
          <div class="flex flex-col sm:flex-row gap-3">
            <label class="relative">
              <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
              <input id="search-applicants" type="search" placeholder="Tìm ứng viên hoặc vị trí..." class="w-full sm:w-72 bg-slate-50 text-xs pl-9 pr-3 py-2.5 rounded-lg border border-slate-200 outline-none focus:border-blue-500 focus:bg-white"/>
            </label>
            <select id="job-filter" class="bg-slate-50 text-xs px-3 py-2.5 rounded-lg border border-slate-200 outline-none focus:border-blue-500">
              <option value="">Tất cả vị trí</option>
              <?php foreach ($jobs as $job): ?><option value="<?= e($job->id) ?>" <?= (string) $selectedJobId === (string) $job->id ? 'selected' : '' ?>><?= e($job->title) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div id="status-filters" class="flex items-center gap-1.5 overflow-x-auto">
            <button type="button" data-status="" class="filter-button rounded-lg bg-blue-600 px-3 py-2 text-[11px] font-semibold text-white shrink-0">Tất cả</button>
            <button type="button" data-status="pending" class="filter-button rounded-lg px-3 py-2 text-[11px] font-medium text-slate-600 hover:bg-slate-100 shrink-0">Chờ xét</button>
            <button type="button" data-status="reviewed" class="filter-button rounded-lg px-3 py-2 text-[11px] font-medium text-slate-600 hover:bg-slate-100 shrink-0">Đã xem</button>
            <button type="button" data-status="interview" class="filter-button rounded-lg px-3 py-2 text-[11px] font-medium text-slate-600 hover:bg-slate-100 shrink-0">Phỏng vấn</button>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full min-w-[900px] text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[10px] uppercase tracking-wider">
                <th class="py-3 px-5 font-semibold">Ứng viên</th>
                <th class="py-3 px-3 font-semibold">Vị trí ứng tuyển</th>
                <th class="py-3 px-3 font-semibold">Kinh nghiệm</th>
                <th class="py-3 px-3 font-semibold">Ngày nộp</th>
                <th class="py-3 px-3 font-semibold">Trạng thái</th>
                <th class="py-3 px-5 text-right font-semibold">Thao tác</th>
              </tr>
            </thead>
            <tbody id="applicant-list" class="divide-y divide-slate-100 text-xs">
              <?php foreach ($applications as $application): ?>
                <?php
                  $applicantName = $application->applicant_name ?: $application->full_name;
                  $applicationStatus = in_array($application->status, ['pending', 'reviewing', 'interview'], true) ? $application->status : $application->status;
                  $statusLabel = match ($applicationStatus) { 'pending' => 'Chờ xét duyệt', 'reviewing' => 'Đã xem hồ sơ', 'interview' => 'Đang phỏng vấn', 'accepted' => 'Đã tuyển', 'rejected' => 'Từ chối', default => $applicationStatus };
                ?>
                <tr data-name="<?= e(mb_strtolower($applicantName)) ?>" data-job="<?= e($application->job_id) ?>" data-job-title="<?= e(mb_strtolower($application->job_title)) ?>" data-status="<?= e($applicationStatus === 'reviewing' ? 'reviewed' : $applicationStatus) ?>">
                  <td class="py-4 px-5"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center"><?= e(mb_strtoupper(mb_substr($applicantName, 0, 2))) ?></span><div><a href="<?= e(route('employer.page', ['page' => 'application-detail', 'id' => $application->id])) ?>" class="font-bold text-slate-900 hover:text-blue-700"><?= e($applicantName) ?></a><p class="text-[10px] text-slate-400 mt-0.5"><?= e($application->applicant_email ?: $application->email) ?></p></div></div></td>
                  <td class="py-4 px-3 font-semibold text-slate-700"><?= e($application->job_title) ?></td>
                  <td class="py-4 px-3 text-slate-600"><?= e($application->candidate_title ?: 'Ứng viên') ?><?= $application->city ? ' · '.e($application->city) : '' ?></td>
                  <td class="py-4 px-3 text-slate-500"><?= e(\Illuminate\Support\Carbon::parse($application->applied_at)->format('d/m/Y')) ?></td>
                  <td class="py-4 px-3"><span class="status-label inline-flex rounded-full bg-slate-100 border border-slate-200 px-2.5 py-1 text-[10px] font-semibold text-slate-700"><?= e($statusLabel) ?></span></td>
                  <td class="py-4 px-5 text-right">
                    <div class="flex items-center justify-end gap-2">
                      <a href="<?= e(route('employer.page', ['page' => 'application-detail', 'id' => $application->id])) ?>" class="rounded bg-slate-100 px-2 py-1 font-semibold text-slate-700 hover:bg-slate-200">Chi tiết</a>
                      <?php if ($application->status === 'interview'): ?>
                        <a href="<?= e(route('employer.page', ['page' => 'application-detail', 'id' => $application->id])) ?>" class="rounded bg-indigo-50 px-2 py-1 font-semibold text-indigo-700 hover:bg-indigo-100">Lịch phỏng vấn</a>
                      <?php else: ?>
                        <form action="<?= e(route('employer.applications.update', $application->id)) ?>" method="POST" class="flex justify-end gap-1">
                          <?= csrf_field() ?><?= method_field('PATCH') ?>
                          <select name="status" aria-label="Trạng thái hồ sơ" class="rounded border border-slate-200 px-2 py-1">
                            <?php foreach (['reviewing' => 'Đã xem', 'accepted' => 'Tuyển', 'rejected' => 'Từ chối'] as $value => $label): ?><option value="<?= e($value) ?>" <?= $application->status === $value ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                          </select>
                          <button class="rounded bg-blue-600 px-2 py-1 text-white font-semibold">Lưu</button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (false): ?>
              <tr data-name="Trần Đình Hoàng" data-job="Senior Fullstack Developer" data-status="pending">
                <td class="py-4 px-5"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center">TH</span><div><p class="font-bold text-slate-900">Trần Đình Hoàng</p><p class="text-[10px] text-slate-400 mt-0.5">hoang.tran@example.com</p></div></div></td>
                <td class="py-4 px-3 font-semibold text-slate-700">Senior Fullstack Developer</td>
                <td class="py-4 px-3 text-slate-600">5+ năm • React, Node.js</td>
                <td class="py-4 px-3 text-slate-500">30/10/2026</td>
                <td class="py-4 px-3"><span class="status-label inline-flex rounded-full bg-amber-50 border border-amber-200 px-2.5 py-1 text-[10px] font-semibold text-amber-700">Chờ xét duyệt</span></td>
                <td class="py-4 px-5"><div class="flex justify-end gap-1"><button type="button" data-action="view" class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100 hover:text-blue-600" title="Xem hồ sơ"><span class="material-symbols-outlined text-[18px]">visibility</span></button><button type="button" data-action="reviewed" class="rounded-md p-1.5 text-blue-600 hover:bg-blue-50" title="Đánh dấu đã xem"><span class="material-symbols-outlined text-[18px]">task_alt</span></button><button type="button" data-action="interview" class="rounded-md p-1.5 text-indigo-600 hover:bg-indigo-50" title="Mời phỏng vấn"><span class="material-symbols-outlined text-[18px]">event</span></button></div></td>
              </tr>
              <tr data-name="Nguyễn Thị Minh Anh" data-job="Senior Fullstack Developer" data-status="pending">
                <td class="py-4 px-5"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-rose-100 text-rose-700 font-bold flex items-center justify-center">MA</span><div><p class="font-bold text-slate-900">Nguyễn Thị Minh Anh</p><p class="text-[10px] text-slate-400 mt-0.5">minhanh.nguyen@example.com</p></div></div></td>
                <td class="py-4 px-3 font-semibold text-slate-700">Senior Fullstack Developer</td>
                <td class="py-4 px-3 text-slate-600">4 năm • React, TypeScript</td>
                <td class="py-4 px-3 text-slate-500">29/10/2026</td>
                <td class="py-4 px-3"><span class="status-label inline-flex rounded-full bg-amber-50 border border-amber-200 px-2.5 py-1 text-[10px] font-semibold text-amber-700">Chờ xét duyệt</span></td>
                <td class="py-4 px-5"><div class="flex justify-end gap-1"><button type="button" data-action="view" class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100 hover:text-blue-600" title="Xem hồ sơ"><span class="material-symbols-outlined text-[18px]">visibility</span></button><button type="button" data-action="reviewed" class="rounded-md p-1.5 text-blue-600 hover:bg-blue-50" title="Đánh dấu đã xem"><span class="material-symbols-outlined text-[18px]">task_alt</span></button><button type="button" data-action="interview" class="rounded-md p-1.5 text-indigo-600 hover:bg-indigo-50" title="Mời phỏng vấn"><span class="material-symbols-outlined text-[18px]">event</span></button></div></td>
              </tr>
              <tr data-name="Lê Quốc Bảo" data-job="PHP Backend Developer" data-status="reviewed">
                <td class="py-4 px-5"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-violet-100 text-violet-700 font-bold flex items-center justify-center">QB</span><div><p class="font-bold text-slate-900">Lê Quốc Bảo</p><p class="text-[10px] text-slate-400 mt-0.5">bao.le@example.com</p></div></div></td>
                <td class="py-4 px-3 font-semibold text-slate-700">PHP Backend Developer</td>
                <td class="py-4 px-3 text-slate-600">3 năm • Laravel, MySQL</td>
                <td class="py-4 px-3 text-slate-500">28/10/2026</td>
                <td class="py-4 px-3"><span class="status-label inline-flex rounded-full bg-blue-50 border border-blue-200 px-2.5 py-1 text-[10px] font-semibold text-blue-700">Đã xem hồ sơ</span></td>
                <td class="py-4 px-5"><div class="flex justify-end gap-1"><button type="button" data-action="view" class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100 hover:text-blue-600" title="Xem hồ sơ"><span class="material-symbols-outlined text-[18px]">visibility</span></button><button type="button" data-action="interview" class="rounded-md p-1.5 text-indigo-600 hover:bg-indigo-50" title="Mời phỏng vấn"><span class="material-symbols-outlined text-[18px]">event</span></button><button type="button" data-action="reject" class="rounded-md p-1.5 text-rose-600 hover:bg-rose-50" title="Từ chối hồ sơ"><span class="material-symbols-outlined text-[18px]">person_off</span></button></div></td>
              </tr>
              <tr data-name="Phạm Gia Huy" data-job="Python AI Agent Developer" data-status="pending">
                <td class="py-4 px-5"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center">GH</span><div><p class="font-bold text-slate-900">Phạm Gia Huy</p><p class="text-[10px] text-slate-400 mt-0.5">huy.pham@example.com</p></div></div></td>
                <td class="py-4 px-3 font-semibold text-slate-700">Python AI Agent Developer</td>
                <td class="py-4 px-3 text-slate-600">2 năm • Python, LLM</td>
                <td class="py-4 px-3 text-slate-500">27/10/2026</td>
                <td class="py-4 px-3"><span class="status-label inline-flex rounded-full bg-amber-50 border border-amber-200 px-2.5 py-1 text-[10px] font-semibold text-amber-700">Chờ xét duyệt</span></td>
                <td class="py-4 px-5"><div class="flex justify-end gap-1"><button type="button" data-action="view" class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100 hover:text-blue-600" title="Xem hồ sơ"><span class="material-symbols-outlined text-[18px]">visibility</span></button><button type="button" data-action="reviewed" class="rounded-md p-1.5 text-blue-600 hover:bg-blue-50" title="Đánh dấu đã xem"><span class="material-symbols-outlined text-[18px]">task_alt</span></button><button type="button" data-action="interview" class="rounded-md p-1.5 text-indigo-600 hover:bg-indigo-50" title="Mời phỏng vấn"><span class="material-symbols-outlined text-[18px]">event</span></button></div></td>
              </tr>
              <tr data-name="Võ Ngọc Linh" data-job="Senior Fullstack Developer" data-status="interview">
                <td class="py-4 px-5"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 font-bold flex items-center justify-center">NL</span><div><p class="font-bold text-slate-900">Võ Ngọc Linh</p><p class="text-[10px] text-slate-400 mt-0.5">linh.vo@example.com</p></div></div></td>
                <td class="py-4 px-3 font-semibold text-slate-700">Senior Fullstack Developer</td>
                <td class="py-4 px-3 text-slate-600">6 năm • React, Node.js</td>
                <td class="py-4 px-3 text-slate-500">25/10/2026</td>
                <td class="py-4 px-3"><span class="status-label inline-flex rounded-full bg-indigo-50 border border-indigo-200 px-2.5 py-1 text-[10px] font-semibold text-indigo-700">Đang phỏng vấn</span></td>
                <td class="py-4 px-5"><div class="flex justify-end gap-1"><button type="button" data-action="view" class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100 hover:text-blue-600" title="Xem hồ sơ"><span class="material-symbols-outlined text-[18px]">visibility</span></button><button type="button" data-action="hire" class="rounded-md p-1.5 text-emerald-600 hover:bg-emerald-50" title="Đánh dấu trúng tuyển"><span class="material-symbols-outlined text-[18px]">verified</span></button><button type="button" data-action="reject" class="rounded-md p-1.5 text-rose-600 hover:bg-rose-50" title="Từ chối hồ sơ"><span class="material-symbols-outlined text-[18px]">person_off</span></button></div></td>
              </tr>
              <tr data-name="Đặng Minh Khoa" data-job="PHP Backend Developer" data-status="hired">
                <td class="py-4 px-5"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-cyan-100 text-cyan-700 font-bold flex items-center justify-center">MK</span><div><p class="font-bold text-slate-900">Đặng Minh Khoa</p><p class="text-[10px] text-slate-400 mt-0.5">khoa.dang@example.com</p></div></div></td>
                <td class="py-4 px-3 font-semibold text-slate-700">PHP Backend Developer</td>
                <td class="py-4 px-3 text-slate-600">5 năm • PHP, Laravel</td>
                <td class="py-4 px-3 text-slate-500">23/10/2026</td>
                <td class="py-4 px-3"><span class="status-label inline-flex rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">Đã tuyển</span></td>
                <td class="py-4 px-5"><div class="flex justify-end gap-1"><button type="button" data-action="view" class="rounded-md p-1.5 text-slate-500 hover:bg-slate-100 hover:text-blue-600" title="Xem hồ sơ"><span class="material-symbols-outlined text-[18px]">visibility</span></button></div></td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div id="empty-results" class="hidden p-10 text-center text-sm text-slate-500">Không tìm thấy hồ sơ phù hợp.</div>
        <div class="px-5 py-3 border-t border-slate-100 text-[11px] text-slate-400">Hồ sơ và trạng thái ứng tuyển được lưu trong cơ sở dữ liệu.</div>
      </section>
    </main>
  </div>

  <script>
    const applicantList = document.getElementById("applicant-list");
    const searchInput = document.getElementById("search-applicants");
    const jobFilter = document.getElementById("job-filter");
    const emptyResults = document.getElementById("empty-results");
    let activeStatus = "";

    function filterApplicants() {
      const query = searchInput.value.trim().toLocaleLowerCase("vi");
      const selectedJob = jobFilter.value;
      let visible = 0;
      applicantList.querySelectorAll("tr").forEach(row => {
        const matchesQuery = `${row.dataset.name} ${row.dataset.jobTitle}`.toLocaleLowerCase("vi").includes(query);
        const matchesJob = !selectedJob || row.dataset.job === selectedJob;
        const matchesStatus = !activeStatus || row.dataset.status === activeStatus;
        row.hidden = !(matchesQuery && matchesJob && matchesStatus);
        if (!row.hidden) visible += 1;
      });
      emptyResults.classList.toggle("hidden", visible !== 0);
    }

    document.getElementById("status-filters").addEventListener("click", event => {
      const button = event.target.closest("button[data-status]");
      if (!button) return;
      activeStatus = button.dataset.status;
      document.querySelectorAll(".filter-button").forEach(item => {
        const selected = item === button;
        item.classList.toggle("bg-blue-600", selected);
        item.classList.toggle("text-white", selected);
        item.classList.toggle("font-semibold", selected);
        item.classList.toggle("font-medium", !selected);
        item.classList.toggle("text-slate-600", !selected);
      });
      filterApplicants();
    });

    searchInput.addEventListener("input", filterApplicants);
    jobFilter.addEventListener("change", filterApplicants);
    filterApplicants();
  </script>
</body>
</html>
