<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Quản lý Tin Tuyển Dụng (UC12)</title>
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

  <!-- SIDEBAR NHÀ TUYỂN DỤNG -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <span>Nhà tuyển dụng</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Quản lý tin tuyển dụng</span>
      </div>

      <div class="flex items-center gap-3">
      <a href="post-job.php" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition-all shadow-sm">
        <span class="material-symbols-outlined text-[18px]">add_circle</span>
        <span>Đăng tin tuyển dụng mới</span>
      </a>
      <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="p-8 space-y-6 max-w-7xl mx-auto w-full">
      
      <!-- BỘ LỌC VÀ DANH SÁCH -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="relative w-full md:w-80">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
          <input id="search-input" onkeyup="filterJobs()" type="text" placeholder="Tìm theo tiêu đề tin..." class="w-full bg-slate-50 text-xs pl-9 pr-4 py-2 rounded-lg border border-slate-200 outline-none focus:border-blue-500 focus:bg-white"/>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto w-full md:w-auto">
          <button type="button" data-filter="ALL" class="status-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white shrink-0">Tất cả (<?= e($jobs->count()) ?>)</button>
          <button type="button" data-filter="OPEN" class="status-tab px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 shrink-0">Đang mở (<?= e($jobs->where('status', 'approved')->count()) ?>)</button>
          <button type="button" data-filter="PENDING" class="status-tab px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 shrink-0">Chờ duyệt (<?= e($jobs->whereIn('status', ['pending', 'reviewing'])->count()) ?>)</button>
          <button type="button" data-filter="EXPIRED" class="status-tab px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 shrink-0">Hết hạn (<?= e($jobs->filter(fn ($job) => $job->deadline && $job->deadline < today()->toDateString())->count()) ?>)</button>
        </div>
      </div>

      <!-- BẢNG DANH SÁCH TIN TUYỂN DỤNG -->
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-sm">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                <th class="py-3.5 px-4">Tiêu đề vị trí & Ngành nghề</th>
                <th class="py-3.5 px-3">Mức lương & Hình thức</th>
                <th class="py-3.5 px-3">Hạn ứng tuyển</th>
                <th class="py-3.5 px-3">Hồ sơ đã nộp</th>
                <th class="py-3.5 px-3">Trạng thái duyệt</th>
                <th class="py-3.5 px-4 text-right">Thao tác</th>
              </tr>
            </thead>
            <tbody id="job-table-body" class="divide-y divide-slate-100 text-slate-700">
              <?php foreach ($jobs as $job): ?>
                <?php
                  $jobStatusLabel = match ($job->status) { 'approved' => 'Đã duyệt', 'pending', 'reviewing' => 'Chờ Admin duyệt', 'rejected' => 'Bị từ chối', 'paused' => 'Đã tạm dừng', 'closed' => 'Đã đóng', default => $job->status };
                  $salaryLabel = $job->salary_min || $job->salary_max ? number_format((float) $job->salary_min, 0, ',', '.').' - '.number_format((float) $job->salary_max, 0, ',', '.').' VNĐ' : 'Thỏa thuận';
                  $jobFilterStatus = $job->deadline && $job->deadline < today()->toDateString() ? 'EXPIRED' : (in_array($job->status, ['pending', 'reviewing'], true) ? 'PENDING' : ($job->status === 'approved' ? 'OPEN' : strtoupper($job->status)));
                ?>
                <tr class="job-row hover:bg-slate-50 transition-colors" data-status="<?= e($jobFilterStatus) ?>" data-title="<?= e(mb_strtolower($job->title)) ?>">
                  <td class="py-3.5 px-4"><a href="<?= e(route('employer.page', ['page' => 'job-detail', 'id' => $job->id])) ?>" class="block font-bold text-slate-900 text-xs hover:text-blue-700"><?= e($job->title) ?></a><span class="text-[11px] text-slate-400">Ngành: <?= e($job->category_name ?: 'Chưa phân loại') ?> • <?= e($job->location) ?></span></td>
                  <td class="py-3.5 px-3 font-bold text-slate-900 text-xs"><?= e($salaryLabel) ?><span class="block text-[10px] font-normal text-slate-400"><?= e($job->employment_type) ?></span></td>
                  <td class="py-3.5 px-3 text-xs"><?= $job->deadline ? e(\Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y')) : '—' ?></td>
                  <td class="py-3.5 px-3"><a href="<?= e(route('employer.page', ['page' => 'review-applications', 'job_id' => $job->id])) ?>" class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-bold text-xs border border-blue-200"><?= e($job->applications_count) ?> CV · Xét hồ sơ</a></td>
                  <td class="py-3.5 px-3"><span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700"><?= e($jobStatusLabel) ?></span></td>
                  <td class="py-3.5 px-4 text-right whitespace-nowrap">
                    <a href="post-job.php?edit=<?= e($job->id) ?>" class="p-1.5 text-slate-500 hover:text-blue-600 rounded-lg" title="Sửa tin"><span class="material-symbols-outlined text-[18px]">edit</span></a>
                    <?php if ($job->status === 'approved' || $job->status === 'paused'): ?><form action="<?= e(route('employer.jobs.status', $job->id)) ?>" method="POST" class="inline"><?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="<?= e($job->status === 'approved' ? 'paused' : 'approved') ?>"><button class="p-1.5 text-slate-500 hover:text-rose-600 rounded-lg" title="<?= $job->status === 'approved' ? 'Tạm dừng' : 'Mở lại' ?>"><span class="material-symbols-outlined text-[18px]"><?= $job->status === 'approved' ? 'pause_circle' : 'play_circle' ?></span></button></form><?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (false): ?>
              <!-- Row 1 -->
              <tr class="job-row hover:bg-slate-50 transition-colors" data-status="OPEN">
                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-900 text-xs hover:text-blue-600 cursor-pointer" onclick="openModal('job-modal')">Senior Fullstack Developer (Node.js/React)</div>
                  <span class="text-[11px] text-slate-400">Ngành: Backend & Web • Hà Nội</span>
                </td>
                <td class="py-3.5 px-3 font-bold text-slate-900 text-xs">$2,000 - $3,200 <span class="block text-[10px] font-normal text-slate-400">Toàn thời gian</span></td>
                <td class="py-3.5 px-3 text-xs">15/11/2026</td>
                <td class="py-3.5 px-3"><a href="review-applications.php" class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-bold text-xs border border-blue-200 hover:bg-blue-100">24 CV · Xét hồ sơ</a></td>
                <td class="py-3.5 px-3">
                  <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Đã duyệt (Đang mở)</span>
                </td>
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  <button onclick="openModal('job-modal')" class="p-1.5 text-slate-500 hover:text-blue-600 rounded-lg" title="Sửa tin"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                  <button onclick="alert('Đã tạm dừng tin')" class="p-1.5 text-slate-500 hover:text-rose-600 rounded-lg" title="Tạm dừng"><span class="material-symbols-outlined text-[18px]">pause_circle</span></button>
                </td>
              </tr>

              <!-- Row 2 -->
              <tr class="job-row hover:bg-slate-50 transition-colors" data-status="PENDING">
                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-900 text-xs hover:text-blue-600 cursor-pointer" onclick="openModal('job-modal')">Python AI Agent Developer</div>
                  <span class="text-[11px] text-slate-400">Ngành: AI / Data Science • Hybrid</span>
                </td>
                <td class="py-3.5 px-3 font-bold text-blue-600 text-xs">60 - 95 Triệu VNĐ <span class="block text-[10px] font-normal text-slate-400">Toàn thời gian</span></td>
                <td class="py-3.5 px-3 text-xs">30/11/2026</td>
                <td class="py-3.5 px-3"><span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 font-bold text-xs">0 CV</span></td>
                <td class="py-3.5 px-3">
                  <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Chờ Admin duyệt</span>
                </td>
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  <button onclick="openModal('job-modal')" class="p-1.5 text-slate-500 hover:text-blue-600 rounded-lg" title="Sửa tin"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                </td>
              </tr>

              <?php endif; ?>
            </tbody>
          </table>
          <p id="empty-jobs" class="<?= $jobs->isEmpty() ? '' : 'hidden' ?> py-8 text-center text-sm text-slate-500"><?= $jobs->isEmpty() ? 'Bạn chưa có tin tuyển dụng nào.' : 'Không tìm thấy tin phù hợp.' ?></p>
        </div>
      </div>

    </main>
  </div>

  <!-- MODAL ĐĂNG / SỬA TIN TUYỂN DỤNG ĐẦY ĐỦ TRƯỜNG THEO SRS -->
  <div id="job-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
      <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
        <h3 class="font-bold text-sm flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-400">post_add</span>
          Tạo / Chỉnh sửa Tin Tuyển Dụng (UC12)
        </h3>
        <button onclick="closeModal('job-modal')" class="text-slate-400 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form action="<?= e(route('employer.jobs.store')) ?>" method="POST" class="p-6 overflow-y-auto space-y-4 text-xs">
        <?= csrf_field() ?>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Tiêu đề tin tuyển dụng <span class="text-rose-500">*</span></label>
          <input type="text" required placeholder="VD: Senior Golang Backend Architect" class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Ngành nghề <span class="text-rose-500">*</span></label>
            <select class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white cursor-pointer">
              <option>Backend Development</option>
              <option>Frontend / Mobile</option>
              <option>AI / Data Science</option>
              <option>DevOps & Cloud</option>
            </select>
          </div>

          <div>
            <label class="block font-semibold text-slate-700 mb-1">Hình thức làm việc <span class="text-rose-500">*</span></label>
            <select class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white cursor-pointer">
              <option>Toàn thời gian (Full-time)</option>
              <option>Hybrid (Linh hoạt)</option>
              <option>Remote 100%</option>
              <option>Bán thời gian (Part-time)</option>
            </select>
          </div>

          <div>
            <label class="block font-semibold text-slate-700 mb-1">Địa điểm làm việc <span class="text-rose-500">*</span></label>
            <input type="text" required placeholder="VD: Hà Nội, Cầu Giấy" class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Mức lương công bố <span class="text-rose-500">*</span></label>
            <input type="text" required placeholder="VD: $2,000 - $3,500 hoặc 20 - 35 Triệu VNĐ" class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
          </div>

          <div>
            <label class="block font-semibold text-slate-700 mb-1">Hạn nhận hồ sơ (Deadline) <span class="text-rose-500">*</span></label>
            <input type="date" required class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white cursor-pointer"/>
          </div>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Mô tả công việc (Job Description) <span class="text-rose-500">*</span></label>
          <textarea rows="3" required placeholder="Mô tả các nhiệm vụ và trách nhiệm chính..." class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"></textarea>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Yêu cầu đối với ứng viên <span class="text-rose-500">*</span></label>
          <textarea rows="3" required placeholder="Kinh nghiệm, kỹ năng chuyên môn, ngoại ngữ..." class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"></textarea>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Quyền lợi được hưởng</label>
          <textarea rows="2" placeholder="Lương tháng 13, bảo hiểm sức khỏe, du lịch hàng năm..." class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"></textarea>
        </div>

        <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
          <button type="button" onclick="closeModal('job-modal')" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold">Hủy</button>
          <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-sm">Gửi tin chờ Admin duyệt</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    let activeJobFilter = 'ALL';
    document.querySelectorAll('.status-tab').forEach(button => button.addEventListener('click', () => {
      activeJobFilter = button.dataset.filter;
      document.querySelectorAll('.status-tab').forEach(tab => {
        const selected = tab === button;
        tab.classList.toggle('bg-blue-600', selected);
        tab.classList.toggle('text-white', selected);
        tab.classList.toggle('font-semibold', selected);
        tab.classList.toggle('text-slate-600', !selected);
        tab.classList.toggle('font-medium', !selected);
      });
      filterJobs();
    }));
    function filterJobs() {
      const q = document.getElementById('search-input').value.trim().toLocaleLowerCase('vi');
      let visible = 0;
      document.querySelectorAll('.job-row').forEach(row => {
        const matches = row.dataset.title.includes(q) && (activeJobFilter === 'ALL' || row.dataset.status === activeJobFilter);
        row.hidden = !matches;
        if (matches) visible++;
      });
      document.getElementById('empty-jobs').classList.toggle('hidden', visible > 0);
    }
    document.getElementById('search-input').addEventListener('input', filterJobs);
    filterJobs();
  </script>
</body>
</html>