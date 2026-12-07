<?php
$salaryMin = (float) ($job->salary_min ?? 0);
$salaryMax = (float) ($job->salary_max ?? 0);
$formatSalary = static function ($minimum, $maximum): string {
    $minimum = (float) ($minimum ?? 0);
    $maximum = (float) ($maximum ?? 0);
    if ($minimum && $maximum) {
        return number_format($minimum / 1000000, 0).' - '.number_format($maximum / 1000000, 0).' triệu';
    }
    if ($minimum) {
        return 'Từ '.number_format($minimum / 1000000, 0).' triệu';
    }
    if ($maximum) {
        return 'Đến '.number_format($maximum / 1000000, 0).' triệu';
    }

    return 'Thỏa thuận';
};
$salaryLabel = $formatSalary($salaryMin, $salaryMax);
$employmentLabels = [
    'full_time' => 'Toàn thời gian',
    'part_time' => 'Bán thời gian',
    'hybrid' => 'Hybrid',
    'remote' => 'Từ xa',
    'internship' => 'Thực tập',
];
$employmentLabel = $employmentLabels[$job->employment_type] ?? 'Chưa cập nhật';
$jobDeadline = $job->deadline ? \Illuminate\Support\Carbon::parse($job->deadline) : null;
$companyVerified = ($job->company_verification_status ?? null) === 'verified';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta content="web_standard" name="shell-type" />
  <title><?= e($job->title) ?> - ArchHire</title>
    <link rel="icon" type="image/x-icon" href="/images/logo.ico">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />

  <style>
    @layer base {
      html, body {
        margin: 0;
        padding: 0;
      }
      body {
        overscroll-behavior: none;
      }
    }
    ::-webkit-scrollbar {
      display: none;
    }
  </style>

  <!-- Tailwind CSS & Config -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "on-background": "#0e1c2f",
            "error-container": "#ffdad6",
            "inverse-on-surface": "#ebf1ff",
            "background": "#f9f9ff",
            "secondary": "#0051d5",
            "primary-container": "#1e3a8a",
            "outline": "#757682",
            "on-secondary-fixed": "#00174b",
            "on-primary-container": "#90a8ff",
            "on-tertiary-fixed": "#001f26",
            "tertiary-fixed": "#acedff",
            "outline-variant": "#c5c5d3",
            "on-secondary-container": "#fefcff",
            "on-primary": "#ffffff",
            "on-surface": "#0e1c2f",
            "primary": "#00236f",
            "surface-container-high": "#dee8ff",
            "inverse-surface": "#243145",
            "surface-container-lowest": "#ffffff",
            "secondary-fixed": "#dbe1ff",
            "inverse-primary": "#b6c4ff",
            "secondary-fixed-dim": "#b4c5ff",
            "tertiary": "#002f38",
            "tertiary-container": "#004754",
            "on-surface-variant": "#444651",
            "on-error": "#ffffff",
            "on-primary-fixed-variant": "#264191",
            "surface-container": "#e7eeff",
            "surface-container-highest": "#d6e3fe",
            "on-error-container": "#93000a",
            "on-secondary-fixed-variant": "#003ea8",
            "surface-container-low": "#f0f3ff",
            "primary-fixed": "#dce1ff",
            "error": "#ba1a1a",
            "on-tertiary-container": "#1dbcda",
            "surface-bright": "#f9f9ff",
            "surface-variant": "#d6e3fe",
            "secondary-container": "#316bf3",
            "surface": "#f9f9ff",
            "on-tertiary": "#ffffff",
            "primary-fixed-dim": "#b6c4ff",
            "on-secondary": "#ffffff",
            "on-tertiary-fixed-variant": "#004e5c",
            "surface-dim": "#cddbf5",
            "on-primary-fixed": "#00164e",
            "surface-tint": "#4059aa",
            "tertiary-fixed-dim": "#4cd7f6"
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          spacing: {
            "gutter-mobile": "1rem",
            "space-xs": "0.25rem",
            "margin-mobile": "1rem",
            "space-sm": "0.5rem",
            "space-lg": "1.5rem",
            "gutter": "1.5rem",
            "margin": "2rem",
            "space-xl": "2.5rem",
            "space-md": "1rem"
          },
          fontFamily: {
            "headline-sm": ["Be Vietnam Pro"],
            "headline-xl-mobile": ["Be Vietnam Pro"],
            "body-md": ["Be Vietnam Pro"],
            "headline-lg": ["Be Vietnam Pro"],
            "label-lg": ["Be Vietnam Pro"],
            "body-lg": ["Be Vietnam Pro"],
            "headline-lg-mobile": ["Be Vietnam Pro"],
            "body-sm": ["Be Vietnam Pro"],
            "headline-xl": ["Be Vietnam Pro"],
            "label-sm": ["Be Vietnam Pro"],
            "headline-md": ["Be Vietnam Pro"],
            "label-md": ["Be Vietnam Pro"]
          },
          fontSize: {
            "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }],
            "headline-xl-mobile": ["30px", { "lineHeight": "38px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
            "body-md": ["14px", { "lineHeight": "22px", "fontWeight": "400" }],
            "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.015em", "fontWeight": "700" }],
            "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }],
            "body-lg": ["16px", { "lineHeight": "26px", "fontWeight": "400" }],
            "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
            "body-sm": ["13px", { "lineHeight": "18px", "fontWeight": "400" }],
            "headline-xl": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "label-sm": ["11px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "600" }],
            "headline-md": ["22px", { "lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
            "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" }]
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page min-h-screen bg-background font-body-md text-on-surface antialiased flex">
  <?php include __DIR__ . '/menu.php'; ?>
  <div class="pl-0 md:pl-64 flex min-h-screen min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-outline-variant/30 bg-surface-container-lowest px-4 shadow-sm sm:px-8">
      <div class="flex min-w-0 items-center gap-2 text-body-sm text-on-surface-variant">
        <a href="/views/candidate/dashboard.php" class="hidden hover:text-primary sm:inline">Ứng viên</a>
        <span class="material-symbols-outlined hidden text-[16px] sm:inline">chevron_right</span>
        <a href="/views/candidate/jobs.php" class="hidden hover:text-primary sm:inline">Việc làm</a>
        <span class="material-symbols-outlined hidden text-[16px] sm:inline">chevron_right</span>
        <span class="truncate font-label-lg text-primary">Chi tiết việc làm</span>
      </div>
      <div class="flex shrink-0 items-center gap-2 sm:gap-4">
        <a href="/views/candidate/notifications.php" class="relative rounded-lg p-2 text-on-surface-variant hover:bg-surface-container" aria-label="Thông báo">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <?php if (($unreadNotificationCount ?? 0) > 0): ?><span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white"></span><?php endif; ?>
        </a>
        <div class="hidden h-6 w-px bg-outline-variant/40 sm:block"></div>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

  <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-6 bg-background p-4 sm:p-6 lg:p-8">
    <?php if (session('status') || $errors->any()): ?>
      <div role="<?= $errors->any() ? 'alert' : 'status' ?>" class="w-full rounded-lg border px-4 py-3 text-sm <?= $errors->any() ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' ?>"><?= e(session('status') ?? $errors->first()) ?></div>
    <?php endif; ?>
      <!-- Job Summary Hero Card -->
      <section class="mt-space-lg w-full">
        <div class="relative bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-md overflow-hidden">
          <div class="absolute -top-24 -right-24 w-96 h-96 bg-gradient-to-br from-secondary/10 via-primary/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>
          
          <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
            <!-- Logo & Details -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-lg min-w-0">
              <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-xl bg-surface-container flex items-center justify-center p-3 shadow-sm flex-shrink-0">
                <?php if ($job->company_logo): ?>
                  <img class="h-full w-full rounded-lg object-contain" alt="<?= e($job->company_name) ?>" src="<?= e($job->company_logo) ?>" />
                <?php else: ?>
                  <span class="text-2xl font-bold text-primary"><?= e(\Illuminate\Support\Str::substr($job->company_name ?? 'J', 0, 2)) ?></span>
                <?php endif; ?>
                <?php if ($companyVerified): ?>
                  <span class="absolute -bottom-1.5 -right-1.5 flex items-center justify-center rounded-full bg-emerald-600 p-1 text-on-primary shadow-sm" title="Doanh nghiệp đã xác minh">
                    <span class="material-symbols-outlined text-xs font-bold" style="font-variation-settings: 'FILL' 1;">verified</span>
                  </span>
                <?php endif; ?>
              </div>
              
              <div class="flex flex-col gap-1.5 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <?php if ($job->category_name): ?><span class="rounded-full bg-secondary-fixed px-2.5 py-0.5 font-label-sm font-semibold uppercase tracking-wide text-on-secondary-fixed"><?= e($job->category_name) ?></span><?php endif; ?>
                  <span class="rounded-full bg-surface-container px-2.5 py-0.5 font-label-sm font-semibold text-on-surface-variant"><?= e($employmentLabel) ?></span>
                  <span class="text-on-surface-variant font-body-sm text-body-sm flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">schedule</span> Đăng <?= e(\Illuminate\Support\Carbon::parse($job->created_at)->diffForHumans()) ?>
                  </span>
                </div>
                
                <h1 class="font-headline-lg text-headline-lg text-on-background tracking-tight">
                  <?= e($job?->title ?? 'Chi tiết công việc') ?>
                </h1>
                
                <div class="flex flex-wrap items-center gap-x-space-md gap-y-1 text-on-surface-variant font-body-md text-body-md">
                  <a class="font-semibold text-secondary hover:text-primary transition-colors flex items-center gap-1" href="/views/companies/companies.php">
                    <?= e($job?->company_name ?? 'Nhà tuyển dụng') ?>
                    <?php if ($companyVerified): ?><span class="material-symbols-outlined text-sm text-emerald-600" style="font-variation-settings: 'FILL' 1;">check_circle</span><?php endif; ?>
                  </a>
                  <span class="hidden sm:inline text-outline-variant">•</span>
                  <span class="flex items-center gap-1 text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-sm">alarm_on</span>
                    <?= $jobDeadline ? 'Hạn nộp '.e($jobDeadline->format('d/m/Y')) : 'Không giới hạn' ?>
                  </span>
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
              <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
              Đang nhận hồ sơ
            </span>
            <span class="text-on-surface-variant font-label-sm text-label-sm">Mã việc làm: #<?= e($job->id) ?></span>
                </div>
              </div>
            </div>

            <!-- Call to Action Buttons -->
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-space-sm flex-shrink-0">
              <?php if ($job): ?>
                <form action="<?= e(route('candidate.jobs.save')) ?>" method="POST">
                  <?= csrf_field() ?>
                  <input type="hidden" name="job_id" value="<?= e($job->id) ?>">
                  <button class="h-11 px-4 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-all flex items-center gap-2 font-label-lg text-label-lg group" type="submit" title="<?= $isSaved ? 'Bỏ lưu tin này' : 'Lưu tin này' ?>" aria-pressed="<?= $isSaved ? 'true' : 'false' ?>">
                    <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors"><?= $isSaved ? 'bookmark' : 'bookmark_border' ?></span>
                    <span class="hidden sm:inline"><?= $isSaved ? 'Đã lưu' : 'Lưu tin' ?></span>
                  </button>
                </form>
              <?php endif; ?>
              <button type="button" class="h-11 px-4 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-all flex items-center gap-2 font-label-lg text-label-lg group" onclick="shareJob()" title="Chia sẻ công việc">
                <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">share</span>
                <span class="hidden sm:inline">Chia sẻ</span>
              </button>
              <button type="button" id="btn-ai-analyze-cv" class="h-11 px-4 rounded-lg bg-violet-50 text-violet-700 hover:bg-violet-100 transition-all flex items-center gap-2 font-label-lg text-label-lg">
                <span class="material-symbols-outlined text-[18px]">analytics</span>
                <span class="hidden sm:inline">Phân tích CV</span>
              </button>
              <?php if ($isApplied): ?>
                <a class="inline-flex h-11 items-center gap-2 rounded-lg bg-blue-50 px-5 font-label-lg text-blue-700" href="/views/candidate/applications.php">Đã ứng tuyển · Xem đơn</a>
              <?php else: ?>
                <a href="/views/candidate/apply.php?id=<?= e($job->id) ?>" class="inline-flex h-11 items-center gap-2 rounded-lg bg-secondary px-6 font-label-lg text-label-lg text-on-primary shadow-sm transition-all hover:bg-primary hover:shadow-md">
                  <span class="material-symbols-outlined text-base">send</span>
                  <span>Ứng tuyển ngay</span>
                </a>
              <?php endif; ?>
            </div>
          </div>

          <section id="cv-ai-result" class="hidden mt-space-lg rounded-xl border border-violet-200 bg-violet-50 p-space-lg">
            <div class="flex items-start justify-between gap-3">
              <div>
                <p class="font-label-sm text-label-sm uppercase text-violet-700">Trí tuệ nhân tạo</p>
                <h3 class="mt-1 font-headline-sm text-headline-sm text-primary">Kết quả phân tích CV</h3>
              </div>
              <button type="button" id="btn-close-cv-ai" class="rounded-full p-1 text-violet-700 hover:bg-violet-100" aria-label="Đóng kết quả">
                <span class="material-symbols-outlined">close</span>
              </button>
            </div>
            <div id="cv-ai-content" class="mt-4"></div>
          </section>

          <!-- Quick Metrics Grid -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-space-md mt-space-lg pt-space-md bg-surface-container-low rounded-xl p-space-md">
            <div class="flex items-center gap-space-sm">
              <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-emerald-600 shadow-sm flex-shrink-0">
                <span class="material-symbols-outlined">payments</span>
              </div>
              <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Mức lương</p>
                <p class="font-headline-sm text-headline-sm text-emerald-700 font-bold"><?= e($salaryLabel) ?> <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">/ tháng</span></p>
              </div>
            </div>
            
            <div class="flex items-center gap-space-sm">
              <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shadow-sm flex-shrink-0">
                <span class="material-symbols-outlined">location_on</span>
              </div>
              <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Địa điểm làm việc</p>
                <p class="font-label-lg text-label-lg text-on-surface"><?= e($job?->location ?? 'Chưa cập nhật') ?></p>
              </div>
            </div>

            <div class="flex items-center gap-space-sm">
              <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm flex-shrink-0">
                <span class="material-symbols-outlined">psychology</span>
              </div>
              <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Kinh nghiệm</p>
                <p class="font-label-lg text-label-lg text-on-surface"><?= e($job?->experience ?? 'Không yêu cầu') ?></p>
              </div>
            </div>

            <div class="flex items-center gap-space-sm">
              <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-on-surface-variant shadow-sm flex-shrink-0">
                <span class="material-symbols-outlined">event_available</span>
              </div>
              <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Hạn nộp hồ sơ</p>
                <p class="font-label-lg text-label-lg text-on-surface font-semibold text-error"><?= $job?->deadline ? e(\Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y')) : 'Không giới hạn' ?></p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Main Split Layout (70% Left - 30% Right) -->
      <section class="mt-space-lg w-full pb-space-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
          
          <!-- Left Column: Detailed Job Description -->
          <div class="lg:col-span-8 flex flex-col gap-space-lg">
            <!-- Job Category -->
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-sm">
              <h3 class="font-label-lg text-label-lg text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary text-base">category</span>
                Ngành nghề
              </h3>
              <p class="font-body-sm text-on-surface-variant"><?= e($job->category_name ?: 'Chưa phân loại') ?></p>
            </div>

            <!-- Section 1: Job Description -->
            <div class="bg-surface-container-lowest p-space-lg lg:p-space-xl rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-sm pb-space-sm">
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
                  <span class="material-symbols-outlined text-lg">assignment</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface">Mô tả Công việc (Job Description)</h2>
              </div>
              
              <p class="whitespace-pre-line font-body-md text-body-md text-on-surface-variant leading-relaxed"><?= e($job?->description ?? 'Không tìm thấy tin tuyển dụng. Hãy quay lại danh sách việc làm để chọn một vị trí.') ?></p>
            </div>

            <!-- Section 2: Job Requirements -->
            <div class="bg-surface-container-lowest p-space-lg lg:p-space-xl rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-sm pb-space-sm">
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
                  <span class="material-symbols-outlined text-lg">verified_user</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface">Yêu cầu Công việc (Job Requirements)</h2>
              </div>
              
              <p class="whitespace-pre-line font-body-md text-body-md text-on-surface-variant"><?= e($job?->requirements ?? 'Nhà tuyển dụng chưa cập nhật yêu cầu ứng viên.') ?></p>
            </div>

            <!-- Section 3: Benefits & Perks -->
            <div class="bg-surface-container-lowest p-space-lg lg:p-space-xl rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-sm pb-space-sm">
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-emerald-600">
                  <span class="material-symbols-outlined text-lg">card_giftcard</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface">Quyền lợi &amp; Đãi ngộ (Benefits &amp; Perks)</h2>
              </div>
              
              <p class="whitespace-pre-line font-body-sm text-body-sm text-on-surface-variant"><?= e($job->benefits ?: 'Nhà tuyển dụng chưa cập nhật quyền lợi.') ?></p>
              <?php if (false): ?>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                <div class="p-space-md bg-surface-container-low rounded-xl flex items-start gap-3">
                  <div class="p-2 bg-emerald-100 text-emerald-800 rounded-lg">
                    <span class="material-symbols-outlined text-xl">monetization_on</span>
                  </div>
                  <div>
                    <h3 class="font-label-lg text-label-lg text-on-surface">Thưởng &amp; Thu nhập</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Tháng lương thứ 13 cam kết + Thưởng hiệu quả kinh doanh dự án hàng quý (tổng từ 2 - 3 tháng lương bổ sung).</p>
                  </div>
                </div>
                <div class="p-space-md bg-surface-container-low rounded-xl flex items-start gap-3">
                  <div class="p-2 bg-secondary-fixed text-on-secondary-fixed rounded-lg">
                    <span class="material-symbols-outlined text-xl">medical_services</span>
                  </div>
                  <div>
                    <h3 class="font-label-lg text-label-lg text-on-surface">Chăm sóc Sức khoẻ Toàn diện</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Gói Bảo hiểm sức khoẻ cao cấp PVI Care (nội/ngoại trú &amp; nha khoa) chi trả cho cả nhân viên và người thân trực hệ.</p>
                  </div>
                </div>

                <div class="p-space-md bg-surface-container-low rounded-xl flex items-start gap-3">
                  <div class="p-2 bg-primary-fixed text-on-primary-fixed rounded-lg">
                    <span class="material-symbols-outlined text-xl">laptop_mac</span>
                  </div>
                  <div>
                    <h3 class="font-label-lg text-label-lg text-on-surface">Trang thiết bị Đỉnh cao</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Cấp mới MacBook Pro M3 Max (36GB RAM) + Màn hình rời kép Dell UltraSharp 27" 4K cùng phụ kiện công thái học.</p>
                  </div>
                </div>

                <div class="p-space-md bg-surface-container-low rounded-xl flex items-start gap-3">
                  <div class="p-2 bg-tertiary-fixed text-on-tertiary-fixed rounded-lg">
                    <span class="material-symbols-outlined text-xl">school</span>
                  </div>
                  <div>
                    <h3 class="font-label-lg text-label-lg text-on-surface">Đào tạo &amp; Chứng chỉ Quốc tế</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Tài trợ 100% lệ phí thi chứng chỉ AWS, Kubernetes, Coursera Plus; Ngân sách đào tạo cá nhân 25,000,000 VNĐ/năm.</p>
                  </div>
                </div>

                <div class="p-space-md bg-surface-container-low rounded-xl flex items-start gap-3">
                  <div class="p-2 bg-surface-container text-secondary rounded-lg">
                    <span class="material-symbols-outlined text-xl">beach_access</span>
                  </div>
                  <div>
                    <h3 class="font-label-lg text-label-lg text-on-surface">Nghỉ phép &amp; Du lịch</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">15 ngày phép năm hưởng nguyên lương. Company trip 4 sao định kỳ tại Đà Nẵng / Phú Quốc, teambuilding hàng quý.</p>
                  </div>
                </div>

                <div class="p-space-md bg-surface-container-low rounded-xl flex items-start gap-3">
                  <div class="p-2 bg-surface-container text-secondary rounded-lg">
                    <span class="material-symbols-outlined text-xl">free_breakfast</span>
                  </div>
                  <div>
                    <h3 class="font-label-lg text-label-lg text-on-surface">Phụ cấp &amp; Môi trường</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Phụ cấp ăn trưa 1,200,000 VNĐ/tháng, miễn phí gửi xe tầng hầm, quầy pantry ngập tràn snack, trà sữa và cà phê hạt.</p>
                  </div>
                </div>
              </div>
              <?php endif; ?>
            </div>

            <!-- Section 4: Work Location & Schedule -->
            <div class="bg-surface-container-lowest p-space-lg lg:p-space-xl rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-sm pb-space-sm">
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
                  <span class="material-symbols-outlined text-lg">apartment</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface">Địa điểm làm việc &amp; Thời gian</h2>
              </div>
              
              <div class="flex flex-col gap-space-sm font-body-md text-body-md text-on-surface-variant">
                <div class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1">pin_drop</span>
                  <div>
                    <p class="font-semibold text-on-surface">Địa điểm làm việc:</p>
                    <p><?= e($job->location ?: 'Chưa cập nhật địa điểm làm việc.') ?></p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1">access_time</span>
                  <div>
                    <p class="font-semibold text-on-surface">Thời gian làm việc:</p>
                    <p><?= e($employmentLabel) ?></p>
                  </div>
                </div>
                <?php if ($job->company_address): ?>
                <div class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1">sync_alt</span>
                  <div>
                    <p class="font-semibold text-on-surface">Địa chỉ công ty:</p>
                    <p><?= e($job->company_address) ?></p>
                  </div>
                </div>
                <?php endif; ?>
              </div>

              <div class="flex min-h-24 items-center gap-3 rounded-xl bg-surface-container-low p-4">
                <span class="material-symbols-outlined text-3xl text-secondary">location_on</span>
                <div>
                  <p class="font-label-sm text-on-surface-variant">Địa điểm tuyển dụng</p>
                  <p class="font-label-lg text-on-surface"><?= e($job->location ?: 'Chưa cập nhật địa điểm') ?></p>
                </div>
              </div>
            </div>

            <!-- Bottom CTA Banner -->
            <div class="bg-surface-container p-space-md rounded-xl flex flex-col sm:flex-row items-center justify-between gap-space-md">
              <div>
                <h4 class="font-label-lg text-label-lg text-primary">Bạn đã sẵn sàng gia nhập <?= e($job?->company_name ?? 'công ty') ?>?</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Hoàn tất hồ sơ ứng tuyển trực tuyến cho vị trí <?= e($job?->title ?? 'đang tuyển') ?>.</p>
              </div>
              <?php if ($isApplied): ?>
                <a class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-blue-50 px-8 font-label-lg text-blue-700 sm:w-auto" href="/views/candidate/applications.php">Bạn đã ứng tuyển · Xem đơn</a>
              <?php else: ?>
                <a href="/views/candidate/apply.php?id=<?= e($job->id) ?>" class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-secondary px-8 font-label-lg text-label-lg text-on-primary shadow-sm transition-colors hover:bg-primary sm:w-auto">
                  <span class="material-symbols-outlined text-base">send</span>
                  Ứng tuyển công việc này
                </a>
              <?php endif; ?>
            </div>
          </div>

          <!-- Right Column: Sidebar -->
          <div class="lg:col-span-4 flex flex-col gap-space-lg">
            <!-- Company Profile Card -->
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-md">
                <div class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center p-2 flex-shrink-0">
                  <img class="w-full h-full object-contain" alt="<?= e($job?->company_name ?? 'Nhà tuyển dụng') ?>" src="<?= e($job?->company_logo ?: '/images/logo.ico') ?>" />
                </div>
                <div class="min-w-0">
                  <h3 class="font-label-lg text-label-lg text-on-surface truncate"><?= e($job?->company_name ?? 'Nhà tuyển dụng') ?></h3>
                  <p class="font-body-sm text-body-sm text-secondary truncate"><?= e($job?->company_address ?? 'Thông tin công ty') ?></p>
                </div>
              </div>

              <div class="flex flex-col gap-space-xs text-on-surface-variant font-body-sm text-body-sm pt-space-xs">
                <div class="flex items-center justify-between py-1.5">
                  <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">public</span> Trụ sở
                  </span>
                  <span class="font-semibold text-on-surface"><?= e($job?->company_address ?? 'Chưa cập nhật') ?></span>
                </div>
                <div class="flex items-center justify-between py-1.5">
                  <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">verified</span> Trạng thái
                  </span>
                  <span class="flex items-center gap-1 font-semibold <?= $companyVerified ? 'text-emerald-700' : 'text-amber-700' ?>">
                    <span class="material-symbols-outlined text-sm"><?= $companyVerified ? 'check_circle' : 'pending' ?></span>
                    <?= $companyVerified ? 'Đã xác minh' : 'Chưa xác minh' ?>
                  </span>
                </div>
              </div>

              <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3"><?= e($job->company_description ?: 'Doanh nghiệp chưa cập nhật phần giới thiệu.') ?></p>
            </div>

            <!-- Job Meta Highlights Card -->
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
              <h3 class="font-label-lg text-label-lg text-on-surface">Thông tin tuyển dụng</h3>
              <div class="flex flex-col gap-space-sm font-body-sm text-body-sm">
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary flex-shrink-0">
                    <span class="material-symbols-outlined text-sm">military_tech</span>
                  </div>
                  <div>
                    <p class="text-on-surface-variant">Cấp bậc</p>
                    <p class="font-semibold text-on-surface"><?= e($job?->experience ?? 'Không yêu cầu') ?></p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary flex-shrink-0">
                    <span class="material-symbols-outlined text-sm">person_add</span>
                  </div>
                  <div>
                    <p class="text-on-surface-variant">Ngành nghề</p>
                    <p class="font-semibold text-on-surface"><?= e($job->category_name ?: 'Chưa phân loại') ?></p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary flex-shrink-0">
                    <span class="material-symbols-outlined text-sm">badge</span>
                  </div>
                  <div>
                    <p class="text-on-surface-variant">Hình thức làm việc</p>
                    <p class="font-semibold text-on-surface"><?= e($employmentLabel) ?></p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary flex-shrink-0">
                    <span class="material-symbols-outlined text-sm">schedule</span>
                  </div>
                  <div>
                    <p class="text-on-surface-variant">Ngày đăng</p>
                    <p class="font-semibold text-on-surface"><?= e(\Illuminate\Support\Carbon::parse($job->created_at)->diffForHumans()) ?></p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Related Jobs Stream -->
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center justify-between">
                <h3 class="font-label-lg text-label-lg text-on-surface">Việc làm IT tương tự</h3>
                <a class="font-label-sm text-label-sm text-secondary hover:underline" href="/views/candidate/jobs.php">Xem thêm</a>
              </div>

              <div class="flex flex-col gap-space-md">
                <?php if ($relatedJobs->isEmpty()): ?>
                  <p class="text-sm text-on-surface-variant">Chưa có việc làm liên quan.</p>
                <?php endif; ?>
                <?php foreach ($relatedJobs as $relatedJob): ?>
                  <a href="/views/candidate/job-detail.php?id=<?= e($relatedJob->id) ?>" class="p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-all">
                    <h4 class="font-label-md text-label-md text-on-surface font-semibold"><?= e($relatedJob->title) ?></h4>
                    <p class="font-body-sm text-body-sm text-on-surface-variant"><?= e($relatedJob->company_name ?? 'Nhà tuyển dụng') ?> · <?= e($relatedJob->location ?? 'Linh hoạt') ?></p>
                    <span class="text-emerald-700 font-label-sm text-label-sm"><?= e($formatSalary($relatedJob->salary_min, $relatedJob->salary_max)) ?></span>
                  </a>
                <?php endforeach; ?>
                <?php if (false): ?>
                <!-- Related Job 1 -->
                <div class="p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-all flex flex-col gap-2 group cursor-pointer">
                  <div class="flex items-start justify-between gap-2">
                    <div>
                      <h4 class="font-label-md text-label-md text-on-surface group-hover:text-secondary font-semibold transition-colors">
                        Technical Lead Java Backend
                      </h4>
                      <p class="font-body-sm text-body-sm text-on-surface-variant">FPT Software • Hà Nội</p>
                    </div>
                    <span class="text-emerald-700 font-label-sm text-label-sm font-semibold flex-shrink-0">$2,200 - $3,500</span>
                  </div>
                  <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">Java Spring</span>
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">Kafka</span>
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">Microservices</span>
                  </div>
                </div>
                <!-- Related Job 2 -->
                <div class="p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-all flex flex-col gap-2 group cursor-pointer">
                  <div class="flex items-start justify-between gap-2">
                    <div>
                      <h4 class="font-label-md text-label-md text-on-surface group-hover:text-secondary font-semibold transition-colors">
                        Frontend Engineer (Next.js, TS)
                      </h4>
                      <p class="font-body-sm text-body-sm text-on-surface-variant">VNG Corporation • Remote</p>
                    </div>
                    <span class="text-emerald-700 font-label-sm text-label-sm font-semibold flex-shrink-0">$1,500 - $2,400</span>
                  </div>
                  <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">ReactJS</span>
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">Next.js</span>
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">TailwindCSS</span>
                  </div>
                </div>

                <!-- Related Job 3 -->
                <div class="p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-all flex flex-col gap-2 group cursor-pointer">
                  <div class="flex items-start justify-between gap-2">
                    <div>
                      <h4 class="font-label-md text-label-md text-on-surface group-hover:text-secondary font-semibold transition-colors">
                        Senior DevOps Engineer (AWS/K8s)
                      </h4>
                      <p class="font-body-sm text-body-sm text-on-surface-variant">Viettel High Tech • Hà Nội</p>
                    </div>
                    <span class="text-emerald-700 font-label-sm text-label-sm font-semibold flex-shrink-0">$2,000 - $3,200</span>
                  </div>
                  <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">Terraform</span>
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">Kubernetes</span>
                    <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">CI/CD</span>
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Career Support Banner -->
            <div class="bg-gradient-to-br from-primary-container to-primary p-space-lg rounded-xl text-on-primary shadow-sm flex flex-col gap-space-sm relative overflow-hidden">
              <div class="relative z-10">
                <span class="material-symbols-outlined text-3xl text-on-primary-container">article</span>
                <h4 class="font-label-lg text-label-lg mt-2">Cần nâng cấp CV chuẩn IT?</h4>
                <p class="font-body-sm text-body-sm text-on-primary-container mt-1">Sử dụng công cụ tạo CV trực tuyến của ArchHire IT để tối ưu hóa từ khóa ATS chuẩn quốc tế.</p>
                <a class="mt-space-md inline-flex items-center gap-2 px-4 py-2 bg-on-primary text-primary font-label-sm text-label-sm font-semibold rounded-lg hover:bg-surface-container transition-colors shadow-sm" href="/views/candidate/create-cv.php">
                  Tạo CV ngay
                  <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <template>
      <div class="fixed inset-0 z-50 bg-inverse-surface/60 backdrop-blur-sm hidden flex items-center justify-center p-4" id="applyModal">
        <div class="bg-surface-container-lowest w-full max-w-xl rounded-2xl shadow-2xl overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200">
          <!-- Modal Header -->
          <div class="px-space-lg py-space-md bg-surface-container flex items-center justify-between">
            <div>
              <span class="text-secondary font-label-sm text-label-sm font-semibold uppercase tracking-wider">Hồ sơ ứng tuyển trực tuyến</span>
              <h3 class="font-headline-sm text-headline-sm text-on-surface">Ứng tuyển <?= e($job?->title ?? 'vị trí này') ?></h3>
            </div>
            <button class="w-8 h-8 rounded-full bg-surface-container-highest hover:bg-surface-container-high text-on-surface-variant flex items-center justify-center transition-colors" type="button">
              <span class="material-symbols-outlined text-lg">close</span>
            </button>
          </div>

          <!-- Modal Body -->
          <form action="<?= e(route('candidate.applications.store')) ?>" method="POST" enctype="multipart/form-data" class="p-space-lg flex flex-col gap-space-md max-h-[819px] overflow-y-auto" id="applyForm">
            <?= csrf_field() ?>
            <input type="hidden" name="job_id" value="<?= e($job?->id) ?>">
            <?php if ($errors->any()): ?><p role="alert" class="text-sm text-error"><?= e($errors->first()) ?></p><?php endif; ?>
            <!-- CV Upload Option -->
            <div class="flex flex-col gap-2">
              <label class="font-label-md text-label-md text-on-surface flex items-center justify-between">
                <span>Tải lên CV của bạn <span class="text-error">*</span></span>
                <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">Hỗ trợ PDF, DOCX (≤ 5MB)</span>
              </label>

              <!-- Dropzone Container -->
              <div class="cursor-pointer border-2 border-dashed border-outline-variant hover:border-secondary bg-surface-container-low rounded-xl p-space-lg text-center flex flex-col items-center justify-center gap-2 transition-all" id="dropzone" role="button" tabindex="0" aria-label="Chọn hoặc kéo thả CV">
                <div class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center text-secondary">
                  <span class="material-symbols-outlined text-2xl">cloud_upload</span>
                </div>
                <div>
                  <p class="font-label-md text-label-md text-on-surface font-semibold">Nhấn để tải file lên hoặc kéo thả vào đây</p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5" id="fileNameDisplay">CV tiếng Anh hoặc tiếng Việt chuẩn PDF</p>
                </div>
                <input accept=".pdf,.docx,.doc" class="hidden" id="cvFileInput" name="cv" required onclick="event.stopPropagation()" onchange="handleFileSelect(event)" type="file" />
              </div>

            </div>

            <!-- Personal Info Inputs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
              <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm text-on-surface font-semibold">Họ và Tên <span class="text-error">*</span></label>
                <input class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-on-surface font-body-md text-body-md outline-none" name="full_name" required="" type="text" value="<?= e(old('full_name', $candidate->full_name)) ?>" />
              </div>
              <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm text-on-surface font-semibold">Số điện thoại <span class="text-error">*</span></label>
                <input class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-on-surface font-body-md text-body-md outline-none" name="phone" required="" type="tel" value="<?= e(old('phone', $candidate->phone)) ?>" />
              </div>
            </div>

            <div class="flex flex-col gap-1">
              <label class="font-label-sm text-label-sm text-on-surface font-semibold">Email nhận phản hồi <span class="text-error">*</span></label>
              <input class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-on-surface font-body-md text-body-md outline-none" name="email" required="" type="email" value="<?= e(old('email', $user->email)) ?>" />
            </div>

            <!-- Cover Letter Textarea -->
            <div class="flex flex-col gap-1">
              <label class="font-label-sm text-label-sm text-on-surface font-semibold">Thư giới thiệu ngắn (Cover letter)</label>
              <textarea name="cover_letter" maxlength="1000" class="p-3 rounded-lg bg-surface-container-lowest border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-on-surface font-body-sm text-body-sm outline-none resize-none" placeholder="Giới thiệu ngắn gọn về bản thân..." rows="3"><?= e(old('cover_letter')) ?></textarea>
            </div>

            <!-- Notice -->
            <div class="flex items-start gap-2 p-2.5 bg-surface-container-low rounded-lg text-on-surface-variant font-body-sm text-body-sm">
              <span class="material-symbols-outlined text-sm text-secondary mt-0.5">lock</span>
              <span>Hồ sơ của bạn sẽ được gửi đến <?= e($job?->company_name ?? 'nhà tuyển dụng') ?>.</span>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between gap-space-sm pt-space-xs">
              <label class="flex items-center gap-2 text-xs text-on-surface-variant"><input type="checkbox" name="agree_terms" value="1" required> Tôi đồng ý gửi hồ sơ.</label>
              <a class="h-10 px-5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" href="/views/candidate/job-detail.php?id=<?= e($job->id) ?>">Quay lại tin tuyển dụng</a>
              <button class="h-10 px-6 rounded-lg bg-secondary hover:bg-primary text-on-primary font-label-md text-label-md shadow-sm transition-colors flex items-center gap-2" type="submit">
                <span class="material-symbols-outlined text-base">check_circle</span>
                Nộp hồ sơ ứng tuyển
              </button>
            </div>
          </form>
        </div>
      </div>
      </template>

      <!-- Toast Notification -->
      <div class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-3 bg-surface-container-lowest px-4 py-3 rounded-xl shadow-xl" id="toastNotification">
        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center" id="toastIconContainer">
          <span class="material-symbols-outlined text-base">task_alt</span>
        </div>
        <div>
          <p class="font-label-md text-label-md text-on-surface font-semibold" id="toastTitle">Thành công</p>
          <p class="font-body-sm text-body-sm text-on-surface-variant" id="toastMessage">Thao tác đã được thực hiện.</p>
        </div>
      </div>
    </div>

    <!-- JavaScript Handlers -->
    <script>
      function shareJob() {
        if (navigator.share) {
          navigator.share({
            title: <?= json_encode(($job?->title ?? 'Việc làm').' - '.($job?->company_name ?? 'ArchHire'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
            url: window.location.href
          }).catch((error) => {
            if (error && error.name !== 'AbortError') {
              showToast('Không thể chia sẻ', 'Trình duyệt không thể mở chức năng chia sẻ.');
            }
          });
        } else {
          if (!navigator.clipboard || !navigator.clipboard.writeText) {
            showToast('Không thể sao chép', 'Vui lòng sao chép địa chỉ trang từ thanh trình duyệt.');
            return;
          }
          navigator.clipboard.writeText(window.location.href).then(() => {
            showToast('Đã sao chép liên kết', 'Link tuyển dụng đã được lưu vào bộ nhớ tạm để chia sẻ.');
          }).catch(() => {
            showToast('Không thể sao chép', 'Vui lòng sao chép địa chỉ trang từ thanh trình duyệt.');
          });
        }
      }

      function showToast(title, message) {
        const toast = document.getElementById('toastNotification');
        const toastTitle = document.getElementById('toastTitle');
        const toastMsg = document.getElementById('toastMessage');

        if (toast && toastTitle && toastMsg) {
          toastTitle.textContent = title;
          toastMsg.textContent = message;

          toast.classList.remove('translate-y-20', 'opacity-0');
          toast.classList.add('translate-y-0', 'opacity-100');

          setTimeout(() => {
            toast.classList.add('translate-y-20', 'opacity-0');
            toast.classList.remove('translate-y-0', 'opacity-100');
          }, 4000);
        }
      }

      const aiAnalyzeButton = document.getElementById('btn-ai-analyze-cv');
      const aiResult = document.getElementById('cv-ai-result');
      const aiContent = document.getElementById('cv-ai-content');
      aiAnalyzeButton?.addEventListener('click', async () => {
        aiAnalyzeButton.disabled = true;
        aiAnalyzeButton.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span class="hidden sm:inline">Đang phân tích...</span>';
        try {
          const response = await fetch('<?= route('candidate.ai.analyze-cv') ?>', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': '<?= csrf_token() ?>'
            },
            body: JSON.stringify({ job_id: <?= (int) $job->id ?> })
          });
          const result = await response.json();
          if (result.status !== 'success') throw new Error(result.message || 'Không thể phân tích CV.');
          const data = result.data;
          const list = (items) => (Array.isArray(items) ? items : []).map(item => `<li>${String(item).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]))}</li>`).join('');
          aiContent.innerHTML = `
            <div class="grid gap-4 md:grid-cols-[120px_minmax(0,1fr)]">
              <div class="rounded-xl bg-white p-4 text-center">
                <p class="text-3xl font-bold text-violet-700">${Number(data.match_score || 0)}%</p>
                <p class="mt-1 text-xs text-on-surface-variant">Độ phù hợp</p>
              </div>
              <div class="text-sm text-on-surface-variant">${String(data.summary || '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]))}</div>
            </div>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
              <div class="rounded-lg bg-white p-4"><h4 class="font-semibold text-primary">Điểm mạnh</h4><ul class="mt-2 list-disc pl-5 text-sm">${list(data.strengths)}</ul></div>
              <div class="rounded-lg bg-white p-4"><h4 class="font-semibold text-primary">Cần cải thiện</h4><ul class="mt-2 list-disc pl-5 text-sm">${list(data.improvements || data.missing_skills)}</ul></div>
            </div>`;
          aiResult.classList.remove('hidden');
          aiResult.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } catch (error) {
          showToast('Không thể phân tích CV', error.message);
        } finally {
          aiAnalyzeButton.disabled = false;
          aiAnalyzeButton.innerHTML = '<span class="material-symbols-outlined text-[18px]">analytics</span><span class="hidden sm:inline">Phân tích CV</span>';
        }
      });
      document.getElementById('btn-close-cv-ai')?.addEventListener('click', () => aiResult.classList.add('hidden'));

    </script>
  </main>
  </div>

</body>
</html>