<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Kiểm duyệt & Phê duyệt Tin Tuyển Dụng</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
      <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Be Vietnam Pro', 'sans-serif'],
          },
          colors: {
            brand: {
              50: '#eff6ff',
              100: '#dbeafe',
              500: '#2563eb',
              600: '#1d4ed8',
              700: '#1e40af',
              900: '#0f172a',
            }
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    ::-webkit-scrollbar-track { background: transparent; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

  <!-- SIDEBAR NAVIGATION -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <span>Kiểm duyệt</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Tin tuyển dụng</span>
      </div>

      <div class="flex items-center gap-4">
        <a href="notifications.php" aria-label="Mở thông báo" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <?php if ($unreadNotifications > 0): ?><span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white"><?= e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?></span><?php endif; ?>
        </a>

        <div class="h-6 w-px bg-slate-200"></div>

        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="p-8 space-y-6 max-w-7xl mx-auto w-full">
      
      <!-- TIÊU ĐỀ TRANG & THAO TÁC NHANH -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Kiểm duyệt tin tuyển dụng</h1>
          <p class="text-sm text-slate-500 mt-1">Thẩm định chất lượng nội dung, khung lương minh bạch và yêu cầu kỹ thuật trước khi phát hành.</p>
        </div>

        <div class="flex items-center gap-3">
          <button onclick="showRules()" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-all shadow-sm">
            <span class="material-symbols-outlined text-[18px]">rule</span>
            <span>Quy chế duyệt tin</span>
          </button>
          
        </div>
      </div>

      <!-- THỐNG KÊ KPI KIỂM DUYỆT -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Chờ kiểm duyệt</span>
            <div class="text-2xl font-bold text-slate-900 mt-1"><?= e($moderationStats['pending']) ?></div>
            <div class="text-xs text-slate-500 mt-1">Tin đang chờ xử lý</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">pending_actions</span>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Đã duyệt</span>
            <div class="text-2xl font-bold text-emerald-600 mt-1"><?= e($moderationStats['approved']) ?></div>
            <div class="text-xs text-emerald-600 font-medium mt-1">Tổng tin đã được phê duyệt</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">task_alt</span>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Cần chỉnh sửa</span>
            <div class="text-2xl font-bold text-amber-600 mt-1"><?= e($moderationStats['needs_revision']) ?></div>
            <div class="text-xs text-amber-600 font-medium mt-1">Đã gửi yêu cầu cập nhật</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">edit_note</span>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Từ chối / Vi phạm</span>
            <div class="text-2xl font-bold text-rose-600 mt-1"><?= e($moderationStats['rejected']) ?></div>
            <div class="text-xs text-rose-500 font-medium mt-1">Tổng tin đã bị từ chối</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">gavel</span>
          </div>
        </div>
      </div>

      <!-- BỘ LỌC VÀ BẢNG ĐIỀU KHIỂN -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-4">
        <!-- Tab Trạng Thái & Ô Tìm Kiếm -->
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
          <div class="relative flex-1 max-w-md">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
            <input id="job-search-input" onkeyup="filterTable()" type="text" placeholder="Tìm tên vị trí, công ty, tech stack..." class="w-full bg-slate-50 text-slate-800 text-sm pl-10 pr-4 py-2 rounded-lg border border-slate-200 outline-none focus:border-blue-500 focus:bg-white transition-all"/>
          </div>

          <div class="flex items-center gap-1 overflow-x-auto pb-1 lg:pb-0">
            <button onclick="filterByStatus('PENDING', this)" class="status-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white transition-all shrink-0">Chờ duyệt (<?= e($moderationStats['pending']) ?>)</button>
            <button onclick="filterByStatus('APPROVED', this)" class="status-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Đã duyệt (<?= e($moderationStats['approved']) ?>)</button>
            <button onclick="filterByStatus('REVISION', this)" class="status-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Cần chỉnh sửa (<?= e($moderationStats['needs_revision']) ?>)</button>
            <button onclick="filterByStatus('REJECTED', this)" class="status-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Từ chối (<?= e($moderationStats['rejected']) ?>)</button>
          </div>
        </div>

        <!-- Bộ Lọc Phụ & Thao Tác Hàng Loạt -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
          <div class="flex flex-wrap items-center gap-3">
            <span class="text-slate-400 font-medium">Lọc chuyên sâu:</span>
            <select id="category-select" onchange="filterTable()" class="bg-slate-50 border border-slate-200 text-slate-700 font-semibold px-2.5 py-1.5 rounded-md outline-none focus:border-blue-500 cursor-pointer">
              <option value="ALL">Tất cả danh mục</option>
              <option value="UNCATEGORIZED">Chưa phân loại</option>
              <?php foreach ($moderationCategories as $category): ?><option value="<?= e($category->id) ?>"><?= e($category->name) ?></option><?php endforeach; ?>
            </select>
          </div>

          <!-- Bulk Action Bar -->
          <div id="bulk-action-bar" class="hidden items-center gap-2 bg-blue-50 px-3 py-1 rounded-lg border border-blue-200">
            <span class="font-semibold text-blue-700"><span id="selected-count">0</span> đã chọn</span>
            <button onclick="handleBulkApprove()" class="inline-flex items-center gap-1.5 rounded-full bg-blue-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700"><span class="material-symbols-outlined text-base">check_circle</span>Duyệt đã chọn</button>
            <button onclick="handleBulkReject()" class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-white px-4 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50"><span class="material-symbols-outlined text-base">cancel</span>Từ chối</button>
            <button onclick="clearBulkSelection()" aria-label="Bỏ chọn" title="Bỏ chọn" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-white hover:text-slate-800"><span class="material-symbols-outlined text-lg">close</span></button>
          </div>
        </div>
      </div>

      <!-- BẢNG DANH SÁCH TIN TUYỂN DỤNG -->
      <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 class="text-sm font-bold text-slate-900">Danh sách tin tuyển dụng</h2>
            <p class="mt-1 text-xs text-slate-500">Chọn quyết định và lưu trực tiếp tại từng dòng.</p>
          </div>
          <span class="text-xs font-medium text-slate-500"><span id="visible-job-count"><?= e($jobs->count()) ?></span> / <?= e($jobs->count()) ?> tin</span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full min-w-[1050px] table-fixed border-collapse text-left text-sm">
            <colgroup>
              <col class="w-12"/>
              <col class="w-[28%]"/>
              <col class="w-[19%]"/>
              <col class="w-[17%]"/>
              <col class="w-[13%]"/>
              <col class="w-[23%]"/>
            </colgroup>
            <thead class="bg-slate-50">
              <tr class="border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <th class="px-4 py-3.5 text-center">
                  <input id="select-all-checkbox" aria-label="Chọn tất cả tin" onchange="toggleSelectAll(this)" type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </th>
                <th class="px-4 py-3.5">Vị trí tuyển dụng</th>
                <th class="px-4 py-3.5">Doanh nghiệp</th>
                <th class="px-4 py-3.5">Mức lương</th>
                <th class="px-4 py-3.5">Trạng thái</th>
                <th class="px-4 py-3.5">Quyết định</th>
              </tr>
            </thead>
            <tbody id="job-table-body" class="divide-y divide-slate-100 text-slate-700">
              <?php foreach ($jobs as $job): ?>
                <?php
                  $salaryMin = $job->salary_min !== null ? number_format((float) $job->salary_min, 0, ',', '.') : null;
                  $salaryMax = $job->salary_max !== null ? number_format((float) $job->salary_max, 0, ',', '.') : null;
                  $salaryText = $salaryMin !== null && $salaryMax !== null
                      ? $salaryMin.' - '.$salaryMax.' VNĐ'
                      : ($salaryMin !== null ? 'Từ '.$salaryMin.' VNĐ' : ($salaryMax !== null ? 'Tối đa '.$salaryMax.' VNĐ' : 'Thỏa thuận'));
                ?>
                <?php $moderationStatus = match ($job->status) { 'pending', 'reviewing' => 'PENDING', 'approved' => 'APPROVED', 'needs_revision' => 'REVISION', 'rejected' => 'REJECTED', default => strtoupper($job->status) }; ?>
                <?php $moderationStatusLabel = match ($job->status) { 'pending' => 'Chờ duyệt', 'reviewing' => 'Đang xem xét', 'approved' => 'Đã duyệt', 'needs_revision' => 'Cần chỉnh sửa', 'rejected' => 'Từ chối', default => $job->status }; ?>
                <tr class="hover:bg-slate-50 transition-colors job-row" data-job-id="<?= e($job->id) ?>" data-status="<?= e($moderationStatus) ?>" data-category="<?= e($job->category_id ?: 'UNCATEGORIZED') ?>">
                  <td class="px-4 py-4 text-center"><input aria-label="Chọn tin <?= e($job->title) ?>" onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500"/></td>
                  <td class="overflow-hidden px-4 py-4">
                    <a href="<?= e(route('admin.page', ['page' => 'job-detail', 'id' => $job->id])) ?>" class="block truncate font-semibold leading-5 text-slate-900 hover:text-blue-700" title="<?= e($job->title) ?>"><?= e($job->title) ?></a>
                    <p class="mt-1 truncate text-xs text-slate-500"><?= e($job->location ?: 'Chưa cập nhật địa điểm') ?></p>
                    <p class="mt-1 text-[11px] text-slate-400">Hạn ứng tuyển: <?= $job->deadline ? e(\Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y')) : 'Chưa đặt hạn' ?></p>
                  </td>
                  <td class="overflow-hidden px-4 py-4">
                    <p class="truncate font-medium text-slate-800" title="<?= e($job->company_name) ?>"><?= e($job->company_name) ?></p>
                    <p class="mt-1 truncate text-xs text-slate-400"><?= e($job->category_name ?: 'Chưa phân loại') ?></p>
                  </td>
                  <td class="px-4 py-4"><span class="block break-words text-xs font-semibold leading-5 text-slate-700"><?= e($salaryText) ?></span></td>
                  <td class="px-4 py-4"><span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1.5 text-xs font-semibold <?= $job->status === 'approved' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200' : (in_array($job->status, ['rejected'], true) ? 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200' : (in_array($job->status, ['needs_revision'], true) ? 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200' : 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200')) ?>"><span class="h-1.5 w-1.5 rounded-full <?= $job->status === 'approved' ? 'bg-emerald-500' : (in_array($job->status, ['rejected'], true) ? 'bg-rose-500' : (in_array($job->status, ['needs_revision'], true) ? 'bg-amber-500' : 'bg-blue-500')) ?>"></span><?= e($moderationStatusLabel) ?></span></td>
                  <td class="px-4 py-3.5">
                    <form action="<?= e(route('admin.jobs.moderate', $job->id)) ?>" method="POST" class="grid grid-cols-[minmax(0,1fr)_2.5rem] gap-2">
                      <?= csrf_field() ?><?= method_field('PATCH') ?>
                      <select name="status" aria-label="Chọn quyết định cho <?= e($job->title) ?>" required class="admin-action-select col-span-2 w-full">
                        <option value="" selected disabled>Chọn quyết định...</option>
                        <option value="approved">Duyệt tin</option>
                        <option value="needs_revision">Yêu cầu chỉnh sửa</option>
                        <option value="rejected">Từ chối tin</option>
                      </select>
                      <input name="feedback" maxlength="2000" aria-label="Ghi chú phản hồi" placeholder="Thêm ghi chú (không bắt buộc)" class="admin-action-input w-full"/>
                      <button type="submit" title="Lưu quyết định" aria-label="Lưu quyết định cho <?= e($job->title) ?>" class="admin-action-icon admin-action-icon--success" >
                        <span class="material-symbols-outlined text-[20px]">check</span>
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr id="job-empty-state" class="<?= $jobs->isEmpty() ? '' : 'hidden' ?>"><td colspan="6" class="px-4 py-12 text-center"><span class="material-symbols-outlined text-3xl text-slate-300">search_off</span><p class="mt-2 text-sm font-medium text-slate-700"><?= $jobs->isEmpty() ? 'Chưa có tin tuyển dụng để kiểm duyệt.' : 'Không tìm thấy tin phù hợp.' ?></p><p class="mt-1 text-xs text-slate-500">Thử đổi trạng thái hoặc từ khóa tìm kiếm.</p></td></tr>
              <?php if (false): ?>
              <!-- Row 1: VIP Job -->
              <tr class="hover:bg-slate-50 transition-colors job-row" data-status="PENDING" data-specialty="backend" data-salary="USD">
                <td class="py-3.5 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                      <span onclick="openJobModal('JOB-8841', 'Principal Golang Backend Architect', 'VinaFintech Solution JSC', '$3,200 - $4,800')" class="font-bold text-slate-900 hover:text-blue-600 cursor-pointer transition-colors">Principal Golang Backend Architect</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                      <span class="px-2 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-600">Golang</span>
                      <span class="px-2 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-600">gRPC</span>
                      <span class="px-2 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-600">Kubernetes</span>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <span class="font-semibold text-slate-900">VinaFintech Solution JSC</span>
                    <span class="text-xs text-blue-600 flex items-center gap-1 mt-0.5"><span class="material-symbols-outlined text-[14px]">verified</span> Đã xác minh</span>
                  </div>
                </td>
                <td class="py-3.5 px-3 font-bold text-slate-900">
                  $3,200 - $4,800
                </td>
                <td class="py-3.5 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="material-symbols-outlined text-[15px]">check_circle</span> Đã duyệt
                  </span>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <button onclick="openJobModal('JOB-8841', 'Principal Golang Backend Architect', 'VinaFintech Solution JSC', '$3,200 - $4,800')" title="Thẩm định chi tiết" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                    <button onclick="approveJob('JOB-8841')" title="Duyệt xuất bản" class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">check</span>
                    </button>
                    <button onclick="rejectJob('JOB-8841')" title="Từ chối" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 2: Salary Warning -->
              <tr class="hover:bg-slate-50 transition-colors job-row" data-status="PENDING" data-specialty="ai" data-salary="HIGH">
                <td class="py-3.5 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                      <span onclick="openJobModal('JOB-8842', 'Junior/Middle Python AI Agent Developer', 'Nexus AI Global Lab', '60 - 95 Triệu VNĐ')" class="font-bold text-slate-900 hover:text-blue-600 cursor-pointer transition-colors">Junior/Middle Python AI Agent Developer</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                      <span class="px-2 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-600">Python</span>
                      <span class="px-2 py-0.5 rounded bg-slate-100 text-xs font-semibold text-slate-600">LangChain</span>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <span class="font-semibold text-slate-900">Nexus AI Global Lab</span>
                  </div>
                </td>
                <td class="py-3.5 px-3 font-bold text-blue-600">
                  60 - 95 Triệu VNĐ
                </td>
                <td class="py-3.5 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="material-symbols-outlined text-[15px]">warning</span> Chờ duyệt
                  </span>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <button onclick="openJobModal('JOB-8842', 'Junior/Middle Python AI Agent Developer', 'Nexus AI Global Lab', '60 - 95 Triệu VNĐ')" title="Thẩm định chi tiết" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                    <button onclick="approveJob('JOB-8842')" title="Duyệt xuất bản" class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">check</span>
                    </button>
                    <button onclick="rejectJob('JOB-8842')" title="Từ chối" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 3: Violation Danger -->
              <tr class="hover:bg-slate-50 transition-colors bg-rose-50/40 job-row" data-status="PENDING" data-specialty="frontend" data-salary="MID">
                <td class="py-3.5 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                      <span onclick="openJobModal('JOB-8845', 'Lập trình viên IT Part-time Nhập liệu', 'Tập đoàn FinInvest Tech', '500k - 2 Tr/Ngày')" class="font-bold text-rose-600 line-through cursor-pointer">Lập trình viên IT Part-time Nhập liệu</span>
                      <span class="bg-rose-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">VI PHẠM QUY CHẾ</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                      <span class="text-rose-600 text-xs font-semibold">• Có chứa liên kết Telegram ngoài hệ thống</span>
                    </div>
                  </div>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <span class="font-semibold text-slate-900">Tập đoàn FinInvest Tech</span>
                    <span class="text-xs text-rose-500 font-medium">Chưa xác minh GPKD</span>
                  </div>
                </td>
                <td class="py-3.5 px-3 font-bold text-rose-600">
                  500k - 2 Tr/Ngày
                </td>
                <td class="py-3.5 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-700 border border-rose-200">
                    <span class="material-symbols-outlined text-[15px]">dangerous</span> Từ chối
                  </span>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <button onclick="rejectJob('JOB-8845')" class="px-3 py-1 rounded bg-rose-600 text-white font-semibold hover:bg-rose-700 transition-colors text-xs">
                    Khóa ngay
                  </button>
                </td>
              </tr>

              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/70 px-5 py-3 text-xs text-slate-500">
          <span>Đang hiển thị <strong id="visible-job-count-footer" class="font-semibold text-slate-700"><?= e($jobs->count()) ?></strong> trên <?= e($jobs->count()) ?> tin</span>
          <span class="hidden sm:inline">Cuộn ngang để xem đầy đủ các cột</span>
        </div>
      </div>

    </main>
  </div>

  <!-- SLIDE-OVER MODAL: CHUYÊN SÂU THẨM ĐỊNH TIN TUYỂN DỤNG -->
  <div id="job-detail-modal" class="fixed inset-0 z-50 hidden flex items-center justify-end bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white h-full max-w-2xl w-full shadow-2xl flex flex-col overflow-hidden animate-in slide-in-from-right duration-200">
      
      <!-- Modal Header -->
      <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-400">fact_check</span>
          <div>
            <h3 class="font-bold text-base leading-tight">Thẩm định Chi tiết Tin Tuyển Dụng</h3>
            <span class="text-xs text-slate-400" id="modal-job-id">Mã tin #JOB-8841</span>
          </div>
        </div>
        <button onclick="closeModal('job-detail-modal')" class="text-slate-400 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 flex-1 overflow-y-auto space-y-5 text-sm">
        <!-- Banner Tóm Tắt -->
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex justify-between items-start">
          <div>
            <h3 class="font-bold text-slate-900 text-base" id="modal-job-title">Principal Golang Backend Architect</h3>
            <p class="text-xs text-slate-500 mt-1" id="modal-company">VinaFintech Solution JSC • Cầu Giấy, Hà Nội</p>
          </div>
          <div class="text-right">
            <span class="font-bold text-blue-600 text-base" id="modal-salary">$3,200 - $4,800</span>
            <span class="text-xs text-slate-400 block">Gross / tháng</span>
          </div>
        </div>

        <!-- Bảng Checklist AI Safety -->
        <div class="p-3.5 rounded-lg bg-blue-50/60 border border-blue-100 text-xs">
          <span class="font-bold text-blue-900 uppercase tracking-wider block mb-2 flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px] text-blue-600">verified</span> Checklist an toàn hệ thống (AI Protocol)
          </span>
          <div class="grid grid-cols-2 gap-2 text-slate-700">
            <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-emerald-600 text-[16px]">check_circle</span> Không thu phí ứng viên</div>
            <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-emerald-600 text-[16px]">check_circle</span> Mức lương minh bạch</div>
            <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-emerald-600 text-[16px]">check_circle</span> Không chứa link độc hại</div>
            <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-emerald-600 text-[16px]">check_circle</span> Chi tiết JD > 150 từ</div>
          </div>
        </div>

        <!-- Nội dung JD -->
        <div>
          <h4 class="font-bold text-xs uppercase text-slate-400 tracking-wider mb-2">1. Mô tả công việc (Job Description)</h4>
          <div class="bg-slate-50 p-4 rounded-lg text-xs leading-relaxed text-slate-700 border border-slate-200 space-y-1.5">
            <p>• Thiết kế & phát triển Microservices Core Banking phục vụ hơn 5 triệu DAU bằng Golang, gRPC & Kafka.</p>
            <p>• Triển khai chiến lược Auto-scaling và Zero-downtime Deployment trên cụm Kubernetes (AWS EKS).</p>
            <p>• Tham gia Code Review, chuẩn hóa Clean Architecture và hướng dẫn đội ngũ Kỹ sư Backend.</p>
          </div>
        </div>

        <!-- Nội dung Yêu cầu -->
        <div>
          <h4 class="font-bold text-xs uppercase text-slate-400 tracking-wider mb-2">2. Yêu cầu chuyên môn</h4>
          <div class="bg-slate-50 p-4 rounded-lg text-xs leading-relaxed text-slate-700 border border-slate-200 space-y-1.5">
            <p>• Trên 5 năm kinh nghiệm thực chiến với Golang, Goroutines, Concurrency & Memory profiling.</p>
            <p>• Kinh nghiệm sâu rộng về Message Broker (Apache Kafka, RabbitMQ) và Redis Cluster.</p>
            <p>• Thành thạo Docker, Kubernetes, CI/CD pipeline và văn hóa DevOps.</p>
          </div>
        </div>

        <!-- Nhập phản hồi nhanh -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Mẫu lý do phản hồi nhanh (click để thêm):</label>
          <div class="flex flex-wrap gap-1.5 mb-2">
            <button onclick="addQuickNote('Mức lương không rõ ràng')" class="text-[11px] px-2.5 py-1 bg-slate-100 hover:bg-slate-200 rounded text-slate-700 font-medium transition-colors">+ Lương không rõ</button>
            <button onclick="addQuickNote('Mô tả công việc quá sơ sài')" class="text-[11px] px-2.5 py-1 bg-slate-100 hover:bg-slate-200 rounded text-slate-700 font-medium transition-colors">+ JD quá ngắn</button>
            <button onclick="addQuickNote('Chứa link Telegram/Zalo vi phạm quy chế')" class="text-[11px] px-2.5 py-1 bg-slate-100 hover:bg-slate-200 rounded text-slate-700 font-medium transition-colors">+ Chứa link ngoài</button>
          </div>
          <textarea id="modal-feedback-text" rows="3" placeholder="Nhập ghi chú phản hồi cho Nhà tuyển dụng..." class="w-full border border-slate-300 rounded-lg p-3 text-xs outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"></textarea>
        </div>
      </div>

      <!-- Modal Footer Actions -->
      <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
        <button onclick="confirmRejectModal()" class="px-4 py-2 rounded-lg bg-rose-600 text-white font-semibold text-xs hover:bg-rose-700 transition-colors">
          Từ chối & Khóa tin
        </button>
        <div class="flex items-center gap-2">
          <button onclick="confirmRevisionModal()" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-100 transition-colors">
            Chờ duyệt
          </button>
          <button onclick="confirmApproveModal()" class="px-5 py-2 rounded-lg bg-blue-600 text-white font-semibold text-xs hover:bg-blue-700 shadow-sm transition-colors">
            Duyệt xuất bản ngay
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- JAVASCRIPT LOGIC FULL -->
  <script>
    let activeStatusFilter = 'PENDING';

    function openModal(id) {
      document.getElementById(id)?.classList.remove('hidden');
    }

    function closeModal(id) {
      document.getElementById(id)?.classList.add('hidden');
    }

    function openJobModal(id, title, company, salary) {
      document.getElementById('modal-job-id').innerText = `Mã tin #${id}`;
      document.getElementById('modal-job-title').innerText = title;
      document.getElementById('modal-company').innerText = company;
      document.getElementById('modal-salary').innerText = salary;
      openModal('job-detail-modal');
    }

    function addQuickNote(text) {
      const textarea = document.getElementById('modal-feedback-text');
      textarea.value = textarea.value ? textarea.value + '\n- ' + text : '- ' + text;
    }

    function approveJob(id) {
      alert(`Đã duyệt xuất bản thành công tin tuyển dụng mã #${id}!`);
    }

    function rejectJob(id) {
      alert(`Đã từ chối tin tuyển dụng mã #${id}.`);
    }

    function confirmApproveModal() {
      closeModal('job-detail-modal');
      alert('Đã duyệt và xuất bản tin tuyển dụng thành công!');
    }

    function confirmRevisionModal() {
      closeModal('job-detail-modal');
      alert('Đã gửi yêu cầu chỉnh sửa cho Nhà tuyển dụng.');
    }

    function confirmRejectModal() {
      closeModal('job-detail-modal');
      alert('Đã từ chối và khóa tin tuyển dụng.');
    }

    function autoApproveAI() {
      alert('AI đã quét và tự động duyệt 8 tin tuyển dụng đạt điểm an toàn cao (Score >= 95%).');
    }

    function showRules() {
      alert('Quy chế duyệt tin ArchHire:\n1. Khung lương công khai rõ ràng.\n2. JD kỹ thuật > 150 từ.\n3. Không thu phí ứng viên.\n4. Không chứa liên kết Telegram/Zalo ngoài sàn.');
    }

    // Thao tác Checkbox & Hàng loạt
    function toggleSelectAll(master) {
      document.querySelectorAll('.job-row:not([style*="display: none"]) .row-checkbox').forEach(cb => cb.checked = master.checked);
      updateSelectedCount();
    }

    function updateSelectedCount() {
      const count = document.querySelectorAll('.job-row .row-checkbox:checked').length;
      const bar = document.getElementById('bulk-action-bar');
      document.getElementById('selected-count').innerText = count;
      bar.classList.toggle('hidden', count === 0);
      bar.classList.toggle('flex', count > 0);
    }

    function clearBulkSelection() {
      const master = document.getElementById('select-all-checkbox');
      if (master) master.checked = false;
      toggleSelectAll({ checked: false });
    }

    function handleBulkApprove() {
      submitBulkModeration('approved');
    }

    function handleBulkReject() {
      submitBulkModeration('rejected');
    }

    function submitBulkModeration(status) {
      const selectedIds = [...document.querySelectorAll('.row-checkbox:checked')]
        .map(checkbox => checkbox.closest('.job-row')?.dataset.jobId)
        .filter(Boolean);
      if (!selectedIds.length || !confirm(`Xác nhận ${status === 'approved' ? 'duyệt' : 'từ chối'} ${selectedIds.length} tin đã chọn?`)) return;
      const token = document.querySelector('input[name="_token"]')?.value;
      if (!token) {
        window.alert('Không tìm thấy mã bảo vệ biểu mẫu. Hãy tải lại trang và thử lại.');
        return;
      }
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '/admin/jobs/bulk-moderation';
      const values = { _token: token, status };
      Object.entries(values).forEach(([name, value]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        form.append(input);
      });
      selectedIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'job_ids[]';
        input.value = id;
        form.append(input);
      });
      document.body.append(form);
      form.submit();
    }

    // Bộ lọc dữ liệu
    function filterByStatus(status, btn) {
      activeStatusFilter = status;
      document.querySelectorAll('.status-pill').forEach(b => {
        b.classList.remove('bg-blue-600', 'text-white', 'font-semibold');
        b.classList.add('text-slate-600', 'hover:bg-slate-100', 'font-medium');
      });
      btn.classList.add('bg-blue-600', 'text-white', 'font-semibold');
      btn.classList.remove('text-slate-600', 'hover:bg-slate-100');
      filterTable();
    }

    function filterTable() {
      const searchValue = document.getElementById('job-search-input').value.toLowerCase();
      const categoryValue = document.getElementById('category-select').value;
      const rows = document.querySelectorAll('.job-row');
      let visibleCount = 0;

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const status = row.getAttribute('data-status');
        const category = row.getAttribute('data-category');

        const matchesSearch = text.includes(searchValue);
        const matchesStatus = status === activeStatusFilter;
        const matchesCategory = categoryValue === 'ALL' || category === categoryValue;

        if (matchesSearch && matchesStatus && matchesCategory) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });
      document.getElementById('job-empty-state').classList.toggle('hidden', visibleCount > 0);
      document.getElementById('visible-job-count').innerText = visibleCount;
      document.getElementById('visible-job-count-footer').innerText = visibleCount;
      const master = document.getElementById('select-all-checkbox');
      master.checked = visibleCount > 0
        && [...rows].filter(row => row.style.display !== 'none').every(row => row.querySelector('.row-checkbox').checked);
    }

    filterTable();
  </script>
</body>
</html>