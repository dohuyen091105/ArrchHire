<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Xác minh doanh nghiệp và giấy phép kiểm định</title>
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
        <span class="text-slate-900 font-semibold">Xác minh doanh nghiệp</span>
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
      
      <!-- TIÊU ĐỀ TRANG & THAO TÁC -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Xác minh Doanh nghiệp</h1>
          <p class="text-sm text-slate-500 mt-1">Đối soát thông tin pháp lý, Mã số thuế và Giấy phép đăng ký kinh doanh của Nhà tuyển dụng.</p>
        </div>

        <div class="flex items-center gap-3">
          <button onclick="showProcessRules()" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-all shadow-sm">
            <span class="material-symbols-outlined text-[18px]">verified_user</span>
            <span>Quy trình đối soát</span>
          </button>
          <span class="rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-xs font-medium text-slate-600">Đối soát thủ công</span>
        </div>
      </div>

      <!-- THỐNG KÊ KPI XÁC MINH -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Chờ xác minh</span>
            <div class="text-2xl font-bold text-slate-900 mt-1"><?= e($verificationStats['pending']) ?></div>
            <div class="text-xs text-slate-500 mt-1">Hồ sơ đang chờ xử lý</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">domain_verification</span>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Đã xác minh</span>
            <div class="text-2xl font-bold text-emerald-600 mt-1"><?= e($verificationStats['verified']) ?></div>
            <div class="text-xs text-emerald-600 font-medium mt-1">Tổng hồ sơ đã được xác minh</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">verified</span>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Yêu cầu bổ sung</span>
            <div class="text-2xl font-bold text-amber-600 mt-1"><?= e($verificationStats['needs_revision']) ?></div>
            <div class="text-xs text-amber-600 font-medium mt-1">Hồ sơ cần bổ sung thông tin</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">edit_document</span>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Từ chối / Giả mạo</span>
            <div class="text-2xl font-bold text-rose-600 mt-1"><?= e($verificationStats['rejected']) ?></div>
            <div class="text-xs text-rose-500 font-medium mt-1">Tổng hồ sơ đã bị từ chối</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">gavel</span>
          </div>
        </div>
      </div>

      <!-- BỘ LỌC VÀ THANH CÔNG CỤ -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
          <!-- Search Bar -->
          <div class="relative flex-1 max-w-md">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
            <input id="company-search-input" onkeyup="filterTable()" type="text" placeholder="Tìm tên công ty, Mã số thuế, Người đại diện..." class="w-full bg-slate-50 text-slate-800 text-sm pl-10 pr-4 py-2 rounded-lg border border-slate-200 outline-none focus:border-blue-500 focus:bg-white transition-all"/>
          </div>

          <!-- Status Filter Tabs -->
          <div class="flex items-center gap-1 overflow-x-auto pb-1 lg:pb-0">
            <button onclick="filterByStatus('ALL', this)" class="status-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white transition-all shrink-0">Tất cả hồ sơ (<?= e($companies->count()) ?>)</button>
            <button onclick="filterByStatus('PENDING', this)" class="status-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Chờ xác minh (<?= e($verificationStats['pending']) ?>)</button>
            <button onclick="filterByStatus('REVISION', this)" class="status-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Cần bổ sung (<?= e($verificationStats['needs_revision']) ?>)</button>
          </div>
        </div>

        <!-- Filter Sub-row & Bulk Actions -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
          <div class="flex flex-wrap items-center gap-3">
            <span class="text-slate-400 font-medium">Lọc theo quy mô:</span>
            <select id="size-select" onchange="filterTable()" class="bg-slate-50 border border-slate-200 text-slate-700 font-semibold px-2.5 py-1.5 rounded-md outline-none focus:border-blue-500 cursor-pointer">
              <option value="ALL">Tất cả quy mô</option>
              <option value="ENTERPRISE">Tập đoàn (>500 nhân sự)</option>
              <option value="SME">Doanh nghiệp vừa & nhỏ (10-500)</option>
              <option value="STARTUP">Startup / Mới thành lập</option>
            </select>
          </div>

          <!-- Bulk Action Bar -->
          <div id="bulk-action-bar" class="hidden items-center gap-2 bg-blue-50 px-3 py-1 rounded-lg border border-blue-200">
            <span class="font-semibold text-blue-700"><span id="selected-count">0</span> doanh nghiệp chọn</span>
            <button onclick="handleBulkVerify()" class="px-2.5 py-1 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-colors">Duyệt tích xanh hàng loạt</button>
            <button onclick="handleBulkReject()" class="px-2.5 py-1 rounded bg-rose-600 text-white font-semibold hover:bg-rose-700 transition-colors">Từ chối hàng loạt</button>
            <button onclick="clearBulkSelection()" class="text-slate-500 hover:text-slate-800 px-1 font-medium">Hủy</button>
          </div>
        </div>
      </div>

      <!-- BẢNG DANH SÁCH YÊU CẦU XÁC MINH -->
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-sm">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                <th class="py-3.5 px-4 w-10 text-center">
                  <input id="select-all-checkbox" onchange="toggleSelectAll(this)" type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </th>
                <th class="py-3.5 px-4">Doanh nghiệp & Mã số thuế</th>
                <th class="py-3.5 px-4">Người đại diện / Liên hệ</th>
                <th class="py-3.5 px-3">Tài liệu giấy phép kiểm định</th>
                <th class="py-3.5 px-3">Trạng thái hồ sơ</th>
                <th class="py-3.5 px-4 text-right">Thao tác thẩm định</th>
              </tr>
            </thead>
            <tbody id="company-table-body" class="divide-y divide-slate-100 text-slate-700">
              <?php foreach ($companies as $company): ?>
                <?php $verificationStatus = in_array($company->verification_status, ['pending', 'reviewing'], true) ? 'PENDING' : ($company->verification_status === 'needs_revision' ? 'REVISION' : strtoupper($company->verification_status)); ?>
                <?php $verificationStatusLabel = match ($company->verification_status) { 'pending' => 'Chờ xác minh', 'reviewing' => 'Đang xem xét', 'needs_revision' => 'Cần bổ sung', default => $company->verification_status }; ?>
                <tr class="hover:bg-slate-50 transition-colors company-row" data-company-id="<?= e($company->id) ?>" data-status="<?= e($verificationStatus) ?>" data-size="<?= e(strtoupper($company->company_size ?: 'SME')) ?>">
                  <td class="py-3.5 px-4 text-center"><input type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600"/></td>
                  <td class="py-3.5 px-4"><a href="<?= e(route('admin.page', ['page' => 'company-detail', 'id' => $company->id])) ?>" class="font-bold text-slate-900 hover:text-blue-700"><?= e($company->name) ?></a><span class="block text-xs text-slate-500">MST: <strong class="font-mono"><?= e($company->tax_id ?: 'Chưa khai báo') ?></strong> <br> <?= e($company->address) ?></span></td>
                  <td class="py-3.5 px-4"><div class="font-semibold"><?= e($company->owner_name ?: '—') ?></div><span class="text-xs text-slate-400"><?= e($company->owner_email ?: $company->email) ?></span></td>
                  <td class="py-3.5 px-3"><?php if ($company->business_license_path): ?><a href="<?= e(\Illuminate\Support\Facades\Storage::disk('public')->url($company->business_license_path)) ?>" target="_blank" rel="noopener" class="text-xs text-blue-600 hover:underline"><?= e(basename($company->business_license_path)) ?></a><?php else: ?><span class="text-xs text-slate-400">Chưa tải tài liệu</span><?php endif; ?></td>
                  <td class="py-3.5 px-3"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?= $company->verification_status === 'needs_revision' ? 'bg-amber-50 text-amber-700' : 'bg-blue-50 text-blue-700' ?>"><?= e($verificationStatusLabel) ?></span></td>
                  <td class="px-4 py-3.5"><form action="<?= e(route('admin.companies.verify', $company->id)) ?>" method="POST" class="grid grid-cols-[minmax(0,1fr)_2.5rem] gap-2"><?= csrf_field() ?><?= method_field('PATCH') ?><select name="verification_status" aria-label="Chọn quyết định cho <?= e($company->name) ?>" required class="admin-action-select col-span-2 w-full"><option value="" selected disabled>Chọn quyết định...</option><option value="verified">Xác minh</option><option value="needs_revision">Yêu cầu bổ sung</option><option value="rejected">Từ chối</option></select><input name="feedback" maxlength="2000" aria-label="Ghi chú phản hồi" placeholder="Thêm ghi chú (không bắt buộc)" class="admin-action-input w-full"><button type="submit" title="Lưu quyết định" aria-label="Lưu quyết định cho <?= e($company->name) ?>" class="admin-action-icon admin-action-icon--success"><span class="material-symbols-outlined text-[20px]">check</span></button></form></td>
                </tr>
              <?php endforeach; ?>
              <tr id="company-empty-state" class="<?= $companies->isEmpty() ? '' : 'hidden' ?>"><td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500"><?= $companies->isEmpty() ? 'Hiện không có hồ sơ doanh nghiệp cần xác minh.' : 'Không tìm thấy hồ sơ phù hợp với bộ lọc.' ?></td></tr>
              <?php if (false): ?>
              <!-- Row 1: Normal Valid Request -->
              <tr class="hover:bg-slate-50 transition-colors company-row" data-status="PENDING" data-size="ENTERPRISE">
                <td class="py-3.5 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                      <span onclick="openVerifyModal('CMP-1029', 'Công ty Cổ phần VinaFintech Solution', '0108928192', 'Đỗ Minh Tuấn', 'Hà Nội')" class="font-bold text-slate-900 hover:text-blue-600 cursor-pointer transition-colors">Công ty Cổ phần VinaFintech Solution</span>
                      <span class="bg-blue-50 text-blue-700 border border-blue-200 text-[10px] font-bold px-1.5 py-0.5 rounded">ENTERPRISE</span>
                    </div>
                    <span class="text-xs text-slate-500 mt-0.5">MST: <strong class="font-mono text-slate-700">0108928192</strong> • Cầu Giấy, Hà Nội</span>
                  </div>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <span class="font-semibold text-slate-900">Đỗ Minh Tuấn</span>
                    <span class="text-xs text-slate-400">tuan.do@vinafintech.vn</span>
                  </div>
                </td>
                <td class="py-3.5 px-3">
                  <a href="#" onclick="event.preventDefault(); openVerifyModal('CMP-1029', 'Công ty Cổ phần VinaFintech Solution', '0108928192', 'Đỗ Minh Tuấn', 'Hà Nội')" class="inline-flex items-center gap-1.5 text-xs text-blue-600 font-semibold hover:underline">
                    <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span> gpkd_vinafintech.pdf
                  </a>
                </td>
                <td class="py-3.5 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="material-symbols-outlined text-[15px]">check_circle</span> Khớp 100% dữ liệu
                  </span>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <button onclick="openVerifyModal('CMP-1029', 'Công ty Cổ phần VinaFintech Solution', '0108928192', 'Đỗ Minh Tuấn', 'Hà Nội')" title="Thẩm định chi tiết" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                    <button onclick="approveCompany('CMP-1029')" title="Cấp tích xanh" class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">verified</span>
                    </button>
                    <button onclick="rejectCompany('CMP-1029')" title="Từ chối" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 2: Startup Request with Warning -->
              <tr class="hover:bg-slate-50 transition-colors company-row" data-status="PENDING" data-size="STARTUP">
                <td class="py-3.5 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                      <span onclick="openVerifyModal('CMP-1035', 'Nexus AI Global Lab Co., Ltd', '0317829102', 'Lê Hoàng Long', 'TP.HCM')" class="font-bold text-slate-900 hover:text-blue-600 cursor-pointer transition-colors">Nexus AI Global Lab Co., Ltd</span>
                      <span class="bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold px-1.5 py-0.5 rounded">STARTUP</span>
                    </div>
                    <span class="text-xs text-slate-500 mt-0.5">MST: <strong class="font-mono text-slate-700">0317829102</strong> • Quận 1, TP.HCM</span>
                  </div>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <span class="font-semibold text-slate-900">Lê Hoàng Long</span>
                    <span class="text-xs text-slate-400">long.le@nexusai.io</span>
                  </div>
                </td>
                <td class="py-3.5 px-3">
                  <a href="#" onclick="event.preventDefault(); openVerifyModal('CMP-1035', 'Nexus AI Global Lab Co., Ltd', '0317829102', 'Lê Hoàng Long', 'TP.HCM')" class="inline-flex items-center gap-1.5 text-xs text-blue-600 font-semibold hover:underline">
                    <span class="material-symbols-outlined text-[16px]">image</span> gpkd_scan_photo.jpg
                  </a>
                </td>
                <td class="py-3.5 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="material-symbols-outlined text-[15px]">warning</span> Địa chỉ ĐKKD chưa khớp
                  </span>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <button onclick="openVerifyModal('CMP-1035', 'Nexus AI Global Lab Co., Ltd', '0317829102', 'Lê Hoàng Long', 'TP.HCM')" title="Thẩm định chi tiết" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">visibility</span>
                    </button>
                    <button onclick="approveCompany('CMP-1035')" title="Cấp tích xanh" class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">verified</span>
                    </button>
                    <button onclick="rejectCompany('CMP-1035')" title="Từ chối" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 3: Fraudulent Case -->
              <tr class="hover:bg-slate-50 transition-colors bg-rose-50/40 company-row" data-status="PENDING" data-size="SME">
                <td class="py-3.5 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <div class="flex items-center gap-2">
                      <span onclick="openVerifyModal('CMP-1040', 'Tập đoàn FinInvest Tech Fake', '9999999999', 'Vũ Văn Hùng', 'Đà Nẵng')" class="font-bold text-rose-600 line-through cursor-pointer">Tập đoàn FinInvest Tech Fake</span>
                      <span class="bg-rose-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">CẢNH BÁO GIẢ MẠO</span>
                    </div>
                    <span class="text-xs text-rose-500 mt-0.5">MST: <strong class="font-mono">9999999999</strong> • Không có trên Tổng cục Thuế</span>
                  </div>
                </td>
                <td class="py-3.5 px-4">
                  <div class="flex flex-col">
                    <span class="font-semibold text-slate-900">Vũ Văn Hùng</span>
                    <span class="text-xs text-slate-400">hung.crypto@gmail.com</span>
                  </div>
                </td>
                <td class="py-3.5 px-3">
                  <span class="inline-flex items-center gap-1.5 text-xs text-rose-600 font-semibold">
                    <span class="material-symbols-outlined text-[16px]">dangerous</span> Ảnh PTS chỉnh sửa
                  </span>
                </td>
                <td class="py-3.5 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-700 border border-rose-200">
                    <span class="material-symbols-outlined text-[15px]">block</span> MST Không tồn tại
                  </span>
                </td>
                <td class="py-3.5 px-4 text-right">
                  <button onclick="rejectCompany('CMP-1040')" class="px-3 py-1 rounded bg-rose-600 text-white font-semibold hover:bg-rose-700 transition-colors text-xs">
                    Khóa NTD
                  </button>
                </td>
              </tr>

              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- PAGINATION BAR -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
          <div>
            Hiển thị <strong class="text-slate-800">1 - 3</strong> trên tổng số <strong class="text-slate-800">6</strong> hồ sơ chờ duyệt
          </div>

          <div class="flex items-center gap-1">
            <button class="p-1 rounded border border-slate-200 bg-white text-slate-400 hover:text-slate-700 disabled:opacity-50" disabled>
              <span class="material-symbols-outlined text-base">chevron_left</span>
            </button>
            <button class="w-7 h-7 rounded border border-blue-600 bg-blue-600 text-white font-bold">1</button>
            <button class="w-7 h-7 rounded border border-slate-200 bg-white text-slate-700 hover:bg-slate-100">2</button>
            <button class="p-1 rounded border border-slate-200 bg-white text-slate-700 hover:bg-slate-100">
              <span class="material-symbols-outlined text-base">chevron_right</span>
            </button>
          </div>
        </div>
      </div>

    </main>
  </div>

  <!-- SLIDE-OVER MODAL: CHUYÊN SÂU THẨM ĐỊNH GPKD & TỔNG CỤC THUẾ -->
  <div id="verify-detail-modal" class="fixed inset-0 z-50 hidden flex items-center justify-end bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white h-full max-w-2xl w-full shadow-2xl flex flex-col overflow-hidden animate-in slide-in-from-right duration-200">
      
      <!-- Modal Header -->
      <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-400">domain_verification</span>
          <div>
            <h3 class="font-bold text-base leading-tight">Thẩm định Giấy phép Kinh doanh</h3>
            <span class="text-xs text-slate-400" id="modal-cmp-id">Mã hồ sơ #CMP-1029</span>
          </div>
        </div>
        <button onclick="closeModal('verify-detail-modal')" class="text-slate-400 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 flex-1 overflow-y-auto space-y-5 text-sm">
        
        <!-- Document Preview Box -->
        <div class="p-4 rounded-xl bg-slate-900 text-white flex flex-col gap-3">
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-blue-400 flex items-center gap-1">
              <span class="material-symbols-outlined text-[16px]">description</span> Bản xem trước Giấy phép Kinh doanh
            </span>
            <a href="#" class="text-blue-300 hover:underline flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">open_in_new</span> Mở file gốc PDF</a>
          </div>
          <div class="h-48 bg-slate-800 rounded-lg border border-slate-700 flex items-center justify-center text-slate-400 text-xs flex-col gap-2">
            <span class="material-symbols-outlined text-[40px] text-slate-500">badge</span>
            <span>Bản scan Giấy phép ĐKKD mẫu (PDF / Scan)</span>
            <span class="text-[11px] text-slate-500">Mã số GPKD: 0108928192 • Do Sở KH&ĐT cấp</span>
          </div>
        </div>

        <!-- So sánh Dữ liệu Đăng ký vs Cổng thông tin Tổng cục Thuế -->
        <div>
          <h4 class="font-bold text-xs uppercase text-slate-400 tracking-wider mb-2">Đối soát thông tin pháp lý</h4>
          <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
            <table class="w-full text-left">
              <thead class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                <tr>
                  <th class="p-2.5">Trường thông tin</th>
                  <th class="p-2.5">Doanh nghiệp khai báo</th>
                  <th class="p-2.5">Tổng cục Thuế (OCR)</th>
                  <th class="p-2.5 text-center">Trạng thái</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr>
                  <td class="p-2.5 font-semibold text-slate-600">Tên Doanh Nghiệp</td>
                  <td class="p-2.5 font-bold text-slate-900" id="modal-company-name">Cty VinaFintech Solution</td>
                  <td class="p-2.5 text-slate-700">Cty Cổ phần VinaFintech Solution</td>
                  <td class="p-2.5 text-center"><span class="text-emerald-600 font-bold">Khớp</span></td>
                </tr>
                <tr>
                  <td class="p-2.5 font-semibold text-slate-600">Mã Số Thuế (MST)</td>
                  <td class="p-2.5 font-mono font-bold text-slate-900" id="modal-mst">0108928192</td>
                  <td class="p-2.5 font-mono text-slate-700">0108928192</td>
                  <td class="p-2.5 text-center"><span class="text-emerald-600 font-bold">Khớp</span></td>
                </tr>
                <tr>
                  <td class="p-2.5 font-semibold text-slate-600">Người đại diện</td>
                  <td class="p-2.5 font-bold text-slate-900" id="modal-representative">Đỗ Minh Tuấn</td>
                  <td class="p-2.5 text-slate-700">Đỗ Minh Tuấn</td>
                  <td class="p-2.5 text-center"><span class="text-emerald-600 font-bold">Khớp</span></td>
                </tr>
                <tr>
                  <td class="p-2.5 font-semibold text-slate-600">Địa chỉ trụ sở</td>
                  <td class="p-2.5 text-slate-900" id="modal-address">Cầu Giấy, Hà Nội</td>
                  <td class="p-2.5 text-slate-700">Tầng 8, Tòa nhà Duy Tân, Cầu Giấy, Hà Nội</td>
                  <td class="p-2.5 text-center"><span class="text-emerald-600 font-bold">Hợp lệ</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Nhập lý do phản hồi nhanh -->
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Mẫu lý do phản hồi / Yêu cầu bổ sung:</label>
          <div class="flex flex-wrap gap-1.5 mb-2">
            <button onclick="addQuickNote('Ảnh Giấy phép đăng ký kinh doanh mờ, không rõ dấu đỏ')" class="text-[11px] px-2.5 py-1 bg-slate-100 hover:bg-slate-200 rounded text-slate-700 font-medium transition-colors">+ Ảnh GPKD mờ</button>
            <button onclick="addQuickNote('Mã số thuế không khớp với Tên doanh nghiệp khai báo')" class="text-[11px] px-2.5 py-1 bg-slate-100 hover:bg-slate-200 rounded text-slate-700 font-medium transition-colors">+ MST không khớp</button>
            <button onclick="addQuickNote('Giấy phép đã hết hạn hiệu lực hoặc thiếu trang bổ sung')" class="text-[11px] px-2.5 py-1 bg-slate-100 hover:bg-slate-200 rounded text-slate-700 font-medium transition-colors">+ GPKD hết hạn</button>
          </div>
          <textarea id="modal-feedback-text" rows="3" placeholder="Nhập ghi chú phản hồi cho Nhà tuyển dụng..." class="w-full border border-slate-300 rounded-lg p-3 text-xs outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"></textarea>
        </div>
      </div>

      <!-- Modal Footer Actions -->
      <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
        <button onclick="confirmRejectModal()" class="px-4 py-2 rounded-lg bg-rose-600 text-white font-semibold text-xs hover:bg-rose-700 transition-colors">
          Từ chối & Khóa tài khoản NTD
        </button>
        <div class="flex items-center gap-2">
          <button onclick="confirmRevisionModal()" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-100 transition-colors">
            Yêu cầu nộp lại GPKD
          </button>
          <button onclick="confirmApproveModal()" class="px-5 py-2 rounded-lg bg-blue-600 text-white font-semibold text-xs hover:bg-blue-700 shadow-sm transition-colors flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">verified</span>
            <span>Cấp Tích Xanh Xác Minh</span>
          </button>
        </div>
      </div>

    </div>
  </div>

  <!-- JAVASCRIPT LOGIC -->
  <script>
    let activeStatusFilter = 'ALL';

    function openModal(id) {
      document.getElementById(id)?.classList.remove('hidden');
    }

    function closeModal(id) {
      document.getElementById(id)?.classList.add('hidden');
    }

    function openVerifyModal(id, company, mst, representative, address) {
      document.getElementById('modal-cmp-id').innerText = `Mã hồ sơ #${id}`;
      document.getElementById('modal-company-name').innerText = company;
      document.getElementById('modal-mst').innerText = mst;
      document.getElementById('modal-representative').innerText = representative;
      document.getElementById('modal-address').innerText = address;
      openModal('verify-detail-modal');
    }

    function addQuickNote(text) {
      const textarea = document.getElementById('modal-feedback-text');
      textarea.value = textarea.value ? textarea.value + '\n- ' + text : '- ' + text;
    }

    function approveCompany(id) {
      alert(`Đã cấp Tích Xanh Xác Minh Doanh Nghiệp cho hồ sơ #${id}!`);
    }

    function rejectCompany(id) {
      alert(`Đã từ chối xác minh hồ sơ #${id}.`);
    }

    function confirmApproveModal() {
      closeModal('verify-detail-modal');
      alert('Đã cấp Tích Xanh Xác Minh thành công cho Doanh nghiệp!');
    }

    function confirmRevisionModal() {
      closeModal('verify-detail-modal');
      alert('Đã gửi thông báo yêu cầu Nhà tuyển dụng cập nhật lại GPKD.');
    }

    function confirmRejectModal() {
      closeModal('verify-detail-modal');
      alert('Đã từ chối xác minh và đình chỉ tài khoản Nhà tuyển dụng.');
    }

    function showProcessRules() {
      alert('Quy trình đối soát Doanh nghiệp ArchHire:\n1. Mã số thuế còn hoạt động tại Tổng cục Thuế.\n2. Tên doanh nghiệp trên GPKD trùng khớp 100% với tên đăng ký.\n3. Người đại diện pháp luật hợp lệ.\n4. Ảnh GPKD rõ ràng, đầy đủ dấu đỏ.');
    }

    // Checkbox & Bulk Actions
    function toggleSelectAll(master) {
      document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = master.checked);
      updateSelectedCount();
    }

    function updateSelectedCount() {
      const count = document.querySelectorAll('.row-checkbox:checked').length;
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

    function handleBulkVerify() {
      submitBulkVerification('verified');
    }

    function handleBulkReject() {
      submitBulkVerification('rejected');
    }

    function submitBulkVerification(status) {
      const selectedIds = [...document.querySelectorAll('.row-checkbox:checked')]
        .map(checkbox => checkbox.closest('.company-row')?.dataset.companyId)
        .filter(Boolean);
      if (!selectedIds.length || !confirm(`Xác nhận ${status === 'verified' ? 'xác minh' : 'từ chối'} ${selectedIds.length} doanh nghiệp đã chọn?`)) return;
      const token = document.querySelector('input[name="_token"]')?.value;
      if (!token) {
        window.alert('Không tìm thấy mã bảo vệ biểu mẫu. Hãy tải lại trang và thử lại.');
        return;
      }
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '/admin/companies/bulk-verification';
      const values = { _token: token, verification_status: status };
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
        input.name = 'company_ids[]';
        input.value = id;
        form.append(input);
      });
      document.body.append(form);
      form.submit();
    }

    // Filtering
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
      const searchValue = document.getElementById('company-search-input').value.toLowerCase();
      const sizeValue = document.getElementById('size-select').value;
      const rows = document.querySelectorAll('.company-row');
      let visibleCount = 0;

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const status = row.getAttribute('data-status');
        const size = row.getAttribute('data-size');

        const matchesSearch = text.includes(searchValue);
        const matchesStatus = activeStatusFilter === 'ALL' || status === activeStatusFilter;
        const matchesSize = sizeValue === 'ALL' || size === sizeValue;

        if (matchesSearch && matchesStatus && matchesSize) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });
      document.getElementById('company-empty-state').classList.toggle('hidden', visibleCount > 0);
    }
  </script>
</body>
</html>