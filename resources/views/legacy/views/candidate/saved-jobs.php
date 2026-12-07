<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta content="web_standard" name="shell-type"/>
  <title>ArchHire - Tìm kiếm & Việc làm Công Nghệ Thông Tin</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>

  <!-- Tailwind CSS CDN & Custom Config -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "on-surface-variant": "#444651",
            "error-container": "#ffdad6",
            "on-primary": "#ffffff",
            "error": "#ba1a1a",
            "on-primary-fixed": "#00164e",
            "on-background": "#0e1c2f",
            "on-tertiary-fixed": "#001f26",
            "tertiary-fixed-dim": "#4cd7f6",
            "background": "#f9f9ff",
            "inverse-on-surface": "#ebf1ff",
            "surface-container": "#e7eeff",
            "secondary": "#0051d5",
            "tertiary": "#002f38",
            "outline": "#757682",
            "secondary-fixed": "#dbe1ff",
            "inverse-surface": "#243145",
            "on-secondary-fixed-variant": "#003ea8",
            "surface": "#f9f9ff",
            "secondary-container": "#316bf3",
            "tertiary-container": "#004754",
            "on-secondary-container": "#fefcff",
            "on-secondary": "#ffffff",
            "on-error-container": "#93000a",
            "primary-fixed-dim": "#b6c4ff",
            "on-error": "#ffffff",
            "outline-variant": "#c5c5d3",
            "primary": "#00236f",
            "surface-container-lowest": "#ffffff",
            "surface-container-high": "#dee8ff",
            "tertiary-fixed": "#acedff",
            "inverse-primary": "#b6c4ff",
            "surface-dim": "#cddbf5",
            "on-tertiary-container": "#1dbcda",
            "on-secondary-fixed": "#00174b",
            "on-surface": "#0e1c2f",
            "surface-tint": "#4059aa",
            "on-primary-fixed-variant": "#264191",
            "surface-container-low": "#f0f3ff",
            "on-tertiary": "#ffffff",
            "primary-container": "#1e3a8a",
            "secondary-fixed-dim": "#b4c5ff",
            "primary-fixed": "#dce1ff"
          },
          borderRadius: {
            DEFAULT: "0.25rem",
            lg: "0.5rem",
            xl: "0.75rem",
            full: "9999px"
          },
          spacing: {
            "margin-mobile": "1rem",
            "space-lg": "1.5rem",
            "space-md": "1rem",
            "space-xl": "2.5rem",
            margin: "2rem",
            "space-xs": "0.25rem",
            gutter: "1.5rem",
            "space-sm": "0.5rem",
            "gutter-mobile": "1rem"
          },
          fontFamily: {
            "body-md": ["Be Vietnam Pro"],
            "headline-lg-mobile": ["Be Vietnam Pro"],
            "headline-xl-mobile": ["Be Vietnam Pro"],
            "label-sm": ["Be Vietnam Pro"],
            "label-md": ["Be Vietnam Pro"],
            "headline-md": ["Be Vietnam Pro"],
            "label-lg": ["Be Vietnam Pro"],
            "headline-xl": ["Be Vietnam Pro"],
            "headline-lg": ["Be Vietnam Pro"],
            "body-sm": ["Be Vietnam Pro"],
            "body-lg": ["Be Vietnam Pro"],
            "headline-sm": ["Be Vietnam Pro"]
          },
          fontSize: {
            "body-md": ["14px", { lineHeight: "22px", fontWeight: "400" }],
            "headline-lg-mobile": ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "700" }],
            "headline-xl-mobile": ["30px", { lineHeight: "38px", letterSpacing: "-0.01em", fontWeight: "700" }],
            "label-sm": ["11px", { lineHeight: "14px", letterSpacing: "0.04em", fontWeight: "600" }],
            "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.02em", fontWeight: "600" }],
            "headline-md": ["22px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "600" }],
            "label-lg": ["14px", { lineHeight: "20px", fontWeight: "600" }],
            "headline-xl": ["40px", { lineHeight: "48px", letterSpacing: "-0.02em", fontWeight: "700" }],
            "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.015em", fontWeight: "700" }],
            "body-sm": ["13px", { lineHeight: "18px", fontWeight: "400" }],
            "body-lg": ["16px", { lineHeight: "26px", fontWeight: "400" }],
            "headline-sm": ["18px", { lineHeight: "24px", fontWeight: "600" }]
          }
        }
      }
    };
  </script>
  <style>
    @layer base {
      html, body { margin: 0; padding: 0; }
      body { overscroll-behavior: none; }
    }
    ::-webkit-scrollbar { display: none; }
    .job-card { cursor: pointer; }
    .job-card button, .job-card a { cursor: pointer; }
    @media (max-width: 767px) {
      #sidebar-candidate { transform: translateX(-100%); transition: transform 180ms ease; }
      #sidebar-candidate.is-open { transform: translateX(0); }
    }
  </style>
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page bg-background font-body-md text-body-md text-on-surface antialiased min-h-screen flex">

  <!-- SIDEBAR NAVIGATION -->
  <?php include __DIR__ . '/menu.php'; ?>
  <button id="sidebar-backdrop" type="button" class="fixed inset-0 z-40 hidden bg-slate-950/40 md:hidden" aria-label="Đóng menu"></button>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-0 md:pl-64 flex-1 flex flex-col min-w-0">
    <!-- TOP HEADER -->
<header class="h-16 bg-surface-container-lowest border-b border-outline-variant/30 sticky top-0 z-40 px-4 md:px-8 flex items-center justify-between shadow-sm">
  <div class="flex min-w-0 items-center gap-2 text-on-surface-variant text-body-sm">
    <button id="mobile-menu-toggle" type="button" class="rounded-lg p-2 text-on-surface-variant hover:bg-surface-container md:hidden" aria-label="Mở menu" aria-expanded="false">
      <span class="material-symbols-outlined">menu</span>
    </button>
    <a href="dashboard.php" class="hidden hover:text-primary transition-colors sm:inline">Trang chủ</a>
    <span class="material-symbols-outlined hidden text-[16px] sm:inline">chevron_right</span>
    <span class="truncate text-primary font-label-lg">Việc làm đã lưu</span>
  </div>

  <div class="flex items-center gap-4">
    <button id="notifications-button" class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors" title="Thông báo">
      <span class="material-symbols-outlined text-[22px]">notifications</span>
      <?php if ($unreadNotificationCount > 0): ?><span class="absolute top-1.5 right-1.5 w-2 h-2 bg-error rounded-full ring-2 ring-white"></span><?php endif; ?>
    </button>

    <div class="h-6 w-px bg-outline-variant/40"></div>

    <?php include __DIR__ . '/header-user.php'; ?>
  </div>
</header>

<!-- MAIN BODY -->
<main class="mx-auto w-full max-w-[1500px] flex-1 space-y-space-lg bg-background p-4 sm:p-6 lg:p-8">
  <?php if (session('status') || $errors->any()): ?>
    <div role="status" class="rounded-lg border px-4 py-3 text-sm <?= $errors->any() ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' ?>"><?= e(session('status') ?? $errors->first()) ?></div>
  <?php endif; ?>
  
  <!-- BREADCRUMB & BANNER HEADER -->
  <section class="space-y-space-xs">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md pt-2">
      <div>
        <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">
          Việc làm đã lưu
        </h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">
          Theo dõi, quản lý và ứng tuyển các cơ hội việc làm IT mà bạn quan tâm.
        </p>
      </div>
      <a href="jobs.php" class="inline-flex items-center gap-space-xs px-space-md py-2.5 rounded-lg bg-secondary text-on-secondary font-label-md text-label-md shadow-sm hover:bg-primary transition-all self-start md:self-auto">
        <span class="material-symbols-outlined text-[18px]">search</span>
        <span>Khám phá việc làm mới</span>
      </a>
    </div>
  </section>

  <!-- SAVED JOBS STATS / KPI CARDS -->
  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant/30 flex items-center justify-between">
      <div>
        <span class="text-label-sm text-on-surface-variant uppercase tracking-wider">Tổng việc đã lưu</span>
        <div id="stat-total" class="font-headline-lg text-headline-lg text-primary mt-0.5"><?= number_format($savedJobStats['total']) ?></div>
        <div class="text-body-sm text-secondary font-medium mt-0.5">Danh sách yêu thích</div>
      </div>
      <div class="w-12 h-12 rounded-xl bg-secondary-fixed/50 text-secondary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[26px]">bookmark</span>
      </div>
    </div>

    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant/30 flex items-center justify-between">
      <div>
        <span class="text-label-sm text-on-surface-variant uppercase tracking-wider">Đang nhận hồ sơ</span>
        <div class="font-headline-lg text-headline-lg text-primary mt-0.5"><?= number_format($savedJobStats['open']) ?></div>
        <div class="text-body-sm text-emerald-600 font-medium mt-0.5">Có thể ứng tuyển ngay</div>
      </div>
      <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[26px]">check_circle</span>
      </div>
    </div>

    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant/30 flex items-center justify-between">
      <div>
        <span class="text-label-sm text-on-surface-variant uppercase tracking-wider">Sắp hết hạn</span>
        <div class="font-headline-lg text-headline-lg text-amber-600 mt-0.5"><?= number_format($savedJobStats['expiring']) ?></div>
        <div class="text-body-sm text-amber-600 font-medium mt-0.5">Hạn dưới 3 ngày</div>
      </div>
      <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[26px]">hourglass_top</span>
      </div>
    </div>

    <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm border border-outline-variant/30 flex items-center justify-between">
      <div>
        <span class="text-label-sm text-on-surface-variant uppercase tracking-wider">Đã ứng tuyển</span>
        <div class="font-headline-lg text-headline-lg text-primary mt-0.5"><?= number_format($savedJobStats['applied']) ?></div>
        <div class="text-body-sm text-on-surface-variant font-medium mt-0.5">Đã gửi CV thành công</div>
      </div>
      <div class="w-12 h-12 rounded-xl bg-surface-container text-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[26px]">send</span>
      </div>
    </div>
  </section>

  <!-- SEARCH & FILTER CONTROLS BAR -->
  <section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant/30 flex flex-col md:flex-row items-center justify-between gap-space-md">
    <!-- Quick Search Input -->
    <div class="w-full md:w-96 flex items-center gap-space-sm px-space-md py-2 bg-surface-container-low rounded-lg focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-secondary/50 transition-all">
      <span class="material-symbols-outlined text-outline text-[20px]">search</span>
      <input id="search-saved" type="search" autocomplete="off" placeholder="Tìm theo tên công việc, công ty..." class="bg-transparent border-none outline-none font-body-sm text-body-sm text-on-surface placeholder:text-outline w-full p-0" aria-label="Tìm trong việc làm đã lưu"/>
    </div>

    <!-- Filter Status & Sorting -->
    <div class="flex flex-wrap items-center gap-space-sm w-full md:w-auto justify-between md:justify-end">
      <div class="flex max-w-full items-center gap-1 overflow-x-auto rounded-lg bg-surface-container-low p-1 text-label-sm" role="group" aria-label="Lọc việc làm đã lưu">
        <button class="saved-filter whitespace-nowrap rounded-md bg-surface-container-lowest px-space-sm py-1.5 font-semibold text-primary shadow-sm" data-filter="all" aria-pressed="true" type="button">Tất cả (<?= number_format($savedJobStats['total']) ?>)</button>
        <button class="saved-filter whitespace-nowrap rounded-md px-space-sm py-1.5 text-on-surface-variant transition-colors hover:text-on-surface" data-filter="open" aria-pressed="false" type="button">Đang tuyển (<?= number_format($savedJobStats['open']) ?>)</button>
        <button class="saved-filter whitespace-nowrap rounded-md px-space-sm py-1.5 text-on-surface-variant transition-colors hover:text-on-surface" data-filter="expiring" aria-pressed="false" type="button">Sắp hết hạn (<?= number_format($savedJobStats['expiring']) ?>)</button>
        <button class="saved-filter whitespace-nowrap rounded-md px-space-sm py-1.5 text-on-surface-variant transition-colors hover:text-on-surface" data-filter="applied" aria-pressed="false" type="button">Đã ứng tuyển (<?= number_format($savedJobStats['applied']) ?>)</button>
      </div>

      <div class="relative min-w-[160px]">
        <select class="w-full bg-surface-container-low text-on-surface font-label-md text-label-md rounded-lg py-2 pl-3 pr-8 appearance-none outline-none focus:bg-surface-container cursor-pointer transition-colors" id="sort-saved" aria-label="Sắp xếp việc làm đã lưu">
          <option value="newest_saved">Mới lưu gần đây</option>
          <option value="oldest_saved">Lưu cũ nhất</option>
          <option value="salary">Mức lương cao nhất</option>
          <option value="deadline">Hạn nộp gần nhất</option>
        </select>
        <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute right-2.5 top-2.5 pointer-events-none">expand_more</span>
      </div>
    </div>
  </section>

  <!-- SAVED JOBS LIST -->
  <section class="space-y-space-md" id="saved-jobs-container">
    <?php foreach ($jobs as $job): ?>
      <?php
        $deadline = $job->deadline ? \Illuminate\Support\Carbon::parse($job->deadline)->startOfDay() : null;
        $today = today()->startOfDay();
        $isOpen = $job->status === 'approved' && (! $deadline || $deadline->greaterThanOrEqualTo($today));
        $isExpiring = $isOpen && $deadline && $deadline->lessThanOrEqualTo($today->copy()->addDays(3));
        $isApplied = $job->application_id !== null;
        $salaryMin = (float) ($job->salary_min ?? 0);
        $salaryMax = (float) ($job->salary_max ?? 0);
        $salaryValue = max($salaryMin, $salaryMax);
        $salaryLabel = 'Thỏa thuận';
        if ($salaryMin && $salaryMax) {
            $salaryLabel = number_format($salaryMin / 1000000, 0).' - '.number_format($salaryMax / 1000000, 0).' triệu';
        } elseif ($salaryMin) {
            $salaryLabel = 'Từ '.number_format($salaryMin / 1000000, 0).' triệu';
        } elseif ($salaryMax) {
            $salaryLabel = 'Đến '.number_format($salaryMax / 1000000, 0).' triệu';
        }
        $employmentLabels = ['full_time' => 'Toàn thời gian', 'part_time' => 'Bán thời gian', 'hybrid' => 'Hybrid', 'remote' => 'Từ xa', 'internship' => 'Thực tập'];
      ?>
      <article class="job-card rounded-xl border border-outline-variant/30 bg-white p-space-lg shadow-sm transition hover:shadow-md"
        data-job-id="<?= e($job->id) ?>" data-title="<?= e($job->title) ?>"
        data-company="<?= e($job->company_name ?? 'Nhà tuyển dụng') ?>"
        data-description="<?= e($job->description) ?>" data-requirements="<?= e($job->requirements ?? '') ?>"
        data-benefits="<?= e($job->benefits ?? '') ?>" data-saved-at="<?= e($job->saved_at) ?>"
        data-salary="<?= e($salaryValue) ?>" data-salary-label="<?= e($salaryLabel) ?>"
        data-deadline="<?= e($deadline?->toDateString() ?? '') ?>" data-deadline-label="<?= e($deadline?->format('d/m/Y') ?? 'Chưa có hạn nộp') ?>"
        data-location="<?= e($job->location ?? '') ?>" data-experience="<?= e($job->experience ?? '') ?>"
        data-status="<?= $isOpen ? 'open' : 'closed' ?>" data-expiring="<?= $isExpiring ? 'true' : 'false' ?>"
        data-applied="<?= $isApplied ? 'true' : 'false' ?>"
        data-search="<?= e(mb_strtolower($job->title.' '.($job->company_name ?? '').' '.($job->location ?? ''))) ?>">
        <div class="flex flex-col justify-between gap-5 md:flex-row">
          <div class="flex min-w-0 items-start gap-4">
            <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface-container-low p-2">
              <?php if ($job->company_logo): ?>
                <img src="<?= e($job->company_logo) ?>" alt="<?= e($job->company_name ?? 'Logo công ty') ?>" class="h-full w-full object-contain">
              <?php else: ?>
                <span class="font-bold text-primary"><?= e(\Illuminate\Support\Str::substr($job->company_name ?? 'J', 0, 2)) ?></span>
              <?php endif; ?>
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <p class="text-xs text-slate-500"><?= e($job->company_name ?? 'Nhà tuyển dụng') ?></p>
                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold <?= $isApplied ? 'bg-blue-50 text-blue-700' : ($isOpen ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600') ?>">
                  <?= $isApplied ? 'Đã ứng tuyển' : ($isOpen ? 'Đang nhận hồ sơ' : 'Đã đóng') ?>
                </span>
              </div>
              <h3 class="mt-1 text-lg font-bold text-primary">
                <a href="/views/candidate/job-detail.php?id=<?= e($job->id) ?>" class="hover:text-secondary"><?= e($job->title) ?></a>
              </h3>
              <div class="mt-2 flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-600">
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">payments</span><?= e($salaryLabel) ?></span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">location_on</span><?= e($job->location ?: 'Linh hoạt') ?></span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">work_outline</span><?= e($employmentLabels[$job->employment_type] ?? 'Linh hoạt') ?></span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">badge</span><?= e($job->experience ?: 'Không yêu cầu kinh nghiệm') ?></span>
                <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">bookmark</span>Đã lưu <?= e(\Illuminate\Support\Carbon::parse($job->saved_at)->diffForHumans()) ?></span>
                <?php if ($deadline): ?><span class="inline-flex items-center gap-1 <?= $isExpiring ? 'font-semibold text-amber-700' : '' ?>"><span class="material-symbols-outlined text-[16px]">event</span>Hạn nộp <?= e($deadline->format('d/m/Y')) ?></span><?php endif; ?>
              </div>
              <p class="mt-3 text-xs leading-5 text-slate-600"><?= e(\Illuminate\Support\Str::limit($job->description, 220)) ?></p>
            </div>
          </div>
          <div class="flex shrink-0 flex-wrap items-center gap-2 md:flex-col md:items-stretch">
            <a class="rounded-lg bg-secondary px-4 py-2 text-center text-xs font-semibold text-white hover:bg-primary" href="/views/candidate/job-detail.php?id=<?= e($job->id) ?>">Chi tiết</a>
            <?php if ($isApplied): ?>
              <a class="rounded-lg border border-blue-200 px-4 py-2 text-center text-xs font-semibold text-blue-700 hover:bg-blue-50" href="/views/candidate/applications.php">Xem đơn ứng tuyển</a>
            <?php elseif ($isOpen): ?>
              <a class="rounded-lg border border-secondary px-4 py-2 text-center text-xs font-semibold text-secondary hover:bg-blue-50" href="/views/candidate/apply.php?id=<?= e($job->id) ?>">Ứng tuyển</a>
            <?php else: ?>
              <button class="cursor-not-allowed rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-400" type="button" disabled>Tin đã đóng</button>
            <?php endif; ?>
            <form action="<?= e(route('candidate.jobs.save')) ?>" method="POST" data-remove-saved-form>
              <?= csrf_field() ?>
              <input type="hidden" name="job_id" value="<?= e($job->id) ?>">
              <button class="remove-saved-job w-full rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50" type="submit" aria-label="Bỏ lưu <?= e($job->title) ?>">Bỏ lưu</button>
            </form>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (false): ?>
    <!-- SAVED JOB ITEM 1 -->
    <article class="job-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md border border-outline-variant/30 transition-all duration-200 relative group" data-job-id="1">
      <div class="flex flex-col md:flex-row items-start justify-between gap-space-md">
        <div class="flex items-start gap-space-md w-full">
          <!-- Company Logo -->
          <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
            <img class="w-full h-full object-contain" alt="TechViet Solutions" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB8OoVzhlBQ80Lvaj_D1XfCw0n3zQ87qtMaMwebXdTrf8mz4AnWYHM86sSq2FPufTGp4qaga8OobmWej0klXEcend4Q1kMFyR6Tcp08uKVwxMlu8IdpyXok0jLELUV_GT9B0I0V8Q5OgfGXJo7ItiuIPOjJJ9zlwHbY5w9BAEIvfxxAMu_6UwPcPgg8xUtGD3sA6GT9MYe2gys6MSn_rEaFSopE5shXcEl26qqiXtdDRwfxJrjveP6B-w"/>
          </div>

          <!-- Content details -->
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-space-xs flex-wrap mb-1">
              <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-secondary-fixed text-primary font-semibold">
                <span class="material-symbols-outlined text-[14px]">verified</span> Đối tác Vàng
              </span>
              <span class="font-body-sm text-body-sm text-on-surface-variant">TechViet Solutions</span>
              <span class="text-outline-variant">•</span>
              <span class="font-body-sm text-body-sm text-emerald-600 font-semibold flex items-center gap-0.5">
                <span class="material-symbols-outlined text-[14px]">schedule</span> Hạn nộp: 15/11/2026
              </span>
            </div>

            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
              <a class="focus:outline-none" href="#job-detail" data-open-job-details data-job-id="1">PHP Backend Developer (Laravel / Clean Architecture)</a>
            </h3>

            <!-- Key Info Tags -->
            <div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant mb-space-md">
              <span class="flex items-center gap-1 text-primary font-label-md text-label-md px-2.5 py-1 rounded-md bg-surface-container">
                <span class="material-symbols-outlined text-[16px] text-secondary">payments</span>
                18 - 25 triệu VND
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                Hà Nội (Cầu Giấy)
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">badge</span>
                Middle Level
              </span>
              <span class="flex items-center gap-1 text-outline">
                <span class="material-symbols-outlined text-[16px]">bookmark</span>
                Đã lưu 2 ngày trước
              </span>
            </div>

            <!-- Skill Tags -->
            <div class="flex flex-wrap items-center gap-1.5">
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">PHP</span>
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Laravel</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">MySQL</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Docker</span>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex sm:flex-row md:flex-col items-center justify-between w-full md:w-auto gap-space-xs shrink-0 pt-3 md:pt-0 border-t md:border-t-0 border-outline-variant/30">
          <a class="w-full md:w-auto px-space-md py-2 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm transition-all text-center whitespace-nowrap" href="#job-detail" data-open-job-details data-job-id="1">
            Ứng tuyển ngay
          </a>
          <button class="remove-saved-job flex items-center justify-center gap-1 px-3 py-2 rounded-lg text-error hover:bg-error-container/50 font-label-sm text-label-sm transition-colors w-full md:w-auto" type="button" title="Bỏ lưu công việc này">
            <span class="material-symbols-outlined text-[18px]">bookmark_remove</span>
            <span>Bỏ lưu</span>
          </button>
        </div>
      </div>
    </article>

    <!-- SAVED JOB ITEM 2 -->
    <article class="job-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md border border-outline-variant/30 transition-all duration-200 relative group" data-job-id="2">
      <div class="flex flex-col md:flex-row items-start justify-between gap-space-md">
        <div class="flex items-start gap-space-md w-full">
          <!-- Company Logo -->
          <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
            <img class="w-full h-full object-contain" alt="FPT Software" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_-gF1NZBUD4GFQTpuqIq44KE4wznHj9j88VCZ4wCNWd_CLyKyCF43AP3oMAXHmv3fko4t7GIaQfZ0Jy_hLhPrCv0AcH2Owdw2b9yDwRsK1NTHEKiuqSwt7CbH-iCUbCMxJJQXxqGXCi76XviomIbP0lhS8Uka3K_yi1__wqmK3OaGvIG0WJp-1hgb7Xd3B2gipdar0WIGvmnI1XRHiAATCcjMMq14fF8g4dKcE-680vf06rL-oCvcgA"/>
          </div>

          <!-- Content details -->
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-space-xs flex-wrap mb-1">
              <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-semibold">
                <span class="material-symbols-outlined text-[14px]">bolt</span> Hot Job
              </span>
              <span class="font-body-sm text-body-sm text-on-surface-variant">FPT Software</span>
              <span class="text-outline-variant">•</span>
              <span class="font-body-sm text-body-sm text-amber-600 font-semibold flex items-center gap-0.5">
                <span class="material-symbols-outlined text-[14px]">warning</span> Hạn nộp: Còn 2 ngày
              </span>
            </div>

            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
              <a class="focus:outline-none" href="#job-detail" data-open-job-details data-job-id="2">Senior Fullstack Developer (Node.js & React / Cloud Native)</a>
            </h3>

            <!-- Key Info Tags -->
            <div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant mb-space-md">
              <span class="flex items-center gap-1 text-primary font-label-md text-label-md px-2.5 py-1 rounded-md bg-surface-container">
                <span class="material-symbols-outlined text-[16px] text-secondary">payments</span>
                $1,500 - $2,500 USD
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                TP. Hồ Chí Minh (Quận 9)
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">badge</span>
                Senior Level
              </span>
              <span class="flex items-center gap-1 text-outline">
                <span class="material-symbols-outlined text-[16px]">bookmark</span>
                Đã lưu 5 ngày trước
              </span>
            </div>

            <!-- Skill Tags -->
            <div class="flex flex-wrap items-center gap-1.5">
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Node.js</span>
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">React</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">TypeScript</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">AWS</span>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex sm:flex-row md:flex-col items-center justify-between w-full md:w-auto gap-space-xs shrink-0 pt-3 md:pt-0 border-t md:border-t-0 border-outline-variant/30">
          <a class="w-full md:w-auto px-space-md py-2 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm transition-all text-center whitespace-nowrap" href="#job-detail" data-open-job-details data-job-id="2">
            Ứng tuyển ngay
          </a>
          <button class="remove-saved-job flex items-center justify-center gap-1 px-3 py-2 rounded-lg text-error hover:bg-error-container/50 font-label-sm text-label-sm transition-colors w-full md:w-auto" type="button" title="Bỏ lưu công việc này">
            <span class="material-symbols-outlined text-[18px]">bookmark_remove</span>
            <span>Bỏ lưu</span>
          </button>
        </div>
      </div>
    </article>

    <!-- SAVED JOB ITEM 3 -->
    <article class="job-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md border border-outline-variant/30 transition-all duration-200 relative group" data-job-id="3">
      <div class="flex flex-col md:flex-row items-start justify-between gap-space-md">
        <div class="flex items-start gap-space-md w-full">
          <!-- Company Logo -->
          <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
            <img class="w-full h-full object-contain" alt="VNG Corporation" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0r4Zro9sGKDF_D-EZKtc55nwxE3WGGty0b4cePByRCi7UiA5yRtEGmx652j2CSDs-ZL2xrvJTg_aS6kkb01EISqjinBqodRC81Ajflaj4Sn5yoBRcagozq79BwinutNvx1eeCtjbIHuoclurYJs16G0j67He-ZltlZrmCT_54RpDThmcgISf5TJa8J8JuA2vcYJeofQYCAovPgkofOihVyjgvn7rUK2qdOQiTk4Gdh3hxqUxhgmTPvg"/>
          </div>

          <!-- Content details -->
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-space-xs flex-wrap mb-1">
              <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container-high text-primary font-semibold">
                <span class="material-symbols-outlined text-[14px]">stars</span> Công ty Hàng đầu
              </span>
              <span class="font-body-sm text-body-sm text-on-surface-variant">VNG Corporation</span>
              <span class="text-outline-variant">•</span>
              <span class="font-body-sm text-body-sm text-emerald-600 font-semibold flex items-center gap-0.5">
                <span class="material-symbols-outlined text-[14px]">schedule</span> Hạn nộp: 30/11/2026
              </span>
            </div>

            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
              <a class="focus:outline-none" href="#job-detail" data-open-job-details data-job-id="3">Java Spring Boot Engineer (High Throughput Microservices)</a>
            </h3>

            <!-- Key Info Tags -->
            <div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant mb-space-md">
              <span class="flex items-center gap-1 text-primary font-label-md text-label-md px-2.5 py-1 rounded-md bg-surface-container">
                <span class="material-symbols-outlined text-[16px] text-secondary">payments</span>
                22 - 38 triệu VND
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                Đà Nẵng (Hải Châu)
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">badge</span>
                Middle / Senior
              </span>
              <span class="flex items-center gap-1 text-outline">
                <span class="material-symbols-outlined text-[16px]">bookmark</span>
                Đã lưu 1 tuần trước
              </span>
            </div>

            <!-- Skill Tags -->
            <div class="flex flex-wrap items-center gap-1.5">
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Java</span>
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Spring Boot</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Microservices</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Redis</span>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex sm:flex-row md:flex-col items-center justify-between w-full md:w-auto gap-space-xs shrink-0 pt-3 md:pt-0 border-t md:border-t-0 border-outline-variant/30">
          <a class="w-full md:w-auto px-space-md py-2 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm transition-all text-center whitespace-nowrap" href="#job-detail" data-open-job-details data-job-id="3">
            Ứng tuyển ngay
          </a>
          <button class="remove-saved-job flex items-center justify-center gap-1 px-3 py-2 rounded-lg text-error hover:bg-error-container/50 font-label-sm text-label-sm transition-colors w-full md:w-auto" type="button" title="Bỏ lưu công việc này">
            <span class="material-symbols-outlined text-[18px]">bookmark_remove</span>
            <span>Bỏ lưu</span>
          </button>
        </div>
      </div>
    </article>

    <!-- SAVED JOB ITEM 4 -->
    <article class="job-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md border border-outline-variant/30 transition-all duration-200 relative group" data-job-id="4">
      <div class="flex flex-col md:flex-row items-start justify-between gap-space-md">
        <div class="flex items-start gap-space-md w-full">
          <!-- Company Logo -->
          <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
            <img class="w-full h-full object-contain" alt="Viettel Solutions" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCL_kq9vifi9kH7_YChGUIhJj_fG6XMRTZFGB5p1v-AzBr3EJ6CBFz98Zwbu7WXV2hjqr8reWbSzPEBNZ3b8C4aTiXO5c8MDqaIK3_4OI7SlLdYo-eTnma7h6TjUAv5DD80966U5XCghRaAQ9-VczRc1PRUzVpCG_fwJS-qT6zR_4aPU16rb-DoUGgXzBwS36b2tj2y6qKcdIigRkXFh5FexISsFPJprMgMf2bCRDbJYGPQ4jh-l36nRQ"/>
          </div>

          <!-- Content details -->
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-space-xs flex-wrap mb-1">
              <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-secondary-fixed text-primary font-semibold">
                <span class="material-symbols-outlined text-[14px]">psychology</span> AI & Data Tech
              </span>
              <span class="font-body-sm text-body-sm text-on-surface-variant">Viettel Solutions</span>
              <span class="text-outline-variant">•</span>
              <span class="font-body-sm text-body-sm text-emerald-600 font-semibold flex items-center gap-0.5">
                <span class="material-symbols-outlined text-[14px]">schedule</span> Hạn nộp: 20/11/2026
              </span>
            </div>

            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
              <a class="focus:outline-none" href="#job-detail" data-open-job-details data-job-id="4">AI / Python Engineer (LLM & Computer Vision Optimization)</a>
            </h3>

            <!-- Key Info Tags -->
            <div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant mb-space-md">
              <span class="flex items-center gap-1 text-primary font-label-md text-label-md px-2.5 py-1 rounded-md bg-surface-container">
                <span class="material-symbols-outlined text-[16px] text-secondary">payments</span>
                30 - 55 triệu VND
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                Hà Nội (Thanh Xuân)
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">badge</span>
                Senior Level
              </span>
              <span class="flex items-center gap-1 text-outline">
                <span class="material-symbols-outlined text-[16px]">bookmark</span>
                Đã lưu 10 ngày trước
              </span>
            </div>

            <!-- Skill Tags -->
            <div class="flex flex-wrap items-center gap-1.5">
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Python</span>
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">PyTorch</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">LangChain</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">FastAPI</span>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex sm:flex-row md:flex-col items-center justify-between w-full md:w-auto gap-space-xs shrink-0 pt-3 md:pt-0 border-t md:border-t-0 border-outline-variant/30">
          <a class="w-full md:w-auto px-space-md py-2 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm transition-all text-center whitespace-nowrap" href="#job-detail" data-open-job-details data-job-id="4">
            Ứng tuyển ngay
          </a>
          <button class="remove-saved-job flex items-center justify-center gap-1 px-3 py-2 rounded-lg text-error hover:bg-error-container/50 font-label-sm text-label-sm transition-colors w-full md:w-auto" type="button" title="Bỏ lưu công việc này">
            <span class="material-symbols-outlined text-[18px]">bookmark_remove</span>
            <span>Bỏ lưu</span>
          </button>
        </div>
      </div>
    </article>

    <!-- SAVED JOB ITEM 5 -->
    <article class="job-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md border border-outline-variant/30 transition-all duration-200 relative group" data-job-id="5">
      <div class="flex flex-col md:flex-row items-start justify-between gap-space-md">
        <div class="flex items-start gap-space-md w-full">
          <!-- Company Logo -->
          <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
            <img class="w-full h-full object-contain" alt="MoMo Fintech" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDaEJNIyOTrtgnVsOYgpF4GvuGX5FFdulFCXbZK8Kh1j4CKBeVLF3R_xnTkqouIcdoKWQfavtEe-oa7qYqO4SDrhw0gaRPDFwvFK6sDAfPx7G59ttaSxDgmdl7mrCWkoDNMJE_ldaic1dH9ZQSmMusWvKgKzj1kOjupTd0Jx6T61wHAH3oAaC_eU8HpWz73gsUUMD11sLwMl-xLmk5F_hs15-U_tm1pt4E8HJBV3b8So_R899XIL4pu7A"/>
          </div>

          <!-- Content details -->
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-space-xs flex-wrap mb-1">
              <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-secondary-fixed/70 text-primary font-semibold">
                <span class="material-symbols-outlined text-[14px]">account_balance_wallet</span> Fintech Leader
              </span>
              <span class="font-body-sm text-body-sm text-on-surface-variant">MoMo Fintech</span>
              <span class="text-outline-variant">•</span>
              <span class="font-body-sm text-body-sm text-emerald-600 font-semibold flex items-center gap-0.5">
                <span class="material-symbols-outlined text-[14px]">schedule</span> Hạn nộp: 28/11/2026
              </span>
            </div>

            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
              <a class="focus:outline-none" href="#job-detail" data-open-job-details data-job-id="5">Frontend Engineer (Vue.js / TypeScript & Micro-frontends)</a>
            </h3>

            <!-- Key Info Tags -->
            <div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant mb-space-md">
              <span class="flex items-center gap-1 text-primary font-label-md text-label-md px-2.5 py-1 rounded-md bg-surface-container">
                <span class="material-symbols-outlined text-[16px] text-secondary">payments</span>
                16 - 28 triệu VND
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                TP. Hồ Chí Minh (Quận 7)
              </span>
              <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-outline">badge</span>
                Middle Level
              </span>
              <span class="flex items-center gap-1 text-outline">
                <span class="material-symbols-outlined text-[16px]">bookmark</span>
                Đã lưu 2 tuần trước
              </span>
            </div>

            <!-- Skill Tags -->
            <div class="flex flex-wrap items-center gap-1.5">
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Vue.js</span>
              <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">TypeScript</span>
              <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">TailwindCSS</span>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex sm:flex-row md:flex-col items-center justify-between w-full md:w-auto gap-space-xs shrink-0 pt-3 md:pt-0 border-t md:border-t-0 border-outline-variant/30">
          <a class="w-full md:w-auto px-space-md py-2 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm transition-all text-center whitespace-nowrap" href="#job-detail" data-open-job-details data-job-id="5">
            Ứng tuyển ngay
          </a>
          <button class="remove-saved-job flex items-center justify-center gap-1 px-3 py-2 rounded-lg text-error hover:bg-error-container/50 font-label-sm text-label-sm transition-colors w-full md:w-auto" type="button" title="Bỏ lưu công việc này">
            <span class="material-symbols-outlined text-[18px]">bookmark_remove</span>
            <span>Bỏ lưu</span>
          </button>
        </div>
      </div>
    </article>
    <?php endif; ?>
  </section>

  <!-- EMPTY STATE (Hidden by default, shown when items = 0) -->
  <section id="empty-state" class="<?= $jobs->isEmpty() ? '' : 'hidden' ?> bg-surface-container-lowest rounded-xl p-space-xl border border-outline-variant/30 text-center space-y-space-md my-space-lg">
    <div class="w-20 h-20 rounded-full bg-surface-container-low flex items-center justify-center mx-auto text-outline">
      <span class="material-symbols-outlined text-[40px]">bookmark_border</span>
    </div>
    <div>
      <h3 id="empty-state-title" class="font-headline-sm text-headline-sm text-primary">Bạn chưa lưu công việc nào</h3>
      <p id="empty-state-description" class="font-body-md text-body-md text-on-surface-variant max-w-md mx-auto mt-1">
        Bấm vào biểu tượng lưu công việc khi tìm kiếm để theo dõi những vị trí ứng tuyển hấp dẫn tại đây.
      </p>
    </div>
    <a href="jobs.php" class="inline-flex items-center gap-space-xs px-space-lg py-2.5 bg-secondary text-on-secondary rounded-lg font-label-lg text-label-lg hover:bg-primary transition-colors shadow">
      <span class="material-symbols-outlined text-[20px]">search</span>
      <span>Tìm việc ngay</span>
    </a>
  </section>

  <!-- PAGINATION -->
  <nav id="saved-jobs-pagination" aria-label="Phân trang việc làm đã lưu" class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm border border-outline-variant/30 flex flex-col sm:flex-row items-center justify-between gap-space-md <?= $jobs->count() <= 10 ? 'hidden' : '' ?>">
    <p class="font-body-sm text-body-sm text-on-surface-variant">
      Hiển thị <span id="showing-count" class="font-semibold text-on-surface">0–0</span> trên <span id="total-count" class="font-semibold text-on-surface"><?= number_format($jobs->count()) ?></span> việc làm phù hợp
    </p>
    <div class="flex items-center gap-3">
      <button id="previous-page" class="flex h-9 items-center gap-1 rounded-lg bg-surface-container px-3 text-xs font-semibold text-primary disabled:cursor-not-allowed disabled:opacity-40" type="button" aria-label="Trang trước">
        <span class="material-symbols-outlined text-[18px]">chevron_left</span> Trước
      </button>
      <span id="current-page" class="text-xs font-semibold text-on-surface-variant" aria-live="polite">Trang 1/1</span>
      <button id="next-page" class="flex h-9 items-center gap-1 rounded-lg bg-surface-container px-3 text-xs font-semibold text-primary disabled:cursor-not-allowed disabled:opacity-40" type="button" aria-label="Trang sau">
        Sau <span class="material-symbols-outlined text-[18px]">chevron_right</span>
      </button>
    </div>
  </nav>

</main>

  <template>
  <div id="job-detail-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="job-detail-title">
    <section class="w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-2xl">
      <header class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-200 bg-white p-5 sm:p-7">
        <div>
          <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-secondary">Chi tiết công việc</p>
          <h2 id="job-detail-title" class="text-xl font-bold text-primary sm:text-2xl"></h2>
          <p id="job-detail-company" class="mt-1 text-sm text-slate-600"></p>
        </div>
        <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" data-close-modal aria-label="Đóng chi tiết công việc">
          <span class="material-symbols-outlined">close</span>
        </button>
      </header>
      <div class="space-y-6 p-5 sm:p-7">
        <div id="job-detail-meta" class="grid gap-3 sm:grid-cols-2"></div>
        <section>
          <h3 class="mb-2 font-semibold text-primary">Mô tả công việc</h3>
          <p id="job-detail-description" class="text-sm leading-6 text-slate-600"></p>
        </section>
        <section data-job-section="requirements">
          <h3 class="mb-2 font-semibold text-primary">Yêu cầu ứng viên</h3>
          <ul id="job-detail-requirements" class="list-disc space-y-1 pl-5 text-sm leading-6 text-slate-600"></ul>
        </section>
        <section data-job-section="benefits">
          <h3 class="mb-2 font-semibold text-primary">Quyền lợi</h3>
          <ul id="job-detail-benefits" class="list-disc space-y-1 pl-5 text-sm leading-6 text-slate-600"></ul>
        </section>
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-5 sm:flex-row">
          <button type="button" data-close-modal class="rounded-lg border border-slate-300 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Đóng</button>
          <button type="button" id="open-application-modal" class="inline-flex items-center justify-center gap-2 rounded-lg bg-secondary px-5 py-2.5 font-semibold text-white hover:bg-primary">
            <span class="material-symbols-outlined text-lg">send</span> Ứng tuyển ngay
          </button>
        </div>
      </div>
    </section>
  </div>

  <div id="application-modal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="application-title">
    <section class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-2xl">
      <header class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-200 bg-white p-5 sm:p-7">
        <div>
          <p class="mb-1 text-xs font-semibold uppercase tracking-wider text-secondary">Nộp hồ sơ ứng tuyển</p>
          <h2 id="application-title" class="text-xl font-bold text-primary sm:text-2xl">Thông tin ứng viên</h2>
          <p id="application-job-title" class="mt-1 text-sm text-slate-600"></p>
        </div>
        <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" data-close-modal aria-label="Đóng form ứng tuyển">
          <span class="material-symbols-outlined">close</span>
        </button>
      </header>
      <form id="application-form" action="<?= e(route('candidate.applications.store')) ?>" method="POST" enctype="multipart/form-data" class="space-y-5 p-5 sm:p-7">
        <?= csrf_field() ?>
        <input type="hidden" name="job_id" id="application-job-id">
        <p class="rounded-lg bg-blue-50 p-3 text-sm leading-5 text-blue-900">CV của bạn sẽ được lưu an toàn và gửi trực tiếp cùng đơn ứng tuyển.</p>
        <div class="grid gap-4 sm:grid-cols-2">
          <label class="block space-y-1 text-sm font-medium text-slate-700">Họ và tên <span class="text-red-600">*</span>
            <input name="full_name" type="text" value="<?= e($candidate->full_name) ?>" autocomplete="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20">
          </label>
          <label class="block space-y-1 text-sm font-medium text-slate-700">Email <span class="text-red-600">*</span>
            <input name="email" type="email" value="<?= e($user->email) ?>" autocomplete="email" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20">
          </label>
          <label class="block space-y-1 text-sm font-medium text-slate-700">Số điện thoại <span class="text-red-600">*</span>
            <input name="phone" type="tel" value="<?= e($candidate->phone) ?>" autocomplete="tel" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20">
          </label>
          <label class="block space-y-1 text-sm font-medium text-slate-700">Địa chỉ
            <input name="address" type="text" value="<?= e($candidate->address) ?>" autocomplete="street-address" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20">
          </label>
        </div>
        <label class="block space-y-1 text-sm font-medium text-slate-700">CV của bạn (PDF, DOC, DOCX; tối đa 5 MB) <span class="text-red-600">*</span>
          <input id="application-cv" name="cv" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required class="block w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2">
        </label>
        <label class="block space-y-1 text-sm font-medium text-slate-700">Thư giới thiệu
          <textarea name="cover_letter" rows="4" maxlength="1000" placeholder="Giới thiệu ngắn gọn về bản thân..." class="w-full resize-y rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-secondary focus:ring-2 focus:ring-secondary/20"></textarea>
        </label>
        <label class="flex items-start gap-2 text-xs text-slate-600"><input type="checkbox" name="agree_terms" value="1" required><span>Tôi xác nhận thông tin trên là chính xác và đồng ý gửi hồ sơ đến nhà tuyển dụng.</span></label>
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-200 pt-5 sm:flex-row">
          <button type="button" data-close-modal class="rounded-lg border border-slate-300 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-50">Hủy</button>
          <button type="submit" class="rounded-lg bg-secondary px-5 py-2.5 font-semibold text-white hover:bg-primary">Gửi hồ sơ</button>
        </div>
      </form>
    </section>
  </div>
  </template>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-5 right-5 z-50 hidden bg-inverse-surface text-inverse-on-surface text-xs px-4 py-3 rounded-lg shadow-xl flex items-center gap-2">
    <span class="material-symbols-outlined text-secondary-fixed text-[18px]">info</span>
    <span id="toast-message">Thông báo hệ thống</span>
  </div>

  <!-- JAVASCRIPT: CANDIDATE INTERACTIONS & TOAST -->
  <script>
    (() => {
      const toast = document.getElementById('toast');
      const toastMessage = document.getElementById('toast-message');
      const candidateSidebar = document.getElementById('sidebar-candidate');
      const sidebarBackdrop = document.getElementById('sidebar-backdrop');
      const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
      let toastTimer;

      function notify(message) {
        if (!toast || !toastMessage) return;
        toastMessage.textContent = message;
        toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
      }

      function closeMobileMenu() {
        candidateSidebar.classList.remove('is-open');
        sidebarBackdrop.classList.add('hidden');
        mobileMenuToggle.setAttribute('aria-expanded', 'false');
      }

      mobileMenuToggle.addEventListener('click', () => {
        const isOpen = candidateSidebar.classList.toggle('is-open');
        sidebarBackdrop.classList.toggle('hidden', !isOpen);
        mobileMenuToggle.setAttribute('aria-expanded', String(isOpen));
      });
      sidebarBackdrop.addEventListener('click', closeMobileMenu);

      const savedJobsContainer = document.getElementById('saved-jobs-container');
      const savedJobCards = Array.from(savedJobsContainer.querySelectorAll('.job-card'));
      const savedSearch = document.getElementById('search-saved');
      const savedSort = document.getElementById('sort-saved');
      const emptyState = document.getElementById('empty-state');
      const pagination = document.getElementById('saved-jobs-pagination');
      const pageSize = 10;
      let currentPage = 1;
      let currentFilter = 'all';

      function normalizeSearch(value) {
        return value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('vi');
      }

      function getFilteredSavedJobs() {
        const query = normalizeSearch(savedSearch.value.trim());
        return savedJobCards.filter(card => {
          const text = normalizeSearch([
            card.dataset.search,
            card.dataset.requirements,
            card.dataset.benefits
          ].join(' '));
          if (query && !text.includes(query)) return false;
          if (currentFilter === 'open' && card.dataset.status !== 'open') return false;
          if (currentFilter === 'expiring' && card.dataset.expiring !== 'true') return false;
          if (currentFilter === 'applied' && card.dataset.applied !== 'true') return false;
          return true;
        });
      }

      function sortSavedJobs(cards) {
        const dateValue = value => value ? new Date(value).getTime() : 0;
        return cards.sort((left, right) => {
          switch (savedSort.value) {
            case 'oldest_saved':
              return dateValue(left.dataset.savedAt) - dateValue(right.dataset.savedAt);
            case 'salary':
              return Number(right.dataset.salary) - Number(left.dataset.salary);
            case 'deadline':
              return (left.dataset.deadline || '9999-12-31').localeCompare(right.dataset.deadline || '9999-12-31');
            default:
              return dateValue(right.dataset.savedAt) - dateValue(left.dataset.savedAt);
          }
        });
      }

      function renderPagination(pageCount) {
        const controls = pagination.querySelector('div');
        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        document.getElementById('current-page').textContent = `Trang ${currentPage}/${pageCount}`;
        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= pageCount;
        pagination.classList.toggle('hidden', pageCount <= 1);
        controls.setAttribute('aria-label', `Trang ${currentPage} trên ${pageCount}`);
      }

      function renderSavedJobs() {
        const filteredJobs = sortSavedJobs(getFilteredSavedJobs());
        const pageCount = Math.max(1, Math.ceil(filteredJobs.length / pageSize));
        currentPage = Math.min(currentPage, pageCount);
        const firstIndex = (currentPage - 1) * pageSize;
        const visibleJobs = filteredJobs.slice(firstIndex, firstIndex + pageSize);

        savedJobCards.forEach(card => card.classList.add('hidden'));
        visibleJobs.forEach(card => {
          card.classList.remove('hidden');
          savedJobsContainer.append(card);
        });

        document.getElementById('total-count').textContent = filteredJobs.length.toLocaleString('vi-VN');
        document.getElementById('showing-count').textContent = filteredJobs.length
          ? `${firstIndex + 1}–${firstIndex + visibleJobs.length}`
          : '0–0';
        emptyState.classList.toggle('hidden', filteredJobs.length > 0);
        document.getElementById('empty-state-title').textContent = savedJobCards.length
          ? 'Không tìm thấy việc làm phù hợp'
          : 'Bạn chưa lưu công việc nào';
        document.getElementById('empty-state-description').textContent = savedJobCards.length
          ? 'Thử thay đổi từ khóa hoặc bộ lọc để xem thêm cơ hội.'
          : 'Bấm vào biểu tượng lưu công việc khi tìm kiếm để theo dõi những vị trí ứng tuyển hấp dẫn tại đây.';
        renderPagination(pageCount);
      }

      savedSearch.addEventListener('input', () => {
        currentPage = 1;
        renderSavedJobs();
      });

      savedSort.addEventListener('change', () => {
        currentPage = 1;
        renderSavedJobs();
      });

      document.querySelectorAll('.saved-filter').forEach(button => {
        button.addEventListener('click', () => {
          currentFilter = button.dataset.filter;
          currentPage = 1;
          document.querySelectorAll('.saved-filter').forEach(filterButton => {
            const selected = filterButton === button;
            filterButton.setAttribute('aria-pressed', String(selected));
            filterButton.classList.toggle('bg-surface-container-lowest', selected);
            filterButton.classList.toggle('font-semibold', selected);
            filterButton.classList.toggle('text-primary', selected);
            filterButton.classList.toggle('text-on-surface-variant', !selected);
            filterButton.classList.toggle('shadow-sm', selected);
          });
          renderSavedJobs();
        });
      });

      document.getElementById('previous-page').addEventListener('click', () => {
        if (currentPage > 1) {
          currentPage -= 1;
          renderSavedJobs();
        }
      });

      document.getElementById('next-page').addEventListener('click', () => {
        const pageCount = Math.ceil(getFilteredSavedJobs().length / pageSize);
        if (currentPage < pageCount) {
          currentPage += 1;
          renderSavedJobs();
        }
      });

      document.querySelectorAll('[data-remove-saved-form]').forEach(form => {
        form.addEventListener('submit', event => {
          const title = form.closest('.job-card')?.dataset.title || 'công việc này';
          if (!window.confirm(`Bạn có chắc muốn bỏ lưu "${title}" không?`)) {
            event.preventDefault();
          }
        });
      });

      document.querySelectorAll('.job-card').forEach(card => {
        card.addEventListener('click', event => {
          if (event.target.closest('button, a')) return;
          window.location.href = `/views/candidate/job-detail.php?id=${encodeURIComponent(card.dataset.jobId)}`;
        });
      });

      document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
          closeMobileMenu();
        }
      });

      document.querySelectorAll('.save-job').forEach(button => {
        button.addEventListener('click', () => {
          const saved = button.getAttribute('aria-pressed') === 'true';
          button.setAttribute('aria-pressed', String(!saved));
          const icon = button.querySelector('.material-symbols-outlined');
          if (icon) {
            icon.textContent = !saved ? 'bookmark' : 'bookmark_border';
          }
          button.classList.toggle('text-secondary', !saved);
          notify(!saved ? 'Đã lưu việc làm vào danh sách quan tâm.' : 'Đã bỏ lưu việc làm.');
        });
      });

      const notificationButton = document.getElementById('notifications-button');
      if (notificationButton) {
        notificationButton.addEventListener('click', () => {
          window.location.href = '/views/candidate/notifications.php';
        });
      }

      renderSavedJobs();
    })();
  </script>
</body>
</html>