<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Admin Portal | Bảng Điều Khiển Quản Trị Hệ Thống</title>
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
    .status-badge { display: inline-flex; align-items: center; gap: 0.35rem; border-radius: 9999px; padding: 0.2rem 0.65rem; font-size: 0.75rem; font-weight: 600; white-space: nowrap; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

  <!-- SIDEBAR NAVIGATION CHUNG -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <span>Bảng điều khiển</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Tổng quan Admin</span>
      </div>

      <div class="flex items-center gap-4">
        <div class="hidden sm:flex items-center gap-2 px-3 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-xs font-semibold">
          <span class="material-symbols-outlined text-sm">database</span>
          <span>Số liệu từ hệ thống</span>
        </div>

        <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

        <a id="notifications-btn" href="notifications.php" aria-label="Mở thông báo" class="relative p-2 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <?php if ($unreadNotifications > 0): ?><span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white"><?= e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?></span><?php endif; ?>
        </a>

        <div class="h-6 w-px bg-slate-200"></div>

        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="p-8 space-y-6 max-w-7xl mx-auto w-full">
      
      <!-- WELCOME HERO BANNER FOR ADMIN -->
      <div class="bg-slate-900 text-white p-6 rounded-2xl shadow-md flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative overflow-hidden">
        <div class="space-y-2 z-10">
          <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-md bg-blue-500/20 text-blue-400 font-bold text-xs border border-blue-500/30">ADMINSTRATION</span>
          </div>
          <h1 class="text-2xl font-bold tracking-tight">Xin chào, <?= e($user->name) ?>!</h1>
          <p class="text-slate-300 text-xs max-w-2xl leading-relaxed">
            Hôm nay hệ thống có <strong class="text-amber-400"><?= e($stats['pending_jobs']) ?> tin tuyển dụng</strong> và <strong class="text-amber-400"><?= e($stats['pending_companies']) ?> doanh nghiệp</strong> chờ kiểm duyệt pháp lý.
             <!-- AI Guard đã tự động xử lý 182 tin hợp lệ. -->
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 z-10 shrink-0">
          <button onclick="openSystemNoticeModal()" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold transition-all shadow-md">
            <span class="material-symbols-outlined text-[18px]">campaign</span>
            <span>Phát Thông Báo Sàn</span>
          </button>
        </div>

        <!-- Decorative BG Glow -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
      </div>

      <!-- METRICS THỐNG KÊ TOÀN HỆ THỐNG (4 KPI CARDS) -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Metric 1: Doanh nghiệp -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Doanh nghiệp trên sàn</span>
            <div class="text-2xl font-bold text-slate-900 mt-1"><?= e($stats['companies']) ?></div>
            <div class="text-xs text-amber-600 font-semibold mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">pending</span> <?= e($stats['pending_companies']) ?> hồ sơ chờ xác thực
            </div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">domain</span>
          </div>
        </div>

        <!-- Metric 2: Tin tuyển dụng -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tin đăng toàn hệ thống</span>
            <div class="text-2xl font-bold text-slate-900 mt-1"><?= e($stats['jobs']) ?></div>
            <div class="text-xs text-rose-600 font-semibold mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">priority_high</span> <?= e($stats['pending_jobs']) ?> tin chờ kiểm duyệt
            </div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">work</span>
          </div>
        </div>

        <!-- Metric 3: Ứng viên & CV -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Ứng viên đã đăng ký</span>
            <div class="text-2xl font-bold text-slate-900 mt-1"><?= e($stats['candidates']) ?></div>
            <div class="text-xs text-emerald-600 font-semibold mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">trending_up</span> +<?= e($stats['new_candidates_month']) ?> ứng viên trong tháng này
            </div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">groups</span>
          </div>
        </div>

        <!-- Metric 4: An toàn & Báo cáo vi phạm -->
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Cảnh báo vi phạm sàn</span>
            <div class="text-2xl font-bold text-rose-600 mt-1"><?= e($stats['flagged_jobs']) ?> tin</div>
            <div class="text-xs text-slate-500 mt-1">Tin đã bị từ chối kiểm duyệt</div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">gavel</span>
          </div>
        </div>

      </div>

      <!-- NỘI DUNG CHÍNH: HÀNG CHỜ XỬ LÝ VÀ NHẬT KÝ ADMIN (GRID 12 COLS) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Cột trái: TRUNG TÂM XỬ LÝ KIỂM DUYỆT KHẨN CẤP (8 Cols) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
          
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
              <h2 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-600">assignment_late</span>
                Hàng chờ xử lý khẩn cấp 
              </h2>
              <!-- <p class="text-xs text-slate-500 mt-0.5">Danh sách yêu cầu quản trị viên duyệt thủ công trước khi hiển thị công khai.</p> -->
            </div>

            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-lg text-xs">
              <a href="moderation.php" class="admin-tab-btn px-3 py-1.5 rounded-md font-semibold bg-white text-slate-900 shadow-sm transition-all">Tin duyệt (<?= e($stats['pending_jobs']) ?>)</a>
              <a href="verify-companies.php" class="admin-tab-btn px-3 py-1.5 rounded-md font-medium text-slate-600 hover:text-slate-900 transition-all">Doanh nghiệp (<?= e($stats['pending_companies']) ?>)</a>
              <span class="px-3 py-1.5 rounded-md font-medium text-slate-600">Tin từ chối (<?= e($stats['flagged_jobs']) ?>)</span>
            </div>
          </div>

          <!-- BẢNG DỮ LIỆU CẦN DUYỆT (TIN TUYỂN DỤNG) -->
          <div id="tab-content-jobs" class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
              <thead>
                <tr class="bg-slate-50 text-slate-500 font-semibold text-xs uppercase tracking-wider border-b border-slate-200">
                  <th class="py-3 px-3">Tin đăng & Doanh nghiệp</th>
                  <th class="py-3 px-3">Mức lương</th>
                  <th class="py-3 px-3">Trạng thái</th>
                  <th class="py-3 px-3 text-right">Thao tác duyệt</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-slate-700">
                <?php foreach ($pendingJobs as $pendingJob): ?>
                  <?php $pendingJobStatusLabel = $pendingJob->status === 'reviewing' ? 'Đang xem xét' : 'Chờ duyệt'; ?>
                  <tr class="hover:bg-slate-50"><td class="py-3 px-3"><strong><?= e($pendingJob->title) ?></strong><span class="block text-xs text-slate-500"><?= e($pendingJob->company_name) ?></span></td><td class="py-3 px-3 text-xs"><?= $pendingJob->salary_min || $pendingJob->salary_max ? e(number_format((float) $pendingJob->salary_min, 0, ',', '.').' - '.number_format((float) $pendingJob->salary_max, 0, ',', '.').' VNĐ') : 'Thỏa thuận' ?></td><td class="py-3 px-3"><span class="rounded-full bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700"><?= e($pendingJobStatusLabel) ?></span></td><td class="py-3 px-3 text-right"><form action="<?= e(route('admin.jobs.moderate', $pendingJob->id)) ?>" method="POST" class="inline"><?= csrf_field() ?><?= method_field('PATCH') ?><input type="hidden" name="status" value="approved"><button type="submit" class="admin-action-link" title="Duyệt tin"><span class="material-symbols-outlined text-base">check_circle</span><span>Duyệt</span></button></form></td></tr>
                <?php endforeach; ?>
                <?php if ($pendingJobs->isEmpty()): ?><tr><td colspan="4" class="px-3 py-8 text-center text-sm text-slate-500">Không có tin tuyển dụng đang chờ duyệt.</td></tr><?php endif; ?>
                <?php if (false): ?>
                
                <!-- Item 1 -->
                <tr class="hover:bg-slate-50 transition-colors">
                  <td class="py-3.5 px-3">
                    <div class="font-bold text-slate-900 hover:text-blue-600 cursor-pointer text-xs" onclick="window.location.href='moderation.php'">
                      Principal Golang Backend Architect
                    </div>
                    <div class="text-[11px] text-slate-500 mt-0.5">VinaFintech Solution JSC • Đăng 20 phút trước</div>
                  </td>
                  <td class="py-3.5 px-3 font-bold text-slate-900 text-xs">$3,200 - $4,800</td>
                  <td class="py-3.5 px-3">
                    <span class="status-badge bg-emerald-50 text-emerald-700 border border-emerald-200">
                      <span class="material-symbols-outlined text-[14px]">check_circle</span> An toàn 100%
                    </span>
                  </td>
                  <td class="py-3.5 px-3 text-right whitespace-nowrap">
                    <button onclick="quickApprove(this, 'tin Golang Architect')" class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-semibold text-xs transition-colors">Duyệt ngay</button>
                    <button onclick="quickReject(this, 'tin Golang Architect')" class="px-2.5 py-1 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-600 rounded-md font-semibold text-xs transition-colors ml-1">Từ chối</button>
                  </td>
                </tr>

                <!-- Item 2 -->
                <tr class="hover:bg-slate-50 transition-colors">
                  <td class="py-3.5 px-3">
                    <div class="font-bold text-slate-900 hover:text-blue-600 cursor-pointer text-xs" onclick="window.location.href='moderation.php'">
                      Junior/Middle Python AI Agent Developer
                    </div>
                    <div class="text-[11px] text-slate-500 mt-0.5">Nexus AI Global Lab • Đăng 1 giờ trước</div>
                  </td>
                  <td class="py-3.5 px-3 font-bold text-blue-600 text-xs">60 - 95 Triệu VNĐ</td>
                  <td class="py-3.5 px-3">
                    <span class="status-badge bg-amber-50 text-amber-700 border border-amber-200">
                      <span class="material-symbols-outlined text-[14px]">warning</span> Lương bất thường
                    </span>
                  </td>
                  <td class="py-3.5 px-3 text-right whitespace-nowrap">
                    <button onclick="quickApprove(this, 'tin Python AI')" class="px-2.5 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-md font-semibold text-xs transition-colors">Duyệt ngay</button>
                    <button onclick="quickReject(this, 'tin Python AI')" class="px-2.5 py-1 bg-slate-100 hover:bg-rose-50 hover:text-rose-600 text-slate-600 rounded-md font-semibold text-xs transition-colors ml-1">Từ chối</button>
                  </td>
                </tr>

                <!-- Item 3 -->
                <tr class="hover:bg-slate-50 transition-colors bg-rose-50/30">
                  <td class="py-3.5 px-3">
                    <div class="font-bold text-rose-600 line-through text-xs">
                      Lập trình viên IT Part-time Nhập liệu
                    </div>
                    <div class="text-[11px] text-slate-500 mt-0.5">Tập đoàn FinInvest Tech • Chứa link Telegram ngoài</div>
                  </td>
                  <td class="py-3.5 px-3 font-bold text-rose-600 text-xs">500k - 2 Tr/Ngày</td>
                  <td class="py-3.5 px-3">
                    <span class="status-badge bg-rose-100 text-rose-700 border border-rose-200">
                      <span class="material-symbols-outlined text-[14px]">dangerous</span> Vi phạm quy chế
                    </span>
                  </td>
                  <td class="py-3.5 px-3 text-right whitespace-nowrap">
                    <button onclick="quickReject(this, 'tin Part-time Nhập liệu')" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-md font-semibold text-xs transition-colors">Khóa tin ngay</button>
                  </td>
                </tr>

                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <div class="pt-2 text-right">
            <a href="moderation.php" class="text-xs font-bold text-blue-600 hover:underline inline-flex items-center gap-1">
              <span>Xem toàn bộ <?= e($stats['pending_jobs']) ?> tin trong trang kiểm duyệt</span>
              <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
          </div>

        </div>

        <!-- Cột phải: TRẠNG THÁI AI GUARD & NHẬT KÝ ADMIN (4 Cols) -->
        <div class="lg:col-span-4 space-y-6">
          
          <!-- Box Status System & AI Guard -->
          <!-- <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
              <h3 class="font-bold text-slate-900 text-sm flex items-center gap-1.5">
                <span class="material-symbols-outlined text-blue-600 text-[20px]">security</span>
                AI Moderation Guard
              </h3>
              <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">ACTIVE</span>
            </div> -->
<!-- 
            <div class="space-y-3 text-xs">
              <div class="flex justify-between items-center">
                <span class="text-slate-600">Độ chính xác lọc tin tự động:</span>
                <strong class="text-slate-900 font-mono">99.4%</strong>
              </div>
              <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                <div class="bg-blue-600 h-full rounded-full" style="width: 99.4%;"></div>
              </div>

              <div class="flex justify-between items-center pt-1">
                <span class="text-slate-600">Thời gian quét TB/Tin đăng:</span>
                <strong class="text-emerald-600 font-mono">1.2 giây</strong>
              </div> -->
<!-- 
              <div class="p-3 bg-slate-50 rounded-lg border border-slate-200 text-slate-600 leading-relaxed text-[11px] space-y-1">
                <div class="font-semibold text-slate-800 flex items-center gap-1">
                  <span class="material-symbols-outlined text-blue-600 text-[14px]">info</span> Quy tắc chống Lừa đảo (Anti-Scam)
                </div>
                <p>Tự động phát hiện & chặn các từ khóa: <em>nạp tiền, cọc thẻ, Telegram riêng, nhập liệu gõ máy</em>.</p>
              </div>
            </div>
          </div> -->

          <!-- Nhật ký thao tác Admin gần nhất (Audit Trail) -->
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
              <h3 class="font-bold text-slate-900 text-sm flex items-center gap-1.5">
                <span class="material-symbols-outlined text-slate-500 text-[20px]">history</span>
                Nhật ký Quản trị gần đây
              </h3>
            </div>

            <div class="space-y-3 text-xs">
              <?php foreach ($recentActivity as $activity): ?>
                <div class="flex items-start gap-2.5 pb-2.5 border-b border-slate-100"><div class="w-2 h-2 rounded-full bg-blue-600 mt-1.5 shrink-0"></div><div><p class="text-slate-800 font-semibold"><?= e($activity->title) ?></p><span class="text-slate-400 text-[11px]"><?= e($activity->message) ?> · <?= e(\Illuminate\Support\Carbon::parse($activity->created_at)->diffForHumans()) ?></span></div></div>
              <?php endforeach; ?>
              <?php if ($recentActivity->isEmpty()): ?><p class="text-xs text-slate-500">Chưa có hoạt động được lưu.</p><?php endif; ?>
              <?php if (false): ?>
              <div class="flex items-start gap-2.5 pb-2.5 border-b border-slate-100">
                <div class="w-2 h-2 rounded-full bg-blue-600 mt-1.5 shrink-0"></div>
                <div>
                  <p class="text-slate-800 font-semibold">Admin Nguyễn Văn A đã duyệt GPKD</p>
                  <span class="text-slate-400 text-[11px]">Công ty VinaFintech • 10 phút trước</span>
                </div>
              </div>

              <div class="flex items-start gap-2.5 pb-2.5 border-b border-slate-100">
                <div class="w-2 h-2 rounded-full bg-rose-600 mt-1.5 shrink-0"></div>
                <div>
                  <p class="text-slate-800 font-semibold">Khóa tài khoản NTD vi phạm</p>
                  <span class="text-slate-400 text-[11px]">FinInvest Tech Fake • 45 phút trước</span>
                </div>
              </div>

              <div class="flex items-start gap-2.5">
                <div class="w-2 h-2 rounded-full bg-emerald-600 mt-1.5 shrink-0"></div>
                <div>
                  <!-- <p class="text-slate-800 font-semibold">AI Guard tự động duyệt 45 tin</p> -->
                  <span class="text-slate-400 text-[11px]">Hệ thống • 2 giờ trước</span>
                </div>
              </div>
              <?php endif; ?>
            </div>
          </div>

        </div>

      </div>

    </main>
  </div>

  <!-- MODAL: PHÁT THÔNG BÁO TOÀN SÀN ARCHHIRE -->
  <div id="notice-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-xl max-w-lg w-full shadow-2xl overflow-hidden flex flex-col">
      <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
        <h3 class="font-bold text-base flex items-center gap-2">
          <span class="material-symbols-outlined text-amber-400">campaign</span>
          Phát Thông Báo Toàn Sàn ArchHire
        </h3>
        <button onclick="closeModal('notice-modal')" class="text-slate-400 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form action="<?= e(route('admin.notifications.broadcast')) ?>" method="POST" class="p-6 space-y-4 text-xs">
        <?= csrf_field() ?>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Đối tượng nhận thông báo:</label>
          <select name="audience" class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white cursor-pointer">
            <option value="all">Tất cả người dùng (Nhà tuyển dụng & Ứng viên)</option>
            <option value="employers">Chỉ Nhà tuyển dụng (Employers)</option>
            <option value="candidates">Chỉ Ứng viên IT (Candidates)</option>
          </select>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Tiêu đề thông báo <span class="text-rose-500">*</span></label>
          <input type="text" name="title" required maxlength="255" placeholder="VD: Cập nhật quy chế kiểm duyệt khung lương công khai" class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Nội dung thông báo chi tiết <span class="text-rose-500">*</span></label>
          <textarea name="message" rows="4" required maxlength="5000" placeholder="Nhập nội dung thông điệp gửi tới banner hệ thống..." class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"></textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
          <button type="button" onclick="closeModal('notice-modal')" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50">Hủy</button>
          <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-sm">Gửi thông báo ngay</button>
        </div>
      </form>
    </div>
  </div>

  <!-- JAVASCRIPT THAO TÁC -->
  <script>
    function openModal(id) { document.getElementById(id)?.classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id)?.classList.add('hidden'); }

    function openSystemNoticeModal() { openModal('notice-modal'); }

    function triggerAIRun() {
      alert('Hệ thống AI Moderation Guard đang tiến hành quét toàn bộ 24 tin đăng chờ duyệt...');
    }

    function quickApprove(btn, name) {
      const row = btn.closest('tr');
      if (confirm(`Xác nhận duyệt nhanh ${name}?`)) {
        row.style.opacity = '0.4';
        btn.disabled = true;
        btn.innerText = 'Đã duyệt';
        btn.className = 'px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-md font-semibold text-xs';
      }
    }

    function quickReject(btn, name) {
      const row = btn.closest('tr');
      if (confirm(`Xác nhận từ chối ${name}?`)) {
        row.style.display = 'none';
        alert(`Đã từ chối ${name}.`);
      }
    }

    function switchAdminTab(type, btn) {
      document.querySelectorAll('.admin-tab-btn').forEach(b => {
        b.classList.remove('bg-white', 'text-slate-900', 'shadow-sm', 'font-semibold');
        b.classList.add('text-slate-600', 'font-medium');
      });
      btn.classList.add('bg-white', 'text-slate-900', 'shadow-sm', 'font-semibold');
      btn.classList.remove('text-slate-600', 'font-medium');

      if (type !== 'JOBS') {
        alert(`Đang chuyển sang hàng chờ kiểm duyệt: ${type}.`);
      }
    }
  </script>
</body>
</html>