<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Quản lý Người dùng & Phân quyền</title>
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
        <span>Quản trị</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Tài khoản & Phân quyền</span>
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
      
      <!-- PAGE TITLE & TOP ACTIONS -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Quản lý Người dùng</h1>
          <p class="text-sm text-slate-500 mt-1">Quản lý tài khoản ứng viên, nhà tuyển dụng và phân quyền quản trị RBAC toàn hệ thống.</p>
        </div>

        <div class="flex items-center gap-3">
          <button onclick="handleExportData()" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50 transition-all shadow-sm">
            <span class="material-symbols-outlined text-[18px]">download</span>
            <span>Xuất CSV</span>
          </button>
          <button onclick="openModal('create-account-modal')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-all shadow-sm">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
            <span>Tạo tài khoản mới</span>
          </button>
        </div>
      </div>

      <!-- STATS OVERVIEW CARDS (STREAMLINED) -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Stat 1 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tổng tài khoản</span>
            <div class="text-2xl font-bold text-slate-900 mt-1"><?= e($accounts->count()) ?></div>
            <div class="text-xs text-slate-500 mt-1"><span class="text-blue-600 font-semibold"><?= e($accounts->where('role', 'candidate')->count()) ?></span> Candidate • <span class="text-slate-700 font-semibold"><?= e($accounts->where('role', 'employer')->count()) ?></span> Employer</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]">group</span>
          </div>
        </div>

        <!-- Stat 2 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Đang hoạt động</span>
            <div class="text-2xl font-bold text-emerald-600 mt-1"><?= e($accounts->filter(static fn ($account) => strtolower($account->status ?: 'active') !== 'blocked')->count()) ?></div>
            <div class="text-xs text-emerald-600 font-medium mt-1">Tài khoản không bị khóa</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]">check_circle</span>
          </div>
        </div>

        <!-- Stat 3 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Đang bị khóa</span>
            <div class="text-2xl font-bold text-rose-600 mt-1"><?= e($accounts->where('status', 'blocked')->count()) ?></div>
            <div class="text-xs text-rose-500 font-medium mt-1">Vi phạm điều khoản</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]">block</span>
          </div>
        </div>

        <!-- Stat 4 -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Mới tuần này</span>
            <div class="text-2xl font-bold text-blue-600 mt-1"><?= e($accounts->filter(static fn ($account) => $account->created_at && \Illuminate\Support\Carbon::parse($account->created_at)->gte(now()->startOfWeek()))->count()) ?></div>
            <div class="text-xs text-blue-600 font-medium mt-1">Tài khoản tạo trong tuần này</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-[24px]">person_add_alt</span>
          </div>
        </div>

      </div>

      <!-- FILTER & SEARCH BAR -->
      <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
          
          <!-- Search Input -->
          <div class="relative flex-1 max-w-md">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
            <input id="user-search-input" onkeyup="filterTable()" type="text" placeholder="Tìm theo Tên, Email, ID..." class="w-full bg-slate-50 text-slate-800 text-sm pl-10 pr-4 py-2 rounded-lg border border-slate-200 outline-none focus:border-blue-500 focus:bg-white transition-all"/>
          </div>

          <!-- Role Filter Tabs -->
          <div class="flex items-center gap-1 overflow-x-auto pb-1 lg:pb-0 scrollbar-none">
            <button onclick="filterByRole('ALL', this)" class="role-pill px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-600 text-white transition-all shrink-0">Tất cả (<?= e($accounts->count()) ?>)</button>
            <button onclick="filterByRole('CANDIDATE', this)" class="role-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Ứng viên (<?= e($accounts->where('role', 'candidate')->count()) ?>)</button>
            <button onclick="filterByRole('EMPLOYER', this)" class="role-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Nhà tuyển dụng (<?= e($accounts->where('role', 'employer')->count()) ?>)</button>
            <button onclick="filterByRole('MOD', this)" class="role-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Moderator (<?= e($accounts->where('role', 'mod')->count()) ?>)</button>
            <button onclick="filterByRole('ADMIN', this)" class="role-pill px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:bg-slate-100 transition-all shrink-0">Admin (<?= e($accounts->where('role', 'admin')->count()) ?>)</button>
          </div>
        </div>

        <!-- Secondary Filter Row & Bulk Toolbar -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
          <div class="flex items-center gap-3">
            <span class="text-slate-400 font-medium">Trạng thái:</span>
            <select id="status-select" onchange="filterTable()" class="bg-slate-50 border border-slate-200 text-slate-700 font-semibold px-2.5 py-1.5 rounded-md outline-none focus:border-blue-500 cursor-pointer">
              <option value="ALL">Tất cả trạng thái</option>
              <option value="ACTIVE">Hoạt động (Active)</option>
              <option value="BLOCKED">Bị khóa (Blocked)</option>
              <option value="PENDING">Chờ kích hoạt (Pending)</option>
            </select>
          </div>

          <!-- Bulk Action Bar (Hidden by default) -->
          <div id="bulk-action-bar" class="hidden items-center gap-2 bg-blue-50 px-3 py-1 rounded-lg border border-blue-200">
            <span class="font-semibold text-blue-700"><span id="selected-count">0</span> đã chọn</span>
            <button onclick="handleBulkLock()" class="px-2.5 py-1 rounded bg-rose-600 text-white font-semibold hover:bg-rose-700 transition-colors">Khóa hàng loạt</button>
            <button onclick="clearBulkSelection()" class="text-slate-500 hover:text-slate-800 px-1 font-medium">Hủy</button>
          </div>
        </div>
      </div>

      <!-- DATA TABLE -->
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-sm">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                <th class="py-3.5 px-4 w-10 text-center">
                  <input id="select-all-checkbox" onchange="toggleSelectAll(this)" type="checkbox" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </th>
                <th class="py-3.5 px-3">Mã ID</th>
                <th class="py-3.5 px-4">Người dùng</th>
                <th class="py-3.5 px-3">Vai trò (Role)</th>
                <th class="py-3.5 px-3">Truy cập gần nhất</th>
                <th class="py-3.5 px-3">Trạng thái</th>
                <th class="py-3.5 px-4 text-right">Thao tác</th>
              </tr>
            </thead>
            <tbody id="user-table-body" class="divide-y divide-slate-100 text-slate-700">
              <?php foreach ($accounts as $account): ?>
                <?php $accountStatus = strtolower($account->status ?: 'active'); $accountRole = strtolower($account->role); $accountName = $account->name ?: $account->email; ?>
                <tr class="hover:bg-slate-50 transition-colors user-row" data-user-id="<?= e($account->id) ?>" data-role="<?= e(strtoupper($accountRole)) ?>" data-status="<?= e(strtoupper($accountStatus)) ?>">
                  <td class="py-3 px-4 text-center"><input type="checkbox" <?= (int) $account->id === (int) $user->id ? 'disabled' : '' ?> class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500"/></td>
                  <td class="py-3 px-3 font-mono text-xs font-semibold text-blue-600"><?= e($account->id) ?></td>
                  <td class="py-3 px-4"><div class="flex items-center gap-3"><div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center"><?= e(mb_strtoupper(mb_substr($accountName, 0, 2))) ?></div><div class="flex flex-col min-w-0"><a href="<?= e(route('admin.page', ['page' => 'account-detail', 'id' => $account->id])) ?>" class="truncate font-semibold text-slate-900 hover:text-blue-700"><?= e($accountName) ?></a><span class="truncate text-xs text-slate-400"><?= e($account->email) ?></span></div></div></td>
                  <td class="py-3 px-3 text-xs"><?= e(match ($accountRole) { 'candidate' => 'Ứng viên', 'employer' => 'Nhà tuyển dụng', 'admin' => 'Quản trị viên', 'mod' => 'Kiểm duyệt viên', default => $accountRole }) ?></td>
                  <td class="py-3 px-3 text-xs text-slate-500"><?= e(\Illuminate\Support\Carbon::parse($account->updated_at ?: $account->created_at)->format('d/m/Y H:i')) ?></td>
                  <td class="py-3 px-3"><span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium <?= $accountStatus === 'blocked' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-50 text-emerald-700' ?>"><?= e($accountStatus === 'blocked' ? 'Bị khóa' : 'Hoạt động') ?></span></td>
                  <td class="py-3 px-4 text-right"><div class="flex items-center justify-end gap-1">
                    <?php if ((int) $account->id !== (int) $user->id): ?>
                      <form action="<?= e(route('admin.users.role', $account->id)) ?>" method="POST" class="flex items-center gap-1.5"><?= csrf_field() ?><?= method_field('PATCH') ?><select name="role" aria-label="Vai trò" class="admin-action-select max-w-32 py-1.5 text-[11px]"><?php foreach (['candidate' => 'Ứng viên', 'employer' => 'Nhà tuyển dụng', 'mod' => 'Kiểm duyệt', 'admin' => 'Quản trị'] as $roleValue => $roleLabel): ?><option value="<?= e($roleValue) ?>" <?= $accountRole === $roleValue ? 'selected' : '' ?>><?= e($roleLabel) ?></option><?php endforeach; ?></select><button type="submit" class="admin-action-icon h-8 w-8" title="Lưu vai trò" aria-label="Lưu vai trò"><span class="material-symbols-outlined text-base">check</span></button></form>
                      <form action="<?= e(route('admin.users.status', $account->id)) ?>" method="POST"><?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="<?= $accountStatus === 'blocked' ? 'active' : 'blocked' ?>"><button type="submit" class="admin-action-icon <?= $accountStatus === 'blocked' ? '' : 'admin-action-icon--danger' ?>" title="<?= $accountStatus === 'blocked' ? 'Mở khóa tài khoản' : 'Khóa tài khoản' ?>" aria-label="<?= $accountStatus === 'blocked' ? 'Mở khóa tài khoản' : 'Khóa tài khoản' ?>"><span class="material-symbols-outlined text-base"><?= $accountStatus === 'blocked' ? 'lock_open' : 'block' ?></span></button></form>
                    <?php endif; ?>
                  </div></td>
                </tr>
              <?php endforeach; ?>
              <?php if (false): ?>
              <!-- Row 1 -->
              <tr class="hover:bg-slate-50 transition-colors user-row" data-role="CANDIDATE" data-status="ACTIVE">
                <td class="py-3 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3 px-3 font-mono text-xs font-semibold text-blue-600">1</td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">TN</div>
                    <div class="flex flex-col min-w-0">
                      <span class="font-semibold text-slate-900 truncate">Trần Nhật Nam</span>
                      <span class="text-xs text-slate-400 truncate">nam.tran.dev@gmail.com</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">Ứng viên</span>
                </td>
                <td class="py-3 px-3 text-xs text-slate-500">10 phút trước</td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hoạt động
                  </span>
                </td>
                <td class="py-3 px-4 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <button onclick="openRoleModal('USR-1089', 'Trần Nhật Nam', 'CANDIDATE')" title="Đổi quyền" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">manage_accounts</span>
                    </button>
                    <button onclick="openLockModal('USR-1089', 'Trần Nhật Nam')" title="Khóa tài khoản" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">lock</span>
                    </button>
                    <button onclick="resetUserPassword('USR-1089')" title="Reset Password" class="p-1.5 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">key</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 2 -->
              <tr class="hover:bg-slate-50 transition-colors user-row" data-role="EMPLOYER" data-status="ACTIVE">
                <td class="py-3 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3 px-3 font-mono text-xs font-semibold text-blue-600">2</td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0">FPT</div>
                    <div class="flex flex-col min-w-0">
                      <span class="font-semibold text-slate-900 truncate">Lê Hoàng Quân (HR FPT)</span>
                      <span class="text-xs text-slate-400 truncate">quanlh.recruitment@fpt.com</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">Nhà tuyển dụng</span>
                </td>
                <td class="py-3 px-3 text-xs text-slate-500">2 giờ trước</td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hoạt động
                  </span>
                </td>
                <td class="py-3 px-4 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <button onclick="openRoleModal('USR-1088', 'Lê Hoàng Quân', 'EMPLOYER')" title="Đổi quyền" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">manage_accounts</span>
                    </button>
                    <button onclick="openLockModal('USR-1088', 'Lê Hoàng Quân')" title="Khóa tài khoản" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">lock</span>
                    </button>
                    <button onclick="resetUserPassword('USR-1088')" title="Reset Password" class="p-1.5 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">key</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 3 (Blocked) -->
              <tr class="hover:bg-slate-50 transition-colors bg-rose-50/40 user-row" data-role="EMPLOYER" data-status="BLOCKED">
                <td class="py-3 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3 px-3 font-mono text-xs font-semibold text-rose-600">3</td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-rose-100 text-rose-700 font-bold text-xs flex items-center justify-center shrink-0">VT</div>
                    <div class="flex flex-col min-w-0">
                      <span class="font-semibold text-slate-900 line-through truncate">Vũ Tiến Dũng</span>
                      <span class="text-xs text-slate-400 truncate">tiendung.crypto.hr@gmail.com</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">Nhà tuyển dụng</span>
                </td>
                <td class="py-3 px-3 text-xs text-rose-500 font-medium">Khóa ngày 14/10</td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-700 border border-rose-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Bị khóa
                  </span>
                </td>
                <td class="py-3 px-4 text-right">
                  <button onclick="openUnlockModal('USR-1082', 'Vũ Tiến Dũng')" class="px-2.5 py-1 rounded bg-slate-100 text-blue-600 hover:bg-blue-600 hover:text-white transition-colors text-xs font-semibold">
                    Mở khóa
                  </button>
                </td>
              </tr>

              <!-- Row 4 -->
              <tr class="hover:bg-slate-50 transition-colors user-row" data-role="MOD" data-status="ACTIVE">
                <td class="py-3 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3 px-3 font-mono text-xs font-semibold text-blue-600">4</td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 font-bold text-xs flex items-center justify-center shrink-0">HM</div>
                    <div class="flex flex-col min-w-0">
                      <span class="font-semibold text-slate-900 truncate">Hoàng Thị Mai</span>
                      <span class="text-xs text-slate-400 truncate">mai.hoang@ArchHire.internal.vn</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">Moderator</span>
                </td>
                <td class="py-3 px-3 text-xs text-slate-500">Hôm qua, 18:20</td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hoạt động
                  </span>
                </td>
                <td class="py-3 px-4 text-right">
                  <div class="flex items-center justify-end gap-1">
                    <button onclick="openRoleModal('USR-1070', 'Hoàng Thị Mai', 'MOD')" title="Đổi quyền" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">manage_accounts</span>
                    </button>
                    <button onclick="openLockModal('USR-1070', 'Hoàng Thị Mai')" title="Khóa tài khoản" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-slate-100 rounded-lg transition-colors">
                      <span class="material-symbols-outlined text-[18px]">lock</span>
                    </button>
                  </div>
                </td>
              </tr>

              <!-- Row 5 (Root Admin Protected) -->
              <tr class="hover:bg-slate-50 transition-colors user-row" data-role="ADMIN" data-status="ACTIVE">
                <td class="py-3 px-4 text-center">
                  <input type="checkbox" disabled class="rounded border-slate-200 cursor-not-allowed opacity-40"/>
                </td>
                <td class="py-3 px-3 font-mono text-xs font-semibold text-blue-900">5</td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-900 text-white font-bold text-xs flex items-center justify-center shrink-0">NA</div>
                    <div class="flex flex-col min-w-0">
                      <div class="flex items-center gap-1.5">
                        <span class="font-bold text-slate-900 truncate">Nguyễn Văn A</span>
                        <span class="bg-blue-100 text-blue-800 text-[9px] font-bold px-1.5 py-0.5 rounded">ROOT</span>
                      </div>
                      <span class="text-xs text-slate-400 truncate">root.admin@ArchHire.vn</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-900 text-white">System Admin</span>
                </td>
                <td class="py-3 px-3 text-xs text-blue-600 font-semibold">Đang trực tuyến</td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hoạt động
                  </span>
                </td>
                <td class="py-3 px-4 text-right">
                  <span class="text-xs text-slate-400 italic">Hệ thống bảo vệ</span>
                </td>
              </tr>

              <!-- Row 6 (Pending) -->
              <tr class="hover:bg-slate-50 transition-colors user-row" data-role="CANDIDATE" data-status="PENDING">
                <td class="py-3 px-4 text-center">
                  <input onchange="updateSelectedCount()" type="checkbox" class="row-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"/>
                </td>
                <td class="py-3 px-3 font-mono text-xs font-semibold text-blue-600">6</td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 font-bold text-xs flex items-center justify-center shrink-0">ĐK</div>
                    <div class="flex flex-col min-w-0">
                      <span class="font-semibold text-slate-900 truncate">Đỗ Kim Ngân</span>
                      <span class="text-xs text-slate-400 truncate">ngan.dokim99@gmail.com</span>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">Ứng viên</span>
                </td>
                <td class="py-3 px-3 text-xs text-slate-400">Chưa đăng nhập</td>
                <td class="py-3 px-3">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Chờ kích hoạt
                  </span>
                </td>
                <td class="py-3 px-4 text-right">
                  <button onclick="manualActivateUser('USR-1065')" class="px-2.5 py-1 rounded bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-colors text-xs font-semibold">
                    Kích hoạt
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
            Hiển thị <strong class="text-slate-800">1 - 6</strong> trên tổng số <strong class="text-slate-800">15,420</strong> người dùng
          </div>

          <div class="flex items-center gap-1">
            <button class="p-1 rounded border border-slate-200 bg-white text-slate-400 hover:text-slate-700 disabled:opacity-50" disabled>
              <span class="material-symbols-outlined text-base">chevron_left</span>
            </button>
            <button class="w-7 h-7 rounded border border-blue-600 bg-blue-600 text-white font-bold">1</button>
            <button class="w-7 h-7 rounded border border-slate-200 bg-white text-slate-700 hover:bg-slate-100">2</button>
            <button class="w-7 h-7 rounded border border-slate-200 bg-white text-slate-700 hover:bg-slate-100">3</button>
            <span class="px-1 text-slate-400">...</span>
            <button class="p-1 rounded border border-slate-200 bg-white text-slate-700 hover:bg-slate-100">
              <span class="material-symbols-outlined text-base">chevron_right</span>
            </button>
          </div>
        </div>
      </div>

    </main>
  </div>

  <!-- MODAL: CREATE ACCOUNT -->
  <div id="create-account-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-xl max-w-lg w-full shadow-2xl overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-150">
      <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
        <h3 class="font-bold text-base flex items-center gap-2">
          <span class="material-symbols-outlined text-[20px]">person_add</span>
          Tạo tài khoản quản trị / nội bộ
        </h3>
        <button onclick="closeModal('create-account-modal')" class="text-slate-400 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form action="<?= e(route('admin.users.store')) ?>" method="POST" class="p-6 space-y-4 text-sm">
        <?= csrf_field() ?>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Họ và tên <span class="text-rose-500">*</span></label>
          <input type="text" name="name" required maxlength="255" placeholder="Nguyễn Văn Bình" class="w-full border border-slate-300 rounded-lg px-3 py-2 outline-none focus:border-blue-500"/>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Email công vụ <span class="text-rose-500">*</span></label>
          <input type="email" name="email" required maxlength="255" placeholder="binh.nguyen@ArchHire.vn" class="w-full border border-slate-300 rounded-lg px-3 py-2 outline-none focus:border-blue-500"/>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Phân quyền chức vụ (RBAC) <span class="text-rose-500">*</span></label>
          <select name="role" required class="w-full border border-slate-300 rounded-lg px-3 py-2 outline-none focus:border-blue-500">
            <option value="mod">Kiểm duyệt viên (Moderator)</option>
            <option value="admin">Quản trị viên (System Admin)</option>
          </select>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Mật khẩu khởi tạo (tối thiểu 12 ký tự)</label>
          <input type="password" name="password" minlength="12" required autocomplete="new-password" class="w-full border border-slate-300 rounded-lg px-3 py-2 outline-none focus:border-blue-500"/>
          <input type="password" name="password_confirmation" minlength="12" required autocomplete="new-password" placeholder="Nhập lại mật khẩu" class="mt-2 w-full border border-slate-300 rounded-lg px-3 py-2 outline-none focus:border-blue-500"/>
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button type="button" onclick="closeModal('create-account-modal')" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50">Hủy</button>
          <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-sm">Tạo tài khoản</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: LOCK ACCOUNT -->
  <div id="lock-account-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-xl max-w-md w-full shadow-2xl overflow-hidden flex flex-col">
      <div class="px-6 py-4 bg-rose-600 text-white flex items-center justify-between">
        <h3 class="font-bold text-base flex items-center gap-2">
          <span class="material-symbols-outlined text-[20px]">gavel</span>
          Khóa & Tạm dừng tài khoản
        </h3>
        <button onclick="closeModal('lock-account-modal')" class="text-rose-200 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <div class="p-6 space-y-4 text-sm">
        <p class="text-slate-600">Bạn đang thực hiện khóa tài khoản <strong id="lock-modal-target-user" class="text-slate-900">#USR-xxxx</strong>. Người dùng sẽ bị hủy phiên làm việc ngay lập tức.</p>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Lý do khóa <span class="text-rose-500">*</span></label>
          <select class="w-full border border-slate-300 rounded-lg px-3 py-2 outline-none focus:border-rose-500">
            <option value="SPAM">Đăng tin rác / Quảng cáo trái phép</option>
            <option value="FAKE">Giả mạo doanh nghiệp / Thông tin sai sự thật</option>
            <option value="POLICY">Vi phạm điều khoản cộng đồng</option>
          </select>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Thời hạn đình chỉ</label>
          <div class="grid grid-cols-3 gap-2">
            <label class="p-2 border rounded-lg flex items-center gap-2 text-xs cursor-pointer hover:bg-slate-50"><input type="radio" name="dur" value="7"/> 7 ngày</label>
            <label class="p-2 border rounded-lg flex items-center gap-2 text-xs cursor-pointer hover:bg-slate-50"><input type="radio" name="dur" value="30"/> 30 ngày</label>
            <label class="p-2 border rounded-lg flex items-center gap-2 text-xs cursor-pointer hover:bg-slate-50"><input type="radio" name="dur" value="0" checked/> Vĩnh viễn</label>
          </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button type="button" onclick="closeModal('lock-account-modal')" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50">Hủy</button>
          <button type="button" onclick="confirmLockAccount()" class="px-5 py-2 rounded-lg bg-rose-600 text-white font-semibold hover:bg-rose-700 shadow-sm">Xác nhận khóa</button>
        </div>
      </div>
    </div>
  </div>

  <!-- MODAL: CHANGE ROLE -->
  <div id="role-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-xl max-w-md w-full shadow-2xl overflow-hidden flex flex-col">
      <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
        <h3 class="font-bold text-base flex items-center gap-2">
          <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
          Cập nhật Vai trò (RBAC)
        </h3>
        <button onclick="closeModal('role-modal')" class="text-slate-400 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <div class="p-6 space-y-4 text-sm">
        <div class="p-3 bg-slate-50 rounded-lg flex items-center gap-3 border border-slate-200">
          <div id="role-modal-avatar" class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center">U</div>
          <div>
            <div id="role-modal-name" class="font-bold text-slate-900">Người dùng</div>
            <div id="role-modal-id" class="text-xs text-slate-400">#USR-xxxx</div>
          </div>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-2">Chọn vai trò hệ thống mới:</label>
          <div class="space-y-2">
            <label class="flex items-center gap-3 p-2.5 border rounded-lg cursor-pointer hover:bg-slate-50">
              <input type="radio" name="rbac_role" value="CANDIDATE" class="text-blue-600"/>
              <div>
                <div class="font-semibold text-slate-800">Ứng viên (Candidate)</div>
                <div class="text-xs text-slate-400">Quyền tìm việc, nộp đơn & tạo CV</div>
              </div>
            </label>

            <label class="flex items-center gap-3 p-2.5 border rounded-lg cursor-pointer hover:bg-slate-50">
              <input type="radio" name="rbac_role" value="EMPLOYER" class="text-blue-600"/>
              <div>
                <div class="font-semibold text-slate-800">Nhà tuyển dụng (Employer)</div>
                <div class="text-xs text-slate-400">Quyền đăng tin & quản lý hồ sơ</div>
              </div>
            </label>

            <label class="flex items-center gap-3 p-2.5 border rounded-lg cursor-pointer hover:bg-slate-50">
              <input type="radio" name="rbac_role" value="MOD" class="text-blue-600"/>
              <div>
                <div class="font-semibold text-slate-800">Kiểm duyệt viên (Moderator)</div>
                <div class="text-xs text-slate-400">Duyệt tin đăng & hồ sơ doanh nghiệp</div>
              </div>
            </label>
          </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button type="button" onclick="closeModal('role-modal')" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50">Hủy</button>
          <button type="button" onclick="confirmRoleChange()" class="px-5 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-sm">Lưu thay đổi</button>
        </div>
      </div>
    </div>
  </div>

  <!-- JAVASCRIPT LOGIC -->
  <script>
    let activeRoleFilter = 'ALL';

    function openModal(id) {
      document.getElementById(id)?.classList.remove('hidden');
    }

    function closeModal(id) {
      document.getElementById(id)?.classList.add('hidden');
    }

    function openLockModal(userId, userName) {
      document.getElementById('lock-modal-target-user').innerText = `${userName} (${userId})`;
      openModal('lock-account-modal');
    }

    function openUnlockModal(userId, userName) {
      if (confirm(`Bạn có chắc chắn muốn mở khóa cho tài khoản ${userName} (${userId})?`)) {
        alert(`Đã mở khóa thành công tài khoản ${userId}.`);
      }
    }

    function openRoleModal(userId, userName, currentRole) {
      document.getElementById('role-modal-id').innerText = `#${userId}`;
      document.getElementById('role-modal-name').innerText = userName;
      document.getElementById('role-modal-avatar').innerText = userName.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase();

      document.querySelectorAll('input[name="rbac_role"]').forEach((radio) => {
        radio.checked = radio.value === currentRole;
      });

      openModal('role-modal');
    }

    function confirmLockAccount() {
      closeModal('lock-account-modal');
      alert('Đã kích hoạt khóa tài khoản thành công.');
    }

    function confirmRoleChange() {
      closeModal('role-modal');
      alert('Đã cập nhật phân quyền người dùng thành công.');
    }

    function resetUserPassword(userId) {
      if (confirm(`Gửi email đặt lại mật khẩu đến tài khoản ${userId}?`)) {
        alert(`Đã gửi email khôi phục mật khẩu tới ${userId}.`);
      }
    }

    function manualActivateUser(userId) {
      if (confirm(`Kích hoạt tài khoản ${userId}?`)) {
        alert(`Tài khoản ${userId} đã chuyển sang trạng thái Hoạt động.`);
      }
    }

    function handleCreateAccount(e) {
      e.preventDefault();
      closeModal('create-account-modal');
      alert('Khởi tạo tài khoản nội bộ thành công!');
    }

    function handleExportData() {
      const rows = [...document.querySelectorAll('#user-table-body .user-row')].map(row =>
        [...row.cells].slice(1, 6).map(cell => `"${cell.innerText.trim().replaceAll('"', '""')}"`).join(',')
      );
      const blob = new Blob(["\uFEFFMã ID,Người dùng,Vai trò,Cập nhật,Trạng thái\n" + rows.join('\n')], { type: 'text/csv;charset=utf-8' });
      const downloadUrl = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = downloadUrl;
      link.download = 'archhire-users.csv';
      link.click();
      URL.revokeObjectURL(downloadUrl);
    }

    // Table Select All Checkboxes
    function toggleSelectAll(master) {
      document.querySelectorAll('.row-checkbox:not(:disabled)').forEach(cb => cb.checked = master.checked);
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

    function handleBulkLock() {
      const selectedIds = [...document.querySelectorAll('.row-checkbox:checked')]
        .map(checkbox => checkbox.closest('.user-row')?.dataset.userId)
        .filter(Boolean);
      if (!selectedIds.length || !confirm(`Bạn có chắc muốn đình chỉ ${selectedIds.length} tài khoản đã chọn?`)) return;
      submitBulkAction('/admin/users/bulk-status', 'user_ids[]', selectedIds, { status: 'blocked' });
    }

    function submitBulkAction(url, idField, ids, fields) {
      const token = document.querySelector('input[name="_token"]')?.value;
      if (!token) {
        window.alert('Không tìm thấy mã bảo vệ biểu mẫu. Hãy tải lại trang và thử lại.');
        return;
      }
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = url;
      const values = { _token: token, ...fields };
      Object.entries(values).forEach(([name, value]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        form.append(input);
      });
      ids.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = idField;
        input.value = id;
        form.append(input);
      });
      document.body.append(form);
      form.submit();
    }

    // Filtering Logic
    function filterByRole(role, btn) {
      activeRoleFilter = role;
      document.querySelectorAll('.role-pill').forEach(b => {
        b.classList.remove('bg-blue-600', 'text-white', 'font-semibold');
        b.classList.add('text-slate-600', 'hover:bg-slate-100', 'font-medium');
      });
      btn.classList.add('bg-blue-600', 'text-white', 'font-semibold');
      btn.classList.remove('text-slate-600', 'hover:bg-slate-100');
      filterTable();
    }

    function filterTable() {
      const searchValue = document.getElementById('user-search-input').value.toLowerCase();
      const statusValue = document.getElementById('status-select').value;
      const rows = document.querySelectorAll('.user-row');

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const role = row.getAttribute('data-role');
        const status = row.getAttribute('data-status');

        const matchesSearch = text.includes(searchValue);
        const matchesRole = activeRoleFilter === 'ALL' || role === activeRoleFilter;
        const matchesStatus = statusValue === 'ALL' || status === statusValue;

        if (matchesSearch && matchesRole && matchesStatus) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }
  </script>
</body>
</html>