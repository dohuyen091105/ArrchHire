<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire -  Quản lý Ứng viên </title>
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

  <!-- SIDEBAR RECRUITER MENU -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <span>Nhà tuyển dụng</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Quy trình xử lý Ứng viên </span>
      </div>
      <?php include __DIR__ . '/header-user.php'; ?>
    </header>

    <!-- MAIN BODY -->
    <main class="p-8 space-y-6 max-w-7xl mx-auto w-full">
      
      <!-- BỘ LỌC VỊ TRÍ TUYỂN DỤNG -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
        <div class="flex items-center gap-3">
          <span class="font-bold text-slate-700">Chọn vị trí đang tuyển:</span>
          <select id="candidate-job-filter" class="bg-slate-50 border border-slate-200 font-bold text-blue-600 px-3 py-2 rounded-lg outline-none focus:border-blue-500 cursor-pointer">
            <option value="">Tất cả vị trí</option>
            <?php foreach ($jobs as $job): ?><option value="<?= e($job->id) ?>" <?= (string) $selectedJobId === (string) $job->id ? 'selected' : '' ?>><?= e($job->title) ?></option><?php endforeach; ?>
          </select>
        </div>

        <div class="flex items-center gap-2 text-slate-500">
          <span class="material-symbols-outlined text-[18px] text-emerald-600">sync</span>
          <span>Tự động đồng bộ</span>
        </div>
      </div>

      <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        <?php foreach ($applications as $application): ?>
          <?php $name = $application->applicant_name ?: $application->full_name; $label = match ($application->status) { 'pending' => 'Chờ xử lý', 'reviewing' => 'Đã xem', 'interview' => 'Phỏng vấn', 'accepted' => 'Trúng tuyển', 'rejected' => 'Từ chối', default => $application->status }; ?>
          <article class="candidate-card bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3" data-job="<?= e($application->job_id) ?>" data-status="<?= e($application->status === 'reviewing' ? 'reviewed' : $application->status) ?>">
            <div class="flex items-start justify-between gap-2"><div><h2 class="font-bold text-sm text-slate-900"><a href="<?= e(route('employer.page', ['page' => 'application-detail', 'id' => $application->id])) ?>" class="hover:text-blue-700"><?= e($name) ?></a></h2><p class="text-xs text-slate-500"><?= e($application->job_title) ?></p></div><span class="rounded-full bg-blue-50 px-2 py-1 text-[10px] font-semibold text-blue-700"><?= e($label) ?></span></div>
            <p class="text-xs text-slate-600"><?= e($application->candidate_title ?: 'Ứng viên') ?><?= $application->city ? ' · '.e($application->city) : '' ?></p>
            <p class="text-[11px] text-slate-400">Nộp: <?= e(\Illuminate\Support\Carbon::parse($application->applied_at)->format('d/m/Y H:i')) ?></p>
            <?php if ($application->status === 'interview'): ?>
              <a href="<?= e(route('employer.page', ['page' => 'application-detail', 'id' => $application->id])) ?>" class="block rounded bg-indigo-50 px-3 py-2 text-center text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Cập nhật lịch phỏng vấn</a>
            <?php else: ?>
              <form action="<?= e(route('employer.applications.update', $application->id)) ?>" method="POST" class="flex gap-2">
                <?= csrf_field() ?><?= method_field('PATCH') ?>
                <select name="status" class="min-w-0 flex-1 rounded border border-slate-200 px-2 py-1 text-xs">
                  <?php foreach (['reviewing' => 'Đã xem', 'accepted' => 'Trúng tuyển', 'rejected' => 'Từ chối'] as $value => $statusText): ?><option value="<?= e($value) ?>" <?= $application->status === $value ? 'selected' : '' ?>><?= e($statusText) ?></option><?php endforeach; ?>
                </select>
                <button class="rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white">Cập nhật</button>
              </form>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
        <?php if ($applications->isEmpty()): ?><p class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Chưa có ứng viên ứng tuyển vào các tin của bạn.</p><?php endif; ?>
      </section>

      <?php if (false): ?>
      <!-- KANBAN PIPELINE BOARD (5 CỘT TRẠNG THÁI THEO SRS UC13) -->
      <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-start min-h-[500px]">
        
        <!-- Cột 1: Chờ xử lý -->
        <div class="bg-slate-100 p-3 rounded-xl border border-slate-200 space-y-3">
          <div class="flex items-center justify-between pb-2 border-b border-slate-200">
            <span class="font-bold text-xs text-slate-700 uppercase tracking-wider flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-amber-500"></span> 1. Chờ xử lý
            </span>
            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">12</span>
          </div>

          <!-- Card -->
          <div onclick="openCandidateDetail('Trần Đình Hoàng')" class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm hover:shadow-md cursor-pointer transition-all space-y-2">
            <div class="font-bold text-slate-900 text-xs">Trần Đình Hoàng</div>
            <p class="text-[11px] text-slate-500">5+ năm KN • React, Node.js</p>
            <div class="flex items-center justify-between text-[10px] text-slate-400 pt-1 border-t border-slate-100">
              <span>Nộp: 15 phút trước</span>
              <span class="text-blue-600 font-semibold flex items-center gap-0.5"><span class="material-symbols-outlined text-[12px]">description</span> CV.pdf</span>
            </div>
          </div>
        </div>

        <!-- Cột 2: Đã xem hồ sơ -->
        <div class="bg-slate-100 p-3 rounded-xl border border-slate-200 space-y-3">
          <div class="flex items-center justify-between pb-2 border-b border-slate-200">
            <span class="font-bold text-xs text-slate-700 uppercase tracking-wider flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-blue-500"></span> 2. Đã xem
            </span>
            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold">6</span>
          </div>

          <!-- Card -->
          <div onclick="openCandidateDetail('Nguyễn Văn B')" class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm hover:shadow-md cursor-pointer transition-all space-y-2">
            <div class="font-bold text-slate-900 text-xs">Nguyễn Văn B</div>
            <p class="text-[11px] text-slate-500">3 năm KN • Java Spring Boot</p>
            <div class="flex items-center justify-between text-[10px] text-slate-400 pt-1 border-t border-slate-100">
              <span>Nộp: Hôm qua</span>
              <span class="text-blue-600 font-semibold flex items-center gap-0.5"><span class="material-symbols-outlined text-[12px]">description</span> CV.pdf</span>
            </div>
          </div>
        </div>

        <!-- Cột 3: Mời Phỏng vấn -->
        <div class="bg-slate-100 p-3 rounded-xl border border-slate-200 space-y-3">
          <div class="flex items-center justify-between pb-2 border-b border-slate-200">
            <span class="font-bold text-xs text-slate-700 uppercase tracking-wider flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-indigo-500"></span> 3. Phỏng vấn
            </span>
            <span class="px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-bold">4</span>
          </div>

          <!-- Card -->
          <div onclick="openCandidateDetail('Lê Thảo My')" class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm hover:shadow-md cursor-pointer transition-all space-y-2 border-l-4 border-l-indigo-500">
            <div class="font-bold text-slate-900 text-xs">Lê Thảo My</div>
            <p class="text-[11px] text-slate-500">PV: Hôm nay, 14:30</p>
            <div class="flex items-center justify-between text-[10px] text-indigo-600 font-semibold pt-1 border-t border-slate-100">
              <span>Google Meet</span>
              <span>Đã hẹn</span>
            </div>
          </div>
        </div>

        <!-- Cột 4: Trúng tuyển (Offer) -->
        <div class="bg-slate-100 p-3 rounded-xl border border-slate-200 space-y-3">
          <div class="flex items-center justify-between pb-2 border-b border-slate-200">
            <span class="font-bold text-xs text-slate-700 uppercase tracking-wider flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-emerald-500"></span> 4. Trúng tuyển
            </span>
            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">2</span>
          </div>

          <!-- Card -->
          <div onclick="openCandidateDetail('Phạm Minh C')" class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm hover:shadow-md cursor-pointer transition-all space-y-2 border-l-4 border-l-emerald-500">
            <div class="font-bold text-slate-900 text-xs">Phạm Minh C</div>
            <p class="text-[11px] text-slate-500">Senior Architect • $2,800</p>
            <div class="flex items-center justify-between text-[10px] text-emerald-600 font-semibold pt-1 border-t border-slate-100">
              <span>Đã nhận Offer</span>
            </div>
          </div>
        </div>

        <!-- Cột 5: Từ chối -->
        <div class="bg-slate-100 p-3 rounded-xl border border-slate-200 space-y-3">
          <div class="flex items-center justify-between pb-2 border-b border-slate-200">
            <span class="font-bold text-xs text-slate-700 uppercase tracking-wider flex items-center gap-1">
              <span class="w-2 h-2 rounded-full bg-rose-500"></span> 5. Từ chối
            </span>
            <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">0</span>
          </div>
          
          <div class="p-4 text-center text-slate-400 text-[11px] border border-dashed border-slate-300 rounded-lg">
            Chưa có hồ sơ từ chối
          </div>
        </div>

      </div>

      <?php endif; ?>
    </main>
  </div>

  <script>
    const candidateFilter = document.getElementById('candidate-job-filter');
    candidateFilter.addEventListener('change', () => {
      const selectedJob = candidateFilter.value;
      document.querySelectorAll('.candidate-card').forEach(card => {
        card.hidden = selectedJob !== '' && card.dataset.job !== selectedJob;
      });
    });
  </script>
</body>
</html>