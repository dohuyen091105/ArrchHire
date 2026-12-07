<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta content="web_standard" name="shell-type"/>
  <title>ArchHire - Tìm kiếm việc làm</title>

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
    .job-listing-card { cursor: pointer; }
    .job-listing-card button, .job-listing-card a { cursor: pointer; }
  </style>
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page bg-background font-body-md text-body-md text-on-surface antialiased min-h-screen flex">

  <!-- SIDEBAR NAVIGATION -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-0 md:pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-surface-container-lowest border-b border-outline-variant/30 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-on-surface-variant text-body-sm">
        <span>Ứng viên</span>
        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
        <span class="text-primary font-label-lg">Cổng Tìm Việc & Tuyển Dụng IT</span>
      </div>

      <div class="flex items-center gap-4">
        <button id="notifications-button" class="relative p-2 rounded-lg text-on-surface-variant hover:bg-surface-container transition-colors">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-error rounded-full ring-2 ring-white"></span>
        </button>

        <div class="h-6 w-px bg-outline-variant/40"></div>

        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="mx-auto w-full max-w-[1500px] flex-1 space-y-6 bg-background p-4 sm:p-6 lg:p-8">
      <?php if (session('status') || $errors->any()): ?>
        <div role="<?= $errors->any() ? 'alert' : 'status' ?>" class="w-full rounded-lg border px-4 py-3 text-sm <?= $errors->any() ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' ?>"><?= e(session('status') ?? $errors->first()) ?></div>
      <?php endif; ?>
      <div class="flex flex-col w-full">
        
        <!-- Top Ambient Banner & Search Module -->
        <section class="w-full py-3 sm:py-4">
          <div class="relative z-10 w-full">

            <!-- Headline Block -->
            <div class="mb-5 flex flex-col items-start gap-4 text-left">
              <div class="max-w-2xl">
                <span class="mb-3 inline-flex items-center gap-2 rounded-full border border-secondary/10 bg-secondary/5 px-3 py-1 text-xs font-semibold text-secondary">
                  <span class="material-symbols-outlined text-[16px]">work</span>
                  Tìm kiếm cơ hội nghề nghiệp
                </span>
                <h1 class="mb-2 font-headline-xl text-headline-xl tracking-tight text-primary">
                  Tìm công việc phù hợp với bạn
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant">
                  Khám phá cơ hội việc làm được xác thực từ các công ty công nghệ hàng đầu
                </p>
              </div>
            </div>

            <!-- Master Search Hub -->
            <div class="relative z-20 w-full rounded-xl border border-outline-variant/30 bg-surface-container-lowest p-3 shadow-md shadow-primary/5 sm:p-4">
              <form action="<?= e(route('candidate.page', ['page' => 'jobs'])) ?>" method="GET" class="grid grid-cols-1 items-stretch gap-3 md:grid-cols-12">
                <?php foreach (['salary', 'sort', 'category_id', 'employment_type', 'experience'] as $preservedFilter): ?>
                  <?php if (!empty($filters[$preservedFilter])): ?>
                    <input type="hidden" name="<?= e($preservedFilter) ?>" value="<?= e($filters[$preservedFilter]) ?>">
                  <?php endif; ?>
                <?php endforeach; ?>
                <!-- Keyword input -->
                <div class="flex min-h-12 items-center gap-2.5 rounded-lg border border-transparent bg-surface-container-low px-3 py-2.5 transition-all hover:border-outline-variant/50 focus-within:border-secondary/40 focus-within:bg-surface-container-lowest focus-within:shadow-md focus-within:ring-4 focus-within:ring-secondary/10 md:col-span-6">
                  <span class="material-symbols-outlined text-secondary text-[22px]">search</span>
                  <div class="flex flex-col w-full min-w-0">
                    <label class="font-label-sm text-label-sm text-on-surface-variant leading-none mb-1" for="search-keyword">Chức danh, kỹ năng hoặc công ty</label>
                    <input name="keyword" class="bg-transparent border-none outline-none font-body-md text-body-md text-on-surface placeholder:text-outline w-full p-0" id="search-keyword" placeholder="Ví dụ: Backend, ReactJS, Solution Architect..." type="text" value="<?= e($filters['keyword'] ?? '') ?>"/>
                  </div>
                  <button aria-label="Xóa từ khóa" class="rounded-md p-1 text-outline transition-colors hover:bg-surface-container hover:text-on-surface" title="Xóa từ khóa" type="button" onclick="document.getElementById('search-keyword').value=''">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                  </button>
                </div>

                <!-- Location selection -->
                <div class="flex min-h-12 items-center gap-2.5 rounded-lg border border-transparent bg-surface-container-low px-3 py-2.5 transition-all hover:border-outline-variant/50 focus-within:border-secondary/40 focus-within:bg-surface-container-lowest focus-within:shadow-md focus-within:ring-4 focus-within:ring-secondary/10 md:col-span-4">
                  <span class="material-symbols-outlined text-primary text-[22px]">location_on</span>
                  <div class="flex flex-col w-full min-w-0">
                    <label class="font-label-sm text-label-sm text-on-surface-variant leading-none mb-1" for="search-location">Địa điểm làm việc</label>
                    <select name="location" class="w-full cursor-pointer border-none bg-transparent p-0 font-body-md text-body-md font-semibold text-on-surface outline-none" id="search-location">
                      <option value="all">Tất cả địa điểm</option>
                      <option <?= ($filters['location'] ?? '') === 'hn' ? 'selected' : '' ?> value="hn">Hà Nội</option>
                      <option <?= ($filters['location'] ?? '') === 'hcm' ? 'selected' : '' ?> value="hcm">TP. Hồ Chí Minh</option>
                      <option <?= ($filters['location'] ?? '') === 'dn' ? 'selected' : '' ?> value="dn">Đà Nẵng</option>
                      <option <?= ($filters['location'] ?? '') === 'remote' ? 'selected' : '' ?> value="remote">Toàn quốc / Remote</option>
                    </select>
                  </div>
                </div>

                <!-- Action Button -->
                <div class="md:col-span-2">
                  <button class="flex h-full min-h-12 w-full items-center justify-center gap-2 rounded-lg bg-secondary px-3 py-2.5 font-label-lg text-label-lg text-on-secondary shadow-sm transition-all hover:bg-primary hover:shadow-md focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-secondary/25 active:scale-[0.98]" type="submit">
                    <span class="material-symbols-outlined text-[20px]">manage_search</span>
                    <span>Tìm việc ngay</span>
                  </button>
                </div>
              </form>

              <?php
                $activeFilters = [];
                if (!empty($filters['keyword'])) $activeFilters[] = $filters['keyword'];
                if (!empty($filters['location']) && $filters['location'] !== 'all') $activeFilters[] = ['hn' => 'Hà Nội', 'hcm' => 'TP. Hồ Chí Minh', 'dn' => 'Đà Nẵng', 'remote' => 'Remote'][$filters['location']] ?? $filters['location'];
                if (!empty($filters['category_id'])) $activeFilters[] = $categories->firstWhere('id', (int) $filters['category_id'])?->name;
                if (!empty($filters['employment_type'])) $activeFilters[] = ['full_time' => 'Toàn thời gian', 'part_time' => 'Bán thời gian', 'hybrid' => 'Hybrid', 'remote' => 'Từ xa', 'internship' => 'Thực tập'][$filters['employment_type']] ?? $filters['employment_type'];
                if (!empty($filters['experience'])) $activeFilters[] = $filters['experience'];
                if (!empty($filters['salary'])) $activeFilters[] = ['under-15' => 'Dưới 15 triệu', '15-25' => '15 - 25 triệu', '25-40' => '25 - 40 triệu', 'over-40' => 'Trên 40 triệu', 'negotiable' => 'Thỏa thuận'][$filters['salary']] ?? $filters['salary'];
                $activeFilters = array_filter($activeFilters);
              ?>
              <?php if ($activeFilters): ?>
                <div class="mt-3 flex flex-wrap items-center gap-2 px-1 text-xs">
                  <span class="font-semibold text-on-surface-variant">Đang áp dụng bộ lọc</span>
                  <?php foreach ($activeFilters as $activeFilter): ?><span class="rounded-full bg-surface-container px-3 py-1 text-primary"><?= e($activeFilter) ?></span><?php endforeach; ?>
                  <a class="font-semibold text-secondary hover:underline" href="<?= e(route('candidate.page', ['page' => 'jobs'])) ?>">Xóa tất cả</a>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </section>

        <!-- Main Portal Layout: Sidebar + Listings -->
        <section class="w-full py-space-xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
            
            <!-- ================= RIGHT COLUMN: ADVANCED FILTER SIDEBAR ================= -->
            <aside class="order-2 lg:col-span-4 xl:col-span-3 space-y-space-md">
              <form action="<?= e(route('candidate.page', ['page' => 'jobs'])) ?>" method="GET" class="space-y-space-md">
                <?php foreach (['keyword', 'location', 'sort'] as $preservedFilter): ?>
                  <?php if (!empty($filters[$preservedFilter])): ?>
                    <input type="hidden" name="<?= e($preservedFilter) ?>" value="<?= e($filters[$preservedFilter]) ?>">
                  <?php endif; ?>
                <?php endforeach; ?>
                <div class="rounded-xl bg-surface-container-lowest p-space-md shadow-sm">
                  <div class="mb-4 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                      <span class="material-symbols-outlined text-secondary">tune</span>
                      <h2 class="font-headline-sm text-headline-sm text-primary">Bộ lọc nâng cao</h2>
                    </div>
                    <a class="text-xs font-semibold text-secondary hover:underline" href="<?= e(route('candidate.page', ['page' => 'jobs'])) ?>">Đặt lại</a>
                  </div>
                  <div class="space-y-4">
                    <label class="block text-sm font-semibold text-on-surface" for="filter-category">Ngành nghề
                      <select id="filter-category" name="category_id" class="mt-2 w-full rounded-lg border border-outline-variant/50 bg-surface-container-low px-3 py-2.5 text-sm font-normal">
                        <option value="">Tất cả ngành nghề</option>
                        <?php foreach ($categories as $category): ?>
                          <option value="<?= e($category->id) ?>" <?= (string) ($filters['category_id'] ?? '') === (string) $category->id ? 'selected' : '' ?>><?= e($category->name) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </label>
                    <label class="block text-sm font-semibold text-on-surface" for="filter-employment">Hình thức làm việc
                      <select id="filter-employment" name="employment_type" class="mt-2 w-full rounded-lg border border-outline-variant/50 bg-surface-container-low px-3 py-2.5 text-sm font-normal">
                        <option value="">Tất cả hình thức</option>
                        <?php foreach (['full_time' => 'Toàn thời gian', 'part_time' => 'Bán thời gian', 'hybrid' => 'Hybrid', 'remote' => 'Từ xa', 'internship' => 'Thực tập'] as $type => $label): ?>
                          <option value="<?= e($type) ?>" <?= ($filters['employment_type'] ?? '') === $type ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </label>
                    <label class="block text-sm font-semibold text-on-surface" for="filter-experience">Cấp bậc
                      <select id="filter-experience" name="experience" class="mt-2 w-full rounded-lg border border-outline-variant/50 bg-surface-container-low px-3 py-2.5 text-sm font-normal">
                        <option value="">Tất cả cấp bậc</option>
                        <?php foreach (['Thực tập sinh', 'Junior', 'Middle', 'Senior', 'Trưởng nhóm / Quản lý'] as $level): ?>
                          <option value="<?= e($level) ?>" <?= ($filters['experience'] ?? '') === $level ? 'selected' : '' ?>><?= e($level) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </label>
                    <label class="block text-sm font-semibold text-on-surface" for="filter-salary">Mức lương
                      <select id="filter-salary" name="salary" class="mt-2 w-full rounded-lg border border-outline-variant/50 bg-surface-container-low px-3 py-2.5 text-sm font-normal">
                        <option value="">Tất cả mức lương</option>
                        <?php foreach (['under-15' => 'Dưới 15 triệu', '15-25' => '15 - 25 triệu', '25-40' => '25 - 40 triệu', 'over-40' => 'Trên 40 triệu', 'negotiable' => 'Thỏa thuận'] as $range => $label): ?>
                          <option value="<?= e($range) ?>" <?= ($filters['salary'] ?? '') === $range ? 'selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                      </select>
                    </label>
                  </div>
                  <button class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg bg-secondary px-4 py-3 text-sm font-semibold text-white transition hover:bg-primary" type="submit">
                    <span class="material-symbols-outlined text-[18px]">filter_alt</span> Áp dụng bộ lọc
                  </button>
                </div>
              </form>
            </aside>

            <?php if (false): ?><aside>
              <!-- Filter Header Box -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-space-xs">
                  <span class="material-symbols-outlined text-secondary text-[20px]">tune</span>
                  <h2 class="font-headline-sm text-headline-sm text-primary">Bộ lọc nâng cao</h2>
                </div>
                <button class="font-label-sm text-label-sm text-on-surface-variant hover:text-error transition-colors flex items-center gap-1" type="button">
                  <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                  Đặt lại
                </button>
              </div>

              <!-- Filter Group: Địa điểm -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
                <div class="flex items-center justify-between mb-space-sm">
                  <h3 class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-outline">apartment</span>
                    Địa điểm làm việc
                  </h3>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">4</span>
                </div>
                <div class="space-y-space-xs">
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input checked="" class="w-4 h-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary" type="checkbox"/>
                      Hà Nội
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant group-hover:bg-surface-container-lowest">482</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary" type="checkbox"/>
                      TP. Hồ Chí Minh
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant group-hover:bg-surface-container-lowest">618</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary" type="checkbox"/>
                      Đà Nẵng
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant group-hover:bg-surface-container-lowest">124</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary" type="checkbox"/>
                      Hải Phòng / Khác
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant group-hover:bg-surface-container-lowest">39</span>
                  </label>
                </div>
              </div>

              <!-- Filter Group: Loại hình làm việc -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
                <div class="flex items-center justify-between mb-space-sm">
                  <h3 class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-outline">work_outline</span>
                    Hình thức làm việc
                  </h3>
                </div>
                <div class="space-y-space-xs">
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input checked="" class="w-4 h-4 rounded text-secondary cursor-pointer accent-secondary" type="checkbox"/>
                      Toàn thời gian (Full-time)
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">940</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 rounded text-secondary cursor-pointer accent-secondary" type="checkbox"/>
                      Linh hoạt / Hybrid
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">210</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 rounded text-secondary cursor-pointer accent-secondary" type="checkbox"/>
                      Làm việc từ xa (Remote)
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">86</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 rounded text-secondary cursor-pointer accent-secondary" type="checkbox"/>
                      Thực tập (Internship)
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">45</span>
                  </label>
                </div>
              </div>

              <!-- Filter Group: Mức lương -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
                <div class="flex items-center justify-between mb-space-sm">
                  <h3 class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-outline">payments</span>
                    Mức thu nhập hàng tháng
                  </h3>
                </div>
                <div class="space-y-space-xs">
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio"/>
                      Tất cả mức lương
                    </span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio"/>
                      Dưới 15 triệu VND
                    </span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">110</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg bg-surface-container/60 cursor-pointer transition-colors">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-primary font-semibold">
                      <input checked="" class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio"/>
                      15 - 25 triệu VND
                    </span>
                    <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container-lowest text-primary">435</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio"/>
                      25 - 40 triệu VND
                    </span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">360</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio"/>
                      Trên 40 triệu VND ($1,800+)
                    </span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">185</span>
                  </label>
                  <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                    <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                      <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio"/>
                      Thỏa thuận theo năng lực
                    </span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">160</span>
                  </label>
                </div>
              </div>

              <!-- Filter Group: Cấp bậc / Trình độ -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
                <div class="flex items-center justify-between mb-space-sm">
                  <h3 class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-outline">military_tech</span>
                    Cấp bậc chuyên môn
                  </h3>
                </div>
                <div class="grid grid-cols-2 gap-1.5">
                  <label class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer text-center text-on-surface font-body-sm text-body-sm flex flex-col items-center">
                    <input class="sr-only" type="checkbox"/>
                    <span>Fresher / Intern</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">88 việc</span>
                  </label>
                  <label class="p-2 rounded-lg bg-surface-container text-primary font-semibold cursor-pointer text-center font-body-sm text-body-sm flex flex-col items-center shadow-sm">
                    <input checked="" class="sr-only" type="checkbox"/>
                    <span>Junior</span>
                    <span class="font-label-sm text-label-sm text-primary">312 việc</span>
                  </label>
                  <label class="p-2 rounded-lg bg-surface-container text-primary font-semibold cursor-pointer text-center font-body-sm text-body-sm flex flex-col items-center shadow-sm">
                    <input checked="" class="sr-only" type="checkbox"/>
                    <span>Middle</span>
                    <span class="font-label-sm text-label-sm text-primary">450 việc</span>
                  </label>
                  <label class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer text-center text-on-surface font-body-sm text-body-sm flex flex-col items-center">
                    <input class="sr-only" type="checkbox"/>
                    <span>Senior</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">280 việc</span>
                  </label>
                  <label class="col-span-2 p-2 rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer text-center text-on-surface font-body-sm text-body-sm flex items-center justify-between px-3">
                    <input class="sr-only" type="checkbox"/>
                    <span>Lead / Engineering Manager</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant">120 việc</span>
                  </label>
                </div>
              </div>

              <!-- Filter Group: Công nghệ & Ngôn ngữ -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
                <div class="flex items-center justify-between mb-space-sm">
                  <h3 class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[18px] text-outline">code</span>
                    Công nghệ & Framework
                  </h3>
                </div>
                <div class="flex flex-wrap gap-1.5">
                  <button class="px-space-sm py-1 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm flex items-center gap-1 shadow-sm" type="button">
                    PHP <span class="material-symbols-outlined text-[14px]">check</span>
                  </button>
                  <button class="px-space-sm py-1 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm flex items-center gap-1 shadow-sm" type="button">
                    Laravel <span class="material-symbols-outlined text-[14px]">check</span>
                  </button>
                  <button class="px-space-sm py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors" type="button">
                    ReactJS
                  </button>
                  <button class="px-space-sm py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors" type="button">
                    NodeJS
                  </button>
                  <button class="px-space-sm py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors" type="button">
                    Python
                  </button>
                  <button class="px-space-sm py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors" type="button">
                    Java
                  </button>
                  <button class="px-space-sm py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors" type="button">
                    Docker
                  </button>
                  <button class="px-space-sm py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors" type="button">
                    MySQL
                  </button>
                  <button class="px-space-sm py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors" type="button">
                    AWS
                  </button>
                </div>
              </div>
            </aside><?php endif; ?>

            <!-- ================= LEFT COLUMN: JOB LISTINGS & TOOLBAR ================= -->
            <main class="order-1 lg:col-span-8 xl:col-span-9 flex flex-col space-y-space-md">
              <!-- Results Bar & Sorters -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
                <div class="flex items-center gap-space-sm">
                  <span class="w-3 h-3 rounded-full bg-secondary"></span>
                  <div>
                    <p class="font-headline-sm text-headline-sm text-primary">
                      Tìm thấy <span class="text-secondary font-bold"><?= number_format($jobs->total()) ?></span> việc làm phù hợp
                    </p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Cập nhật thời gian thực từ các đối tác công nghệ</p>
                  </div>
                </div>
                
                <!-- Sort dropdown control -->
                <div class="flex items-center gap-space-sm">
                  <label class="font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap" for="job-sort">Sắp xếp theo:</label>
                  <form action="<?= e(route('candidate.page', ['page' => 'jobs'])) ?>" method="GET" class="relative min-w-[170px]">
                    <?php foreach (['keyword', 'location', 'salary', 'category_id', 'employment_type', 'experience'] as $preservedFilter): ?>
                      <?php if (!empty($filters[$preservedFilter])): ?><input type="hidden" name="<?= e($preservedFilter) ?>" value="<?= e($filters[$preservedFilter]) ?>"><?php endif; ?>
                    <?php endforeach; ?>
                    <select name="sort" class="w-full rounded-lg bg-surface-container-low py-2 pl-3 pr-8 text-label-md text-on-surface outline-none transition-colors focus:bg-surface-container" id="job-sort" onchange="this.form.submit()">
                      <option value="newest" <?= ($filters['sort'] ?? 'newest') === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                      <option value="salary" <?= ($filters['sort'] ?? '') === 'salary' ? 'selected' : '' ?>>Lương cao nhất</option>
                      <option value="deadline" <?= ($filters['sort'] ?? '') === 'deadline' ? 'selected' : '' ?>>Hạn nộp gần nhất</option>
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute right-2.5 top-2.5 text-[18px] text-on-surface-variant">expand_more</span>
                  </form>
                </div>
              </div>

              <!-- ================= JOB CARDS STREAM ================= -->
              <?php if ($jobs->isEmpty()): ?>
                <p class="rounded-xl bg-white p-8 text-center text-sm text-slate-500">Không tìm thấy việc làm phù hợp.</p>
              <?php endif; ?>
              <?php foreach ($jobs as $job): ?>
                <?php
                  $salaryLabel = 'Thỏa thuận';
                  if ($job->salary_min && $job->salary_max) {
                      $salaryLabel = number_format($job->salary_min / 1000000, 0).' - '.number_format($job->salary_max / 1000000, 0).' triệu';
                  } elseif ($job->salary_min) {
                      $salaryLabel = 'Từ '.number_format($job->salary_min / 1000000, 0).' triệu';
                  } elseif ($job->salary_max) {
                      $salaryLabel = 'Đến '.number_format($job->salary_max / 1000000, 0).' triệu';
                  }
                  $employmentLabels = ['full_time' => 'Toàn thời gian', 'part_time' => 'Bán thời gian', 'hybrid' => 'Hybrid', 'remote' => 'Từ xa', 'internship' => 'Thực tập'];
                ?>
                <article data-job-id="<?= e($job->id) ?>"
                  data-description="<?= e($job->description) ?>"
                  data-requirements="<?= e($job->requirements ?? '') ?>"
                  data-benefits="<?= e($job->benefits ?? '') ?>"
                  data-title="<?= e($job->title) ?>"
                  data-company="<?= e($job->company_name ?? 'Nhà tuyển dụng') ?>"
                  class="job-listing-card group relative rounded-xl bg-white p-space-lg shadow-sm transition-all hover:shadow-xl">
                  <div class="flex flex-col justify-between gap-space-md sm:flex-row">
                    <div class="flex min-w-0 items-start gap-space-md">
                      <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface-container-low p-2">
                        <?php if ($job->company_logo): ?>
                          <img src="<?= e($job->company_logo) ?>" alt="<?= e($job->company_name) ?>" class="h-full w-full object-contain">
                        <?php else: ?>
                          <span class="font-bold text-primary"><?= e(\Illuminate\Support\Str::substr($job->company_name ?? 'J', 0, 2)) ?></span>
                        <?php endif; ?>
                      </div>
                      <div class="min-w-0">
                        <p class="mb-1 text-xs text-on-surface-variant"><?= e($job->company_name ?? 'Nhà tuyển dụng') ?></p>
                        <h3 class="mb-2 text-lg font-bold text-on-surface"><a href="/views/candidate/job-detail.php?id=<?= e($job->id) ?>"><?= e($job->title) ?></a></h3>
                        <div class="mb-3 flex flex-wrap gap-3 text-xs text-on-surface-variant">
                          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">payments</span><?= e($salaryLabel) ?></span>
                          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">location_on</span><?= e($job->location ?: 'Linh hoạt') ?></span>
                          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">work_outline</span><?= e($employmentLabels[$job->employment_type] ?? 'Linh hoạt') ?></span>
                          <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">badge</span><?= e($job->experience ?: 'Không yêu cầu kinh nghiệm') ?></span>
                          <?php if ($job->created_at): ?><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">history</span><?= e(\Illuminate\Support\Carbon::parse($job->created_at)->diffForHumans()) ?></span><?php endif; ?>
                          <?php if ($job->deadline): ?><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">event</span>Hạn nộp <?= e(\Illuminate\Support\Carbon::parse($job->deadline)->format('d/m/Y')) ?></span><?php endif; ?>
                        </div>
                        <p class="text-xs leading-5 text-on-surface-variant"><?= e(\Illuminate\Support\Str::limit($job->description, 220)) ?></p>
                      </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-2 sm:flex-col sm:items-end">
                      <form action="<?= e(route('candidate.jobs.save')) ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="job_id" value="<?= e($job->id) ?>">
                        <button class="save-job rounded-lg p-2 text-primary hover:bg-surface-container" type="submit" title="<?= in_array($job->id, $savedJobIds, true) ? 'Bỏ lưu việc làm' : 'Lưu việc làm' ?>" aria-label="<?= in_array($job->id, $savedJobIds, true) ? 'Bỏ lưu việc làm' : 'Lưu việc làm' ?>">
                          <span class="material-symbols-outlined"><?= in_array($job->id, $savedJobIds, true) ? 'bookmark' : 'bookmark_border' ?></span>
                        </button>
                      </form>
                      <a class="rounded-lg bg-secondary px-4 py-2 text-xs font-semibold text-white hover:bg-primary" href="/views/candidate/apply.php?id=<?= e($job->id) ?>">Ứng tuyển ngay</a>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
              <?php if (false): ?>
              
              <!-- JOB 1: PHP Backend Developer - TechViet Solutions (Featured) -->
              <article data-job-id="1" class="job-listing-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
                <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                  <div class="flex items-start gap-space-md w-full">
                    <!-- Company Logo -->
                    <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                      <img class="w-full h-full object-contain" alt="TechViet Solutions Logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB8OoVzhlBQ80Lvaj_D1XfCw0n3zQ87qtMaMwebXdTrf8mz4AnWYHM86sSq2FPufTGp4qaga8OobmWej0klXEcend4Q1kMFyR6Tcp08uKVwxMlu8IdpyXok0jLELUV_GT9B0I0V8Q5OgfGXJo7ItiuIPOjJJ9zlwHbY5w9BAEIvfxxAMu_6UwPcPgg8xUtGD3sA6GT9MYe2gys6MSn_rEaFSopE5shXcEl26qqiXtdDRwfxJrjveP6B-w"/>
                    </div>
                    <!-- Main Details -->
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center gap-space-xs flex-wrap mb-1">
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-secondary-fixed text-primary font-semibold">
                          <span class="material-symbols-outlined text-[14px]">verified</span> Đối tác Vàng
                        </span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">TechViet Solutions</span>
                        <span class="text-outline-variant">•</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                          <span class="material-symbols-outlined text-[14px]">group</span> 150 - 300 nhân sự
                        </span>
                      </div>
                      <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
                        <a class="focus:outline-none" href="#job-detail" data-open-job-details>PHP Backend Developer (Laravel / Clean Architecture)</a>
                      </h3>
                      <!-- Key Attributes Bar -->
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
                          <span class="material-symbols-outlined text-[16px] text-outline">schedule</span>
                          Toàn thời gian
                        </span>
                        <span class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-outline">history</span>
                          2 giờ trước
                        </span>
                      </div>
                      <!-- Tags & Tech Stack -->
                      <div class="flex flex-wrap items-center gap-1.5 mb-space-sm">
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">PHP</span>
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Laravel</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">MySQL</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Docker</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">RESTful API</span>
                      </div>
                    </div>
                  </div>
                  <!-- Action Column -->
                  <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-space-sm shrink-0 pt-2 sm:pt-0">
                    <button class="save-job w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button" aria-pressed="false">
                      <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                    </button>
                    <button class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" type="button" data-apply-job>
                      Ứng tuyển ngay
                    </button>
                  </div>
                </div>
              </article>

              <!-- JOB 2: Senior Fullstack Developer - FPT Software -->
              <article data-job-id="2" class="job-listing-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
                <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                  <div class="flex items-start gap-space-md w-full">
                    <!-- Company Logo -->
                    <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                      <img class="w-full h-full object-contain" alt="FPT Software Logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_-gF1NZBUD4GFQTpuqIq44KE4wznHj9j88VCZ4wCNWd_CLyKyCF43AP3oMAXHmv3fko4t7GIaQfZ0Jy_hLhPrCv0AcH2Owdw2b9yDwRsK1NTHEKiuqSwt7CbH-iCUbCMxJJQXxqGXCi76XviomIbP0lhS8Uka3K_yi1__wqmK3OaGvIG0WJp-1hgb7Xd3B2gipdar0WIGvmnI1XRHiAATCcjMMq14fF8g4dKcE-680vf06rL-oCvcgA"/>
                    </div>
                    <!-- Main Details -->
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center gap-space-xs flex-wrap mb-1">
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-semibold">
                          <span class="material-symbols-outlined text-[14px]">bolt</span> Hot Job
                        </span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">FPT Software</span>
                        <span class="text-outline-variant">•</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                          <span class="material-symbols-outlined text-[14px]">public</span> Tập đoàn Đa quốc gia
                        </span>
                      </div>
                      <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
                        <a class="focus:outline-none" href="#job-detail" data-open-job-details>Senior Fullstack Developer (Node.js & React / Cloud Native)</a>
                      </h3>
                      <!-- Key Attributes Bar -->
                      <div class="flex flex-wrap items-center gap-y-1 gap-x-space-md font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                        <span class="flex items-center gap-1 text-primary font-label-md text-label-md px-2.5 py-1 rounded-md bg-surface-container">
                          <span class="material-symbols-outlined text-[16px] text-secondary">payments</span>
                          $1,500 - $2,500 USD
                        </span>
                        <span class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                          TP. Hồ Chí Minh (Quận 9 / Hybrid)
                        </span>
                        <span class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-outline">work</span>
                          Senior
                        </span>
                        <span class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-outline">history</span>
                          4 giờ trước
                        </span>
                      </div>
                      <!-- Tags & Tech Stack -->
                      <div class="flex flex-wrap items-center gap-1.5 mb-space-sm">
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Node.js</span>
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">React</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">TypeScript</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">AWS</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">NestJS</span>
                      </div>
                    </div>
                  </div>
                  <!-- Action Column -->
                  <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-space-sm shrink-0 pt-2 sm:pt-0">
                    <button class="save-job w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button" aria-pressed="false">
                      <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                    </button>
                    <button class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" type="button" data-apply-job>
                      Ứng tuyển ngay
                    </button>
                  </div>
                </div>
              </article>

              <!-- JOB 3: Java Spring Boot Engineer - VNG Corporation -->
              <article data-job-id="3" class="job-listing-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
                <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                  <div class="flex items-start gap-space-md w-full">
                    <!-- Company Logo -->
                    <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                      <img class="w-full h-full object-contain" alt="VNG Corporation Logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0r4Zro9sGKDF_D-EZKtc55nwxE3WGGty0b4cePByRCi7UiA5yRtEGmx652j2CSDs-ZL2xrvJTg_aS6kkb01EISqjinBqodRC81Ajflaj4Sn5yoBRcagozq79BwinutNvx1eeCtjbIHuoclurYJs16G0j67He-ZltlZrmCT_54RpDThmcgISf5TJa8J8JuA2vcYJeofQYCAovPgkofOihVyjgvn7rUK2qdOQiTk4Gdh3hxqUxhgmTPvg"/>
                    </div>
                    <!-- Main Details -->
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center gap-space-xs flex-wrap mb-1">
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container-high text-primary font-semibold">
                          <span class="material-symbols-outlined text-[14px]">stars</span> Công ty Hàng đầu
                        </span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">VNG Corporation</span>
                        <span class="text-outline-variant">•</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                          <span class="material-symbols-outlined text-[14px]">hotel_class</span> Kỳ lân Công nghệ
                        </span>
                      </div>
                      <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
                        <a class="focus:outline-none" href="#job-detail" data-open-job-details>Java Spring Boot Engineer (High Throughput Microservices)</a>
                      </h3>
                      <!-- Key Attributes Bar -->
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
                        <span class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-outline">history</span>
                          1 ngày trước
                        </span>
                      </div>
                      <!-- Tags & Tech Stack -->
                      <div class="flex flex-wrap items-center gap-1.5 mb-space-sm">
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Java</span>
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Spring Boot</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Microservices</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Redis</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Kafka</span>
                      </div>
                    </div>
                  </div>
                  <!-- Action Column -->
                  <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-space-sm shrink-0 pt-2 sm:pt-0">
                    <button class="save-job w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button" aria-pressed="false">
                      <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                    </button>
                    <button class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" type="button" data-apply-job>
                      Ứng tuyển ngay
                    </button>
                  </div>
                </div>
              </article>

              <!-- JOB 4: AI / Python Engineer - Viettel Solutions -->
              <article data-job-id="4" class="job-listing-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
                <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                  <div class="flex items-start gap-space-md w-full">
                    <!-- Company Logo -->
                    <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                      <img class="w-full h-full object-contain" alt="Viettel Solutions Logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCL_kq9vifi9kH7_YChGUIhJj_fG6XMRTZFGB5p1v-AzBr3EJ6CBFz98Zwbu7WXV2hjqr8reWbSzPEBNZ3b8C4aTiXO5c8MDqaIK3_4OI7SlLdYo-eTnma7h6TjUAv5DD80966U5XCghRaAQ9-VczRc1PRUzVpCG_fwJS-qT6zR_4aPU16rb-DoUGgXzBwS36b2tj2y6qKcdIigRkXFh5FexISsFPJprMgMf2bCRDbJYGPQ4jh-l36nRQ"/>
                    </div>
                    <!-- Main Details -->
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center gap-space-xs flex-wrap mb-1">
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-secondary-fixed text-primary font-semibold">
                          <span class="material-symbols-outlined text-[14px]">psychology</span> AI & Data Tech
                        </span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Viettel Solutions</span>
                        <span class="text-outline-variant">•</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                          <span class="material-symbols-outlined text-[14px]">security</span> Viễn thông & AI Lab
                        </span>
                      </div>
                      <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
                        <a class="focus:outline-none" href="#job-detail" data-open-job-details>AI / Python Engineer (LLM & Computer Vision Optimization)</a>
                      </h3>
                      <!-- Key Attributes Bar -->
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
                          <span class="material-symbols-outlined text-[16px] text-outline">schedule</span>
                          Toàn thời gian
                        </span>
                        <span class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-outline">history</span>
                          1 ngày trước
                        </span>
                      </div>
                      <!-- Tags & Tech Stack -->
                      <div class="flex flex-wrap items-center gap-1.5 mb-space-sm">
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Python</span>
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">PyTorch</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">LangChain</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">FastAPI</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Docker</span>
                      </div>
                    </div>
                  </div>
                  <!-- Action Column -->
                  <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-space-sm shrink-0 pt-2 sm:pt-0">
                    <button class="save-job w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button" aria-pressed="false">
                      <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                    </button>
                    <button class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" type="button" data-apply-job>
                      Ứng tuyển ngay
                    </button>
                  </div>
                </div>
              </article>

              <!-- JOB 5: Frontend Engineer - MoMo Fintech -->
              <article data-job-id="5" class="job-listing-card bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
                <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                  <div class="flex items-start gap-space-md w-full">
                    <!-- Company Logo -->
                    <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                      <img class="w-full h-full object-contain" alt="MoMo Fintech Logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDaEJNIyOTrtgnVsOYgpF4GvuGX5FFdulFCXbZK8Kh1j4CKBeVLF3R_xnTkqouIcdoKWQfavtEe-oa7qYqO4SDrhw0gaRPDFwvFK6sDAfPx7G59ttaSxDgmdl7mrCWkoDNMJE_ldaic1dH9ZQSmMusWvKgKzj1kOjupTd0Jx6T61wHAH3oAaC_eU8HpWz73gsUUMD11sLwMl-xLmk5F_hs15-U_tm1pt4E8HJBV3b8So_R899XIL4pu7A"/>
                    </div>
                    <!-- Main Details -->
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center gap-space-xs flex-wrap mb-1">
                        <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-secondary-fixed/70 text-primary font-semibold">
                          <span class="material-symbols-outlined text-[14px]">account_balance_wallet</span> Fintech Leader
                        </span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">MoMo Fintech</span>
                        <span class="text-outline-variant">•</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                          <span class="material-symbols-outlined text-[14px]">verified_user</span> Hơn 30 triệu người dùng
                        </span>
                      </div>
                      <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
                        <a class="focus:outline-none" href="#job-detail" data-open-job-details>Frontend Engineer (Vue.js / TypeScript & Micro-frontends)</a>
                      </h3>
                      <!-- Key Attributes Bar -->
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
                          <span class="material-symbols-outlined text-[16px] text-outline">laptop_mac</span>
                          Hybrid / Mac M3 cấp sẵn
                        </span>
                        <span class="flex items-center gap-1">
                          <span class="material-symbols-outlined text-[16px] text-outline">history</span>
                          3 ngày trước
                        </span>
                      </div>
                      <!-- Tags & Tech Stack -->
                      <div class="flex flex-wrap items-center gap-1.5 mb-space-sm">
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">Vue.js</span>
                        <span class="px-2 py-1 bg-surface-container-low text-primary font-label-sm text-label-sm rounded-md font-semibold">TypeScript</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">TailwindCSS</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Pinia</span>
                        <span class="px-2 py-1 bg-surface-container-low text-on-surface font-label-sm text-label-sm rounded-md">Vite</span>
                      </div>
                    </div>
                  </div>
                  <!-- Action Column -->
                  <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto gap-space-sm shrink-0 pt-2 sm:pt-0">
                    <button class="save-job w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button" aria-pressed="false">
                      <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                    </button>
                    <button class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" type="button" data-apply-job>
                      Ứng tuyển ngay
                    </button>
                  </div>
                </div>
              </article>

              <?php endif; ?>
              <!-- Pagination Module -->
              <div class="mt-2 flex flex-col gap-3 rounded-xl bg-surface-container-lowest p-space-md shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-on-surface-variant">
                  <?php if ($jobs->total()): ?>
                    Hiển thị <?= number_format($jobs->firstItem()) ?>–<?= number_format($jobs->lastItem()) ?> trong <?= number_format($jobs->total()) ?> việc làm
                  <?php else: ?>
                    Chưa có việc làm phù hợp với tiêu chí tìm kiếm.
                  <?php endif; ?>
                </p>
                <div><?= $jobs->links() ?></div>
              </div>
              <?php if (false): ?>
              <nav aria-label="Job Results Pagination" class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col sm:flex-row items-center justify-between gap-space-md mt-space-lg">
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                  Hiển thị <span class="font-semibold text-on-surface">1 - 5</span> trên tổng số <span class="font-semibold text-on-surface">1,250</span> tin tuyển dụng
                </p>
                <div class="flex items-center gap-1">
                  <!-- Prev Page -->
                  <button aria-label="Trang trước" class="w-9 h-9 rounded-lg bg-surface-container-low text-outline flex items-center justify-center cursor-not-allowed opacity-50" disabled="">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                  </button>
                  <!-- Page 1 (Active) -->
                  <button class="w-9 h-9 rounded-lg bg-secondary text-on-secondary font-label-md text-label-md flex items-center justify-center shadow-sm">
                    1
                  </button>
                  <!-- Page 2 -->
                  <button class="w-9 h-9 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md flex items-center justify-center transition-colors">
                    2
                  </button>
                  <!-- Page 3 -->
                  <button class="w-9 h-9 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md flex items-center justify-center transition-colors">
                    3
                  </button>
                  <!-- Page 4 -->
                  <button class="w-9 h-9 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md flex items-center justify-center transition-colors hidden sm:flex">
                    4
                  </button>
                  <!-- Ellipsis -->
                  <span class="w-9 h-9 flex items-center justify-center text-on-surface-variant font-label-md text-label-md">...</span>
                  <!-- Page 25 -->
                  <button class="w-9 h-9 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md flex items-center justify-center transition-colors">
                    25
                  </button>
                  <!-- Next Page -->
                  <button aria-label="Trang tiếp theo" class="px-space-sm h-9 rounded-lg bg-surface-container text-primary hover:bg-surface-container-high flex items-center gap-1 font-label-sm text-label-sm transition-colors">
                    <span>Tiếp</span>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                  </button>
                </div>
              </nav>
              <?php endif; ?>

            </main>
          </div>
        </section>
      </div>
    </main>
  </div>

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
      let toastTimer;

      function notify(message) {
        if (!toast || !toastMessage) return;
        toastMessage.textContent = message;
        toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
      }

      document.querySelectorAll('.job-listing-card').forEach(card => {
        card.addEventListener('click', event => {
          if (event.target.closest('button, a')) return;
          window.location.href = `/views/candidate/job-detail.php?id=${encodeURIComponent(card.dataset.jobId)}`;
        });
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
          window.location.href = 'notifications.php';
        });
      }
    })();
  </script>
</body>
</html>