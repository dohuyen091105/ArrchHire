<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire IT - Quản Lý Đơn Ứng Tuyển</title>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <!-- Google Fonts & Material Symbols -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

  <!-- Tailwind CSS CDN & Design System Config -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#00236f",
            "primary-container": "#1e3a8a",
            "secondary": "#0051d5",
            "secondary-fixed": "#dbe1ff",
            "tertiary": "#002f38",
            "background": "#f9f9ff",
            "surface": "#f9f9ff",
            "surface-container-lowest": "#ffffff",
            "surface-container-low": "#f0f3ff",
            "surface-container": "#e7eeff",
            "surface-container-high": "#dee8ff",
            "on-surface": "#0e1c2f",
            "on-surface-variant": "#444651",
            "outline": "#757682",
            "outline-variant": "#c5c5d3",
            "error": "#ba1a1a"
          },
          fontFamily: {
            sans: ['Be Vietnam Pro', 'sans-serif']
          }
        }
      }
    };
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { display: none; }
    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      border-radius: 9999px;
      padding: 0.25rem 0.75rem;
      font-size: 0.75rem;
      font-weight: 600;
      white-space: nowrap;
    }
  </style>
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page bg-background font-sans text-on-surface antialiased min-h-screen flex">

  <!-- SIDEBAR NAVIGATION -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-0 md:pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-surface-container-lowest border-b border-outline-variant/30 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-on-surface-variant text-sm">
        <a href="jobs.php" class="hover:text-primary transition-colors">Ứng viên</a>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-primary font-semibold">Quản lý đơn ứng tuyển</span>
      </div>

      <div class="flex items-center gap-4">
        <button id="notifications-button" class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors" title="Thông báo">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
        </button>

        <div class="h-6 w-px bg-outline-variant/40"></div>

        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-6 p-4 sm:p-6 lg:p-8">
      <?php if (session('status') || $errors->any()): ?>
        <div role="status" class="rounded-lg border px-4 py-3 text-sm <?= $errors->any() ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' ?>"><?= e(session('status') ?? $errors->first()) ?></div>
      <?php endif; ?>

      <!-- BANNER & BREADCRUMB -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-primary tracking-tight">Danh sách đơn ứng tuyển</h1>
          <p class="text-sm text-on-surface-variant mt-1">Theo dõi tiến trình xét duyệt CV, lịch phỏng vấn và phản hồi từ nhà tuyển dụng.</p>
        </div>
        <a href="jobs.php" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-secondary text-white text-sm font-semibold hover:bg-primary transition-all shadow-sm self-start md:self-auto">
          <span class="material-symbols-outlined text-[18px]">search</span>
          Ứng tuyển việc làm mới
        </a>
      </div>

      <!-- CANDIDATE APPLICATION KPI METRICS -->
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <!-- Metric 1 -->
        <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Tổng đơn đã nộp</span>
            <div class="text-2xl font-bold text-primary mt-1" id="kpi-total"><?= $applications->count() ?></div>
            <div class="text-xs text-secondary font-medium mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">send</span> Hồ sơ đã gửi đi
            </div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-surface-container text-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">description</span>
          </div>
        </div>

        <!-- Metric 2 -->
        <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Đang xem xét</span>
            <div class="text-2xl font-bold text-blue-600 mt-1" id="kpi-reviewing"><?= $applications->where('status', 'reviewing')->count() ?></div>
            <div class="text-xs text-blue-600 font-medium mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">find_in_page</span> HR đang đánh giá
            </div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">pending_actions</span>
          </div>
        </div>

        <!-- Metric 3 -->
        <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Lịch phỏng vấn</span>
            <div class="text-2xl font-bold text-amber-600 mt-1" id="kpi-interview"><?= $applications->where('status', 'interview')->count() ?></div>
            <div class="text-xs text-amber-600 font-medium mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">event</span> Cần chuẩn bị
            </div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">event_available</span>
          </div>
        </div>

        <!-- Metric 4 -->
        <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
          <div>
            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Thành công / Offer</span>
            <div class="text-2xl font-bold text-emerald-600 mt-1" id="kpi-offer"><?= $applications->where('status', 'accepted')->count() ?></div>
            <div class="text-xs text-emerald-600 font-medium mt-1 flex items-center gap-1">
              <span class="material-symbols-outlined text-[14px]">verified</span> Trúng tuyển
            </div>
          </div>
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[24px]">workspace_premium</span>
          </div>
        </div>
      </section>

      <!-- FILTER TABS & SEARCH BAR -->
      <section class="bg-surface-container-lowest rounded-xl p-4 border border-outline-variant/30 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Filter Pills -->
        <div class="flex items-center gap-1.5 overflow-x-auto w-full md:w-auto pb-2 md:pb-0 scrollbar-none" id="filter-tabs">
          <button class="tab-btn active px-3.5 py-1.5 rounded-lg bg-primary text-white text-xs font-semibold shadow-sm transition-all whitespace-nowrap" data-status="all">
            Tất cả (<?= $applications->count() ?>)
          </button>
          <button class="tab-btn px-3.5 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container text-xs font-semibold transition-all whitespace-nowrap" data-status="pending">
            Chờ duyệt (<?= $applications->where('status', 'pending')->count() ?>)
          </button>
          <button class="tab-btn px-3.5 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container text-xs font-semibold transition-all whitespace-nowrap" data-status="reviewing">
            Đang xem xét (<?= $applications->where('status', 'reviewing')->count() ?>)
          </button>
          <button class="tab-btn px-3.5 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container text-xs font-semibold transition-all whitespace-nowrap" data-status="interview">
            Mời phỏng vấn (<?= $applications->where('status', 'interview')->count() ?>)
          </button>
          <button class="tab-btn px-3.5 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container text-xs font-semibold transition-all whitespace-nowrap" data-status="offer">
            Trúng tuyển (<?= $applications->where('status', 'accepted')->count() ?>)
          </button>
          <button class="tab-btn px-3.5 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container text-xs font-semibold transition-all whitespace-nowrap" data-status="rejected">
            Chưa phù hợp (<?= $applications->where('status', 'rejected')->count() ?>)
          </button>
          <button class="tab-btn px-3.5 py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:bg-surface-container text-xs font-semibold transition-all whitespace-nowrap" data-status="withdrawn">
            Đã hủy (<?= $applications->where('status', 'withdrawn')->count() ?>)
          </button>
        </div>

        <!-- Search Input -->
        <div class="relative w-full md:w-64 shrink-0">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
          <input id="search-input" type="text" placeholder="Tìm theo công ty, vị trí..." class="w-full bg-surface-container-low text-xs pl-9 pr-3 py-2 rounded-lg border border-transparent outline-none focus:border-secondary focus:bg-white transition-all"/>
        </div>
      </section>

      <!-- APPLICATIONS LIST TABLE -->
      <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-sm" id="applications-table">
            <thead>
              <tr class="bg-surface-container-low border-b border-outline-variant/30 text-on-surface-variant font-semibold text-xs">
                <th class="py-3.5 px-4">Vị trí & Công ty</th>
                <th class="py-3.5 px-4">Ngày ứng tuyển</th>
                <th class="py-3.5 px-4">CV đã gửi</th>
                <th class="py-3.5 px-4">Trạng thái</th>
                <th class="py-3.5 px-4">Ghi chú / Lịch hẹn</th>
                <th class="py-3.5 px-4 text-right">Thao tác</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/20">
              <?php if ($applications->isEmpty()): ?>
                <tr><td colspan="6" class="p-8 text-center text-sm text-slate-500">Bạn chưa gửi đơn ứng tuyển nào.</td></tr>
              <?php endif; ?>
              <?php foreach ($applications as $application): ?>
                <?php
                  [$statusLabel, $statusClasses] = match ($application->status) {
                      'pending' => ['Chờ duyệt', 'border-amber-200 bg-amber-50 text-amber-800'],
                      'reviewing' => ['Đang xem xét', 'border-blue-200 bg-blue-50 text-blue-800'],
                      'interview' => ['Mời phỏng vấn', 'border-violet-200 bg-violet-50 text-violet-800'],
                      'accepted' => ['Đã duyệt / Trúng tuyển', 'border-emerald-200 bg-emerald-50 text-emerald-800'],
                      'rejected' => ['Không được duyệt', 'border-rose-200 bg-rose-50 text-rose-800'],
                      'withdrawn' => ['Đã hủy', 'border-slate-200 bg-slate-100 text-slate-700'],
                      default => ['Đã gửi', 'border-slate-200 bg-slate-100 text-slate-700'],
                  };
                  $filterStatus = $application->status === 'accepted' ? 'offer' : $application->status;
                  $interviewNote = $application->interview_at
                      ? 'Lịch phỏng vấn: '.\Illuminate\Support\Carbon::parse($application->interview_at)->format('d/m/Y H:i').($application->meeting_url ? ' · '.$application->meeting_url : '')
                      : ($application->interview_location ?? 'Đơn ứng tuyển đã được gửi.');
                ?>
                <tr class="application-row hover:bg-surface-container-low/50 transition-colors" data-status="<?= e($filterStatus) ?>" data-search="<?= e(strtolower($application->job_title.' '.$application->company_name)) ?>">
                  <td class="py-4 px-4 min-w-[240px]">
                    <a href="/views/candidate/job-detail.php?id=<?= e($application->job_id) ?>" class="font-bold text-on-surface hover:text-secondary"><?= e($application->job_title) ?></a>
                    <p class="mt-1 text-xs text-on-surface-variant"><?= e($application->company_name ?? 'Nhà tuyển dụng') ?> · <?= e($application->location ?? '') ?></p>
                  </td>
                  <td class="whitespace-nowrap px-4 py-4 text-xs text-on-surface-variant"><?= e(\Illuminate\Support\Carbon::parse($application->applied_at)->format('d/m/Y')) ?></td>
                  <td class="px-4 py-4 text-xs"><?= $application->cv_name ? e($application->cv_name) : 'CV đã gửi' ?></td>
                  <td class="px-4 py-4"><span class="status-badge rounded-full border px-2 py-1 text-xs <?= e($statusClasses) ?>"><?= e($statusLabel) ?></span></td>
                  <td class="max-w-[220px] px-4 py-4 text-xs text-on-surface-variant"><?= e($interviewNote) ?></td>
                  <td class="whitespace-nowrap px-4 py-4 text-right">
                    <a href="/views/candidate/application-detail.php?id=<?= e($application->id) ?>" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-secondary hover:bg-surface-container">
                      Chi tiết <span class="material-symbols-outlined text-base">arrow_forward</span>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (false): ?>
              
              <!-- ITEM 1: PHP Backend Developer -->
              <tr class="application-row hover:bg-surface-container-low/50 transition-colors" data-status="reviewing" data-search="php backend developer techviet solutions">
                <td class="py-4 px-4 min-w-[240px]">
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-50 text-secondary font-bold text-xs flex items-center justify-center shrink-0 border border-blue-100">
                      TV
                    </div>
                    <div>
                      <a href="job-detail.php?id=1" class="font-bold text-on-surface hover:text-secondary transition-colors text-sm">PHP Backend Developer</a>
                      <p class="text-xs text-on-surface-variant mt-0.5">TechViet Solutions • Hà Nội</p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant whitespace-nowrap">20/10/2026</td>
                <td class="py-4 px-4 text-xs whitespace-nowrap">
                  <a href="#" class="inline-flex items-center gap-1 text-secondary hover:underline font-medium">
                    <span class="material-symbols-outlined text-[15px]">description</span> CV_NguyenVanA_PHP.pdf
                  </a>
                </td>
                <td class="py-4 px-4">
                  <span class="status-badge bg-blue-50 text-blue-700 border border-blue-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span> Đang xem xét
                  </span>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant max-w-[220px]">
                  <p class="truncate" title="Hồ sơ đã được chuyển cho Team Lead Tech đánh giá">Hồ sơ đã được chuyển cho Team Lead Tech đánh giá.</p>
                </td>
                <td class="py-4 px-4 text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-2">
                    <button class="btn-detail text-xs font-semibold text-secondary hover:bg-surface-container px-2.5 py-1.5 rounded-lg transition-colors" data-title="PHP Backend Developer" data-company="TechViet Solutions" data-date="20/10/2026" data-status="Đang xem xét" data-note="Hồ sơ của bạn đang được phòng nhân sự và Trưởng bộ phận Kỹ thuật đánh giá kĩ năng chuyên môn. Kết quả dự kiến sẽ có trong 3 ngày làm việc.">
                      Chi tiết
                    </button>
                    <button class="btn-withdraw text-xs font-semibold text-error hover:bg-rose-50 px-2 py-1.5 rounded-lg transition-colors" title="Rút đơn">
                      Rút đơn
                    </button>
                  </div>
                </td>
              </tr>

              <!-- ITEM 2: Senior Fullstack Developer -->
              <tr class="application-row hover:bg-surface-container-low/50 transition-colors" data-status="interview" data-search="senior fullstack developer fpt software">
                <td class="py-4 px-4 min-w-[240px]">
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-orange-50 text-orange-700 font-bold text-xs flex items-center justify-center shrink-0 border border-orange-100">
                      FPT
                    </div>
                    <div>
                      <a href="job-detail.php?id=2" class="font-bold text-on-surface hover:text-secondary transition-colors text-sm">Senior Fullstack Developer</a>
                      <p class="text-xs text-on-surface-variant mt-0.5">FPT Software • TP.HCM</p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant whitespace-nowrap">18/10/2026</td>
                <td class="py-4 px-4 text-xs whitespace-nowrap">
                  <a href="#" class="inline-flex items-center gap-1 text-secondary hover:underline font-medium">
                    <span class="material-symbols-outlined text-[15px]">description</span> CV_Fullstack_2026.pdf
                  </a>
                </td>
                <td class="py-4 px-4">
                  <span class="status-badge bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="material-symbols-outlined text-[14px]">event</span> Phỏng vấn Vòng 1
                  </span>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant max-w-[220px]">
                  <div class="p-1.5 bg-amber-50/60 rounded border border-amber-200/60 text-amber-900 font-medium">
                    <p class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">schedule</span> 27/10/2026 - 14:30</p>
                    <p class="text-[11px] text-amber-700">Hình thức: Google Meet Online</p>
                  </div>
                </td>
                <td class="py-4 px-4 text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-2">
                    <button class="btn-detail text-xs font-semibold text-secondary hover:bg-surface-container px-2.5 py-1.5 rounded-lg transition-colors" data-title="Senior Fullstack Developer" data-company="FPT Software" data-date="18/10/2026" data-status="Mời phỏng vấn Vòng 1" data-note="Chúc mừng bạn! FPT Software trân trọng mời bạn tham dự buổi phỏng vấn Chuyên môn (Technical Interview) qua Google Meet vào lúc 14:30 ngày 27/10/2026. Link meet đã được gửi qua Email.">
                      Xem lịch PV
                    </button>
                  </div>
                </td>
              </tr>

              <!-- ITEM 3: Java Spring Boot Engineer -->
              <tr class="application-row hover:bg-surface-container-low/50 transition-colors" data-status="offer" data-search="java spring boot engineer vng corporation">
                <td class="py-4 px-4 min-w-[240px]">
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-xs flex items-center justify-center shrink-0 border border-emerald-100">
                      VNG
                    </div>
                    <div>
                      <a href="job-detail.php?id=3" class="font-bold text-on-surface hover:text-secondary transition-colors text-sm">Java Spring Boot Engineer</a>
                      <p class="text-xs text-on-surface-variant mt-0.5">VNG Corporation • Đà Nẵng</p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant whitespace-nowrap">10/10/2026</td>
                <td class="py-4 px-4 text-xs whitespace-nowrap">
                  <a href="#" class="inline-flex items-center gap-1 text-secondary hover:underline font-medium">
                    <span class="material-symbols-outlined text-[15px]">description</span> CV_Java_VNG.pdf
                  </a>
                </td>
                <td class="py-4 px-4">
                  <span class="status-badge bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="material-symbols-outlined text-[14px]">workspace_premium</span> Đã nhận Offer
                  </span>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant max-w-[220px]">
                  <p class="text-emerald-700 font-semibold truncate">Thư mời nhận việc đã được gửi vào Email của bạn.</p>
                </td>
                <td class="py-4 px-4 text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-2">
                    <button class="btn-detail text-xs font-semibold text-emerald-700 hover:bg-emerald-50 px-2.5 py-1.5 rounded-lg transition-colors" data-title="Java Spring Boot Engineer" data-company="VNG Corporation" data-date="10/10/2026" data-status="Đã nhận Offer" data-note="Chúc mừng bạn đã vượt qua các vòng phỏng vấn xuất sắc! Thư mời làm việc (Offer Letter) chính thức đã được gửi tới Email của bạn. Vui lòng phản hồi trước 30/10/2026.">
                      Xem Offer
                    </button>
                  </div>
                </td>
              </tr>

              <!-- ITEM 4: AI / Python Engineer -->
              <tr class="application-row hover:bg-surface-container-low/50 transition-colors" data-status="reviewing" data-search="ai python engineer viettel solutions">
                <td class="py-4 px-4 min-w-[240px]">
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-red-50 text-red-700 font-bold text-xs flex items-center justify-center shrink-0 border border-red-100">
                      VT
                    </div>
                    <div>
                      <a href="job-detail.php?id=4" class="font-bold text-on-surface hover:text-secondary transition-colors text-sm">AI / Python Engineer</a>
                      <p class="text-xs text-on-surface-variant mt-0.5">Viettel Solutions • Hà Nội</p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant whitespace-nowrap">15/10/2026</td>
                <td class="py-4 px-4 text-xs whitespace-nowrap">
                  <a href="#" class="inline-flex items-center gap-1 text-secondary hover:underline font-medium">
                    <span class="material-symbols-outlined text-[15px]">description</span> CV_AI_Viettel.pdf
                  </a>
                </td>
                <td class="py-4 px-4">
                  <span class="status-badge bg-blue-50 text-blue-700 border border-blue-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span> Đang xem xét
                  </span>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant max-w-[220px]">
                  <p class="truncate">Đang làm bài Test thuật toán AI Online.</p>
                </td>
                <td class="py-4 px-4 text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-2">
                    <button class="btn-detail text-xs font-semibold text-secondary hover:bg-surface-container px-2.5 py-1.5 rounded-lg transition-colors" data-title="AI / Python Engineer" data-company="Viettel Solutions" data-date="15/10/2026" data-status="Đang xem xét" data-note="Hồ sơ đã vượt qua vòng lọc CV sơ tuyển. Hệ thống đã gửi đề thi Coding / AI Test tới email của bạn.">
                      Chi tiết
                    </button>
                    <button class="btn-withdraw text-xs font-semibold text-error hover:bg-rose-50 px-2 py-1.5 rounded-lg transition-colors">
                      Rút đơn
                    </button>
                  </div>
                </td>
              </tr>

              <!-- ITEM 5: Frontend Engineer -->
              <tr class="application-row hover:bg-surface-container-low/50 transition-colors" data-status="interview" data-search="frontend engineer momo fintech">
                <td class="py-4 px-4 min-w-[240px]">
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-pink-50 text-pink-700 font-bold text-xs flex items-center justify-center shrink-0 border border-pink-100">
                      MM
                    </div>
                    <div>
                      <a href="job-detail.php?id=5" class="font-bold text-on-surface hover:text-secondary transition-colors text-sm">Frontend Engineer (Vue.js)</a>
                      <p class="text-xs text-on-surface-variant mt-0.5">MoMo Fintech • TP.HCM</p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant whitespace-nowrap">12/10/2026</td>
                <td class="py-4 px-4 text-xs whitespace-nowrap">
                  <a href="#" class="inline-flex items-center gap-1 text-secondary hover:underline font-medium">
                    <span class="material-symbols-outlined text-[15px]">description</span> CV_Frontend_Vue.pdf
                  </a>
                </td>
                <td class="py-4 px-4">
                  <span class="status-badge bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="material-symbols-outlined text-[14px]">event</span> Phỏng vấn Vòng 2
                  </span>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant max-w-[220px]">
                  <div class="p-1.5 bg-amber-50/60 rounded border border-amber-200/60 text-amber-900 font-medium">
                    <p class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">schedule</span> 29/10/2026 - 09:00</p>
                    <p class="text-[11px] text-amber-700">Trực tiếp tại văn phòng Q7</p>
                  </div>
                </td>
                <td class="py-4 px-4 text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-2">
                    <button class="btn-detail text-xs font-semibold text-secondary hover:bg-surface-container px-2.5 py-1.5 rounded-lg transition-colors" data-title="Frontend Engineer (Vue.js)" data-company="MoMo Fintech" data-date="12/10/2026" data-status="Phỏng vấn Vòng 2" data-note="Mời bạn tham gia phỏng vấn Vòng 2 với Giám đốc Kỹ thuật (Engineering Director) tại Trụ sở MoMo Tower, Quận 7, TP.HCM vào 09:00 ngày 29/10/2026.">
                      Xem lịch PV
                    </button>
                  </div>
                </td>
              </tr>

              <!-- ITEM 6: React Native Mobile Dev -->
              <tr class="application-row hover:bg-surface-container-low/50 transition-colors" data-status="rejected" data-search="react native mobile dev shoppee">
                <td class="py-4 px-4 min-w-[240px]">
                  <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0 border border-slate-200">
                      SP
                    </div>
                    <div>
                      <a href="#" class="font-bold text-on-surface hover:text-secondary transition-colors text-sm">React Native Mobile Developer</a>
                      <p class="text-xs text-on-surface-variant mt-0.5">Shopee Vietnam • Hà Nội</p>
                    </div>
                  </div>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant whitespace-nowrap">01/10/2026</td>
                <td class="py-4 px-4 text-xs whitespace-nowrap">
                  <a href="#" class="inline-flex items-center gap-1 text-secondary hover:underline font-medium">
                    <span class="material-symbols-outlined text-[15px]">description</span> CV_Mobile_Dev.pdf
                  </a>
                </td>
                <td class="py-4 px-4">
                  <span class="status-badge bg-slate-100 text-slate-600 border border-slate-200">
                    Chưa phù hợp
                  </span>
                </td>
                <td class="py-4 px-4 text-xs text-on-surface-variant max-w-[220px]">
                  <p class="truncate text-slate-500">Đã lưu hồ sơ cho các đợt tuyển dụng tiếp theo.</p>
                </td>
                <td class="py-4 px-4 text-right whitespace-nowrap">
                  <div class="flex items-center justify-end gap-2">
                    <button class="btn-detail text-xs font-semibold text-slate-600 hover:bg-surface-container px-2.5 py-1.5 rounded-lg transition-colors" data-title="React Native Mobile Developer" data-company="Shopee Vietnam" data-date="01/10/2026" data-status="Chưa phù hợp" data-note="Cảm ơn bạn đã quan tâm đến cơ hội nghề nghiệp tại Shopee. Mặc dù hồ sơ của bạn rất ấn tượng, vị trí này hiện yêu cầu thêm kinh nghiệm tối ưu hóa ứng dụng quy mô lớn. Chúng tôi đã lưu thông tin của bạn vào hệ thống tài năng.">
                      Phản hồi
                    </button>
                  </div>
                </td>
              </tr>

              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- EMPTY STATE -->
        <div id="empty-state" class="hidden p-12 text-center">
          <span class="material-symbols-outlined text-[48px] text-outline mb-2">folder_off</span>
          <p class="text-sm font-bold text-on-surface">Không tìm thấy đơn ứng tuyển phù hợp</p>
          <p class="text-xs text-on-surface-variant mt-1">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm của bạn.</p>
        </div>
      </section>

    </main>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-5 right-5 z-50 hidden bg-slate-900 text-white text-xs px-4 py-3 rounded-lg shadow-xl flex items-center gap-2">
    <span class="material-symbols-outlined text-blue-400 text-[18px]">info</span>
    <span id="toast-message">Thông báo hệ thống</span>
  </div>

  <!-- JAVASCRIPT INTERACTIONS -->
  <script>
    (() => {
      const toast = document.getElementById('toast');
      const toastMessage = document.getElementById('toast-message');
      let toastTimer;

      function notify(message) {
        if (!toast || !toastMessage) return;
        toastMessage.textContent = message;
        toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
      }

      // Tab Filtering & Search Logic
      const tabButtons = document.querySelectorAll('.tab-btn');
      const rows = document.querySelectorAll('.application-row');
      const searchInput = document.getElementById('search-input');
      const emptyState = document.getElementById('empty-state');

      let currentStatus = 'all';
      let currentKeyword = '';

      function filterTable() {
        let visibleCount = 0;
        rows.forEach(row => {
          const statusMatch = currentStatus === 'all' || row.dataset.status === currentStatus;
          const searchMatch = !currentKeyword || row.dataset.search.toLowerCase().includes(currentKeyword.toLowerCase());

          if (statusMatch && searchMatch) {
            row.classList.remove('hidden');
            visibleCount++;
          } else {
            row.classList.add('hidden');
          }
        });

        if (emptyState) {
          emptyState.classList.toggle('hidden', visibleCount > 0);
        }
      }

      tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          tabButtons.forEach(b => {
            b.classList.remove('bg-primary', 'text-white', 'shadow-sm');
            b.classList.add('bg-surface-container-low', 'text-on-surface-variant');
          });
          btn.classList.add('bg-primary', 'text-white', 'shadow-sm');
          btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');

          currentStatus = btn.dataset.status;
          filterTable();
        });
      });

      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          currentKeyword = e.target.value.trim();
          filterTable();
        });
      }

      // Withdraw Application Logic
      document.querySelectorAll('.btn-withdraw').forEach(btn => {
        btn.addEventListener('click', () => {
          if (confirm('Bạn có chắc chắn muốn rút đơn ứng tuyển này không? Hành động này không thể hoàn tác.')) {
            const row = btn.closest('tr');
            row.style.opacity = '0';
            setTimeout(() => {
              row.remove();
              filterTable();
              notify('Đã rút đơn ứng tuyển thành công.');
            }, 300);
          }
        });
      });

      // Header Notification button
      document.getElementById('notifications-button')?.addEventListener('click', () => {
        window.location.href = 'notifications.php';
      });
    })();
  </script>
</body>
</html>