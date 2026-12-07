<?php
$companies = [
    [
        'name' => 'Nexus Innovations',
        'initials' => 'NI',
        'location' => 'Hà Nội',
        'category' => 'AI & Nền tảng số',
        'employees' => '300+ nhân sự',
        'jobs' => 8,
        'description' => 'Công ty công nghệ tập trung vào giải pháp AI Agent, kiến trúc Microservices Cloud và nền tảng FinTech cho doanh nghiệp.',
        'featured' => true,
        'verified' => true,
        'color' => 'blue',
        'jobUrl' => '../jobs/jobs-detail.php',
    ],
    [
        'name' => 'TechViet Solutions',
        'initials' => 'TV',
        'location' => 'Hà Nội',
        'category' => 'Phần mềm & SaaS',
        'employees' => '150 - 300 nhân sự',
        'jobs' => 24,
        'description' => 'Đội ngũ phát triển sản phẩm phần mềm, nền tảng số và giải pháp quản trị cho khách hàng trong nhiều lĩnh vực.',
        'featured' => true,
        'verified' => true,
        'color' => 'indigo',
    ],
    [
        'name' => 'FPT Software',
        'initials' => 'FPT',
        'location' => 'TP. Hồ Chí Minh',
        'category' => 'Dịch vụ công nghệ',
        'employees' => 'Tập đoàn đa quốc gia',
        'jobs' => 18,
        'description' => 'Môi trường công nghệ quy mô lớn với các dự án phần mềm, chuyển đổi số và cơ hội làm việc cùng khách hàng quốc tế.',
        'featured' => true,
        'verified' => true,
        'color' => 'orange',
    ],
    [
        'name' => 'VNG Corporation',
        'initials' => 'VNG',
        'location' => 'TP. Hồ Chí Minh',
        'category' => 'Internet & Công nghệ',
        'employees' => '1.000+ nhân sự',
        'jobs' => 12,
        'description' => 'Doanh nghiệp công nghệ phát triển sản phẩm Internet, nền tảng số, trò chơi và dịch vụ đám mây.',
        'featured' => false,
        'verified' => true,
        'color' => 'cyan',
    ],
    [
        'name' => 'Viettel Solutions',
        'initials' => 'VT',
        'location' => 'Hà Nội',
        'category' => 'AI & Dịch vụ công nghệ',
        'employees' => 'Tập đoàn công nghệ',
        'jobs' => 7,
        'description' => 'Phát triển giải pháp công nghệ, dữ liệu và trí tuệ nhân tạo phục vụ doanh nghiệp và cộng đồng.',
        'featured' => false,
        'verified' => true,
        'color' => 'emerald',
    ],
    [
        'name' => 'MoMo Fintech',
        'initials' => 'MM',
        'location' => 'TP. Hồ Chí Minh',
        'category' => 'FinTech & Sản phẩm số',
        'employees' => '1.000+ nhân sự',
        'jobs' => 9,
        'description' => 'Đội ngũ công nghệ xây dựng ví điện tử, nền tảng thanh toán và trải nghiệm tài chính số.',
        'featured' => false,
        'verified' => true,
        'color' => 'rose',
    ],
];

$keyword = trim((string) ($_GET['keyword'] ?? ''));
$totalJobs = array_sum(array_column($companies, 'jobs'));
?>
<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Công ty công nghệ hàng đầu - ArchHire IT</title>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] },
          colors: {
            primary: '#00236f',
            secondary: '#0051d5',
            background: '#f9f9ff',
            'surface-container': '#e7eeff',
            'surface-container-low': '#f0f3ff',
            'on-surface-variant': '#444651',
            outline: '#757682',
          }
        }
      }
    };
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
  </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased selection:bg-secondary selection:text-white">

  <!-- Header -->
  <header class="fixed inset-x-0 top-0 z-40 border-b border-slate-200/80 bg-white/90 shadow-sm backdrop-blur-md">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
      <a href="../../index.php" class="group flex shrink-0 items-center gap-2.5 transition" aria-label="ArchHire IT - Trang chủ">
        <span class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-white shadow-md ring-1 ring-slate-100 group-hover:scale-105 transition">
          <img src="/images/logo.ico" alt="ArchHire" class="h-full w-full object-contain p-1"/>
        </span>
        <span class="text-xl font-extrabold tracking-tight text-primary">ArchHire</span>
      </a>
      
      <nav class="hidden items-center gap-1.5 md:flex" aria-label="Điều hướng chính">
        <a href="../../index.php" class="rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100/80 hover:text-primary">Trang chủ</a>
        <a href="../jobs/jobs.php" class="rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100/80 hover:text-primary">Việc làm</a>
        <a href="companies.php" aria-current="page" class="rounded-xl bg-surface-container px-4 py-2.5 text-sm font-bold text-primary shadow-sm">Công ty</a>
        <a href="../jobs/creater-cv.php" class="rounded-xl px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100/80 hover:text-primary">Tạo CV</a>
      </nav>

      <div class="flex shrink-0 items-center gap-3">
        <a href="../auth/login.php" class="hidden rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:text-primary sm:inline-flex">Đăng nhập</a>
        <a href="../auth/register.php" class="inline-flex items-center rounded-xl bg-secondary px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:bg-primary active:scale-95">Đăng ký</a>
      </div>
    </div>
  </header>

  <main class="min-h-screen pt-20">
    <!-- Hero Section (Đã trải full màn hình) -->
    <section class="relative overflow-hidden border-b border-blue-100 bg-gradient-to-br from-blue-100/80 via-indigo-50/60 to-white py-16 sm:py-20">
      <div class="pointer-events-none absolute -right-20 -top-32 h-[420px] w-[420px] rounded-full bg-blue-400/20 blur-[100px]"></div>
      <div class="pointer-events-none absolute -bottom-48 -left-20 h-[420px] w-[420px] rounded-full bg-indigo-400/20 blur-[100px]"></div>

      <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-xs font-medium text-slate-500">
          <a href="../../index.php" class="transition hover:text-secondary">Trang chủ</a>
          <span class="material-symbols-outlined text-[14px]">chevron_right</span>
          <span class="font-bold text-primary">Công ty công nghệ</span>
        </nav>

        <div class="max-w-3xl">
          <span class="inline-flex items-center gap-2 rounded-full border border-blue-200/80 bg-white/90 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-secondary shadow-sm backdrop-blur">
            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Đối tác tuyển dụng uy tín
          </span>
          <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-primary sm:text-5xl lg:text-6xl leading-[1.15]">
            Tìm hiểu công ty, <br class="hidden sm:block"/>chọn nơi bạn muốn phát triển
          </h1>
          <p class="mt-4 text-base leading-relaxed text-slate-600 sm:text-lg">
            Khám phá môi trường làm việc, văn hóa doanh nghiệp và cơ hội việc làm IT tốt nhất từ các tập đoàn công nghệ hàng đầu.
          </p>
        </div>

        <!-- Search Form (Trải full chiều rộng màn hình) -->
        <form id="company-search-form" class="mt-8 grid w-full grid-cols-1 gap-3 rounded-2xl border border-slate-200/80 bg-white p-3 shadow-xl shadow-blue-900/5 sm:grid-cols-12 sm:p-4 backdrop-blur">
          <label class="flex items-center gap-3 rounded-xl bg-slate-50/80 px-4 py-3 sm:col-span-7 border border-slate-200/60 focus-within:border-secondary focus-within:bg-white transition">
            <span class="material-symbols-outlined text-secondary">search</span>
            <input id="company-search" type="search" value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>" placeholder="Tên công ty, từ khóa, công nghệ..." class="h-7 w-full bg-transparent text-sm font-medium text-slate-800 outline-none placeholder:text-slate-400"/>
          </label>
          
          <label class="flex items-center gap-3 rounded-xl bg-slate-50/80 px-4 py-3 sm:col-span-3 border border-slate-200/60 focus-within:border-secondary focus-within:bg-white transition">
            <span class="material-symbols-outlined text-slate-400">location_on</span>
            <select id="location-filter" class="h-7 w-full bg-transparent text-sm font-medium text-slate-700 outline-none cursor-pointer">
              <option value="">Tất cả địa điểm</option>
              <option value="Hà Nội">Hà Nội</option>
              <option value="TP. Hồ Chí Minh">TP. Hồ Chí Minh</option>
              <option value="Đà Nẵng">Đà Nẵng</option>
            </select>
          </label>

          <button type="submit" class="inline-flex h-12 items-center justify-center gap-2 rounded-xl bg-secondary px-6 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:bg-primary active:scale-98 sm:col-span-2">
            <span class="material-symbols-outlined text-[20px]">manage_search</span>
            Tìm kiếm
          </button>
        </form>

        <!-- Stats Chips -->
        <div class="mt-6 flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-600">
          <span class="text-primary font-bold">Thống kê nổi bật:</span>
          <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/90 px-3.5 py-1.5 shadow-sm">
            <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span> <strong><?= count($companies) ?></strong> doanh nghiệp
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/90 px-3.5 py-1.5 shadow-sm">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> <strong><?= number_format($totalJobs) ?></strong> việc làm IT
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/90 px-3.5 py-1.5 shadow-sm">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> <strong><?= count(array_filter($companies, static fn($c) => $c['verified'])) ?></strong> hồ sơ xác minh
          </span>
        </div>
      </div>
    </section>

    <!-- Main Content Section -->
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
      <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-secondary">Cơ hội việc làm</span>
          <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-primary sm:text-3xl">Công ty công nghệ nổi bật</h2>
        </div>
        
        <div class="flex items-center gap-2.5">
          <label for="category-filter" class="text-xs font-bold text-slate-500 whitespace-nowrap">Lĩnh vực:</label>
          <select id="category-filter" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-700 shadow-sm outline-none focus:border-secondary cursor-pointer transition">
            <option value="">Tất cả lĩnh vực</option>
            <option value="AI">AI &amp; Nền tảng số</option>
            <option value="Phần mềm">Phần mềm &amp; SaaS</option>
            <option value="Dịch vụ">Dịch vụ công nghệ</option>
            <option value="Internet">Internet &amp; Công nghệ</option>
            <option value="FinTech">FinTech &amp; Sản phẩm số</option>
          </select>
        </div>
      </div>

      <!-- Action Status Bar -->
      <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p id="results-count" class="text-xs font-semibold text-slate-500" aria-live="polite"></p>
        <button id="show-followed" type="button" aria-pressed="false" class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 shadow-sm transition hover:border-rose-200 hover:bg-rose-50/50 hover:text-rose-600">
          <span class="material-symbols-outlined text-[18px]">favorite</span>
          Công ty đã theo dõi
        </button>
      </div>

      <!-- Companies Grid -->
      <div id="company-grid" class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($companies as $index => $company): ?>
          <?php
            $colorClasses = [
                'blue' => 'bg-blue-50 text-blue-700 ring-blue-100',
                'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-100',
                'orange' => 'bg-orange-50 text-orange-700 ring-orange-100',
                'cyan' => 'bg-cyan-50 text-cyan-700 ring-cyan-100',
                'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                'rose' => 'bg-rose-50 text-rose-700 ring-rose-100',
            ];
            $colorClass = $colorClasses[$company['color']] ?? 'bg-slate-50 text-slate-700 ring-slate-100';
          ?>
          <article
            class="company-card group flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-blue-300 hover:shadow-xl"
            data-company="<?= htmlspecialchars($company['name'], ENT_QUOTES, 'UTF-8') ?>"
            data-location="<?= htmlspecialchars($company['location'], ENT_QUOTES, 'UTF-8') ?>"
            data-category="<?= htmlspecialchars($company['category'], ENT_QUOTES, 'UTF-8') ?>"
            data-search="<?= htmlspecialchars($company['name'] . ' ' . $company['location'] . ' ' . $company['category'] . ' ' . $company['description'], ENT_QUOTES, 'UTF-8') ?>"
            data-jobs="<?= (int) $company['jobs'] ?>"
            data-employees="<?= htmlspecialchars($company['employees'], ENT_QUOTES, 'UTF-8') ?>"
            data-description="<?= htmlspecialchars($company['description'], ENT_QUOTES, 'UTF-8') ?>"
            data-job-url="<?= htmlspecialchars($company['jobUrl'] ?? '../jobs/jobs.php?keyword=' . rawurlencode($company['name']), ENT_QUOTES, 'UTF-8') ?>"
          >
            <div>
              <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3.5">
                  <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl text-sm font-extrabold ring-1 shadow-sm <?= $colorClass ?>"><?= htmlspecialchars($company['initials'], ENT_QUOTES, 'UTF-8') ?></div>
                  <div>
                    <div class="mb-1.5 flex flex-wrap items-center gap-1.5">
                      <?php if ($company['featured']): ?>
                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-amber-700 ring-1 ring-amber-200/60">Nổi bật</span>
                      <?php endif; ?>
                      <?php if ($company['verified']): ?>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-emerald-200/60">
                          <span class="material-symbols-outlined text-[13px]">verified</span>Xác minh
                        </span>
                      <?php endif; ?>
                    </div>
                    <p class="text-xs font-medium text-slate-500"><?= htmlspecialchars($company['category'], ENT_QUOTES, 'UTF-8') ?></p>
                  </div>
                </div>

                <button type="button" data-follow="<?= $index ?>" aria-label="Theo dõi <?= htmlspecialchars($company['name'], ENT_QUOTES, 'UTF-8') ?>" aria-pressed="false" class="follow-button flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-slate-200/80 bg-slate-50 text-slate-400 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600 shadow-sm">
                  <span class="material-symbols-outlined text-[20px]">favorite</span>
                </button>
              </div>

              <h3 class="mt-5 text-lg font-bold tracking-tight text-slate-900 group-hover:text-secondary transition"><?= htmlspecialchars($company['name'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="mt-2.5 min-h-[66px] text-xs leading-relaxed text-slate-600 line-clamp-3"><?= htmlspecialchars($company['description'], ENT_QUOTES, 'UTF-8') ?></p>

              <div class="mt-5 flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200/60">
                  <span class="material-symbols-outlined text-[15px] text-slate-400">location_on</span><?= htmlspecialchars($company['location'], ENT_QUOTES, 'UTF-8') ?>
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-200/60">
                  <span class="material-symbols-outlined text-[15px] text-slate-400">group</span><?= htmlspecialchars($company['employees'], ENT_QUOTES, 'UTF-8') ?>
                </span>
              </div>
            </div>

            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
              <a href="../jobs/jobs.php?keyword=<?= rawurlencode($company['name']) ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-secondary hover:text-primary transition">
                <span class="material-symbols-outlined text-[18px]">work</span>
                <?= (int) $company['jobs'] ?> việc làm đang mở
              </a>
              <button type="button" data-company-details class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100/80 px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-surface-container hover:text-primary">
                Xem thông tin
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- No Results State -->
      <div id="no-companies" class="hidden rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center shadow-sm">
        <span class="material-symbols-outlined text-5xl text-slate-300">domain_disabled</span>
        <h3 class="mt-4 text-lg font-bold text-slate-800">Không tìm thấy công ty phù hợp</h3>
        <p class="mt-1 text-xs text-slate-500">Thử thay đổi từ khóa tìm kiếm hoặc làm mới bộ lọc của bạn.</p>
        <button id="reset-filters" type="button" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-secondary px-5 py-2.5 text-xs font-bold text-white shadow-md hover:bg-primary transition">Xóa bộ lọc tìm kiếm</button>
      </div>
    </section>

    <!-- Employer Banner -->
    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
      <div class="relative overflow-hidden flex flex-col items-start justify-between gap-6 rounded-3xl bg-gradient-to-r from-slate-900 via-primary to-blue-900 p-8 text-white shadow-xl sm:flex-row sm:items-center sm:p-10">
        <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-blue-500/20 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 max-w-xl">
          <span class="inline-block rounded-full bg-blue-400/20 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-blue-200 border border-blue-400/30 mb-2">Nhà tuyển dụng</span>
          <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Kết nối với cộng đồng nhân lực công nghệ</h2>
          <p class="mt-2 text-xs text-slate-300 leading-relaxed sm:text-sm">Đăng ký tài khoản Nhà tuyển dụng ngay hôm nay để quản lý công ty và tiếp cận hàng ngàn lập trình viên tài năng.</p>
        </div>
        <a href="../auth/login.php" class="relative z-10 inline-flex shrink-0 items-center gap-2.5 rounded-2xl bg-white px-6 py-3.5 text-xs font-extrabold text-primary shadow-lg transition hover:bg-blue-50 active:scale-95">
          <span class="material-symbols-outlined text-[20px] text-secondary">business_center</span>
          Dành cho nhà tuyển dụng
        </a>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="w-full bg-slate-900 text-slate-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        
        <div class="flex flex-col gap-4">
          <div class="flex items-center gap-2.5">
            <img alt="ArchHire IT Logo" class="h-8 w-auto object-contain bg-white rounded-lg p-1" src="/images/logo.ico"/>
            <span class="text-lg font-bold text-white tracking-tight">ArchHire IT</span>
          </div>
          <p class="text-sm text-slate-400">Nền tảng kết nối nhân sự và việc làm ngành Công nghệ thông tin hàng đầu Việt Nam.</p>
        </div>

        <div class="flex flex-col gap-4">
          <h4 class="text-sm font-bold text-white uppercase tracking-wider">Dành cho Ứng viên</h4>
          <ul class="flex flex-col gap-2.5">
            <li><a class="text-sm text-slate-400 hover:text-white transition-colors" href="#">Tìm việc IT chất lượng</a></li>
            <li><a class="text-sm text-slate-400 hover:text-white transition-colors" href="#">Tạo CV chuyên nghiệp</a></li>
            <li><a class="text-sm text-slate-400 hover:text-white transition-colors" href="#">Tính lương Gross / Net</a></li>
            <li><a class="text-sm text-slate-400 hover:text-white transition-colors" href="#">Cẩm nang nghề nghiệp</a></li>
          </ul>
        </div>

        <div class="flex flex-col gap-4">
          <h4 class="text-sm font-bold text-white uppercase tracking-wider">Dành cho Nhà tuyển dụng</h4>
          <ul class="flex flex-col gap-2.5">
            <li><a class="text-sm text-slate-400 hover:text-white transition-colors" href="#">Đăng tin tuyển dụng nhanh</a></li>
            <li><a class="text-sm text-slate-400 hover:text-white transition-colors" href="#">Tìm kiếm hồ sơ lập trình</a></li>
            <li><a class="text-sm text-slate-400 hover:text-white transition-colors" href="#">Bảng giá dịch vụ tuyển dụng</a></li>
            <li><a class="text-sm text-slate-400 hover:text-white transition-colors" href="#">Quản lý ứng viên (ATS)</a></li>
          </ul>
        </div>

        <div class="flex flex-col gap-4">
          <h4 class="text-sm font-bold text-white uppercase tracking-wider">Liên hệ & Hỗ trợ</h4>
          <ul class="flex flex-col gap-2.5 text-sm text-slate-400">
            <li class="flex items-start gap-2">
              <span class="material-symbols-outlined text-base text-secondary flex-shrink-0">call</span>
              <span>Hotline: 1900 6868 (8:00 - 18:00)</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="material-symbols-outlined text-base text-secondary flex-shrink-0">mail</span>
              <span>Email: support@ArchHire.it</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="material-symbols-outlined text-base text-secondary flex-shrink-0">location_on</span>
              <span>Hà Nội, Việt Nam</span>
            </li>
          </ul>
          <div class="flex items-center gap-3 mt-2">
            <a class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:bg-secondary hover:text-white transition-colors" href="#"><span class="material-symbols-outlined text-sm">share</span></a>
            <a class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:bg-secondary hover:text-white transition-colors" href="#"><span class="material-symbols-outlined text-sm">code</span></a>
            <a class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 hover:bg-secondary hover:text-white transition-colors" href="#"><span class="material-symbols-outlined text-sm">hub</span></a>
          </div>
        </div>

      </div>

      <div class="mt-12 pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left text-sm text-slate-500">
        <p>2026 © ArchHire. Bản quyền thuộc về ArchHire Vietnam. Thiết kế và phát triển bởi đội ngũ ArchHire.</p>
        <div class="flex items-center gap-6">
          <a class="hover:text-white transition-colors" href="#">Điều khoản sử dụng</a>
          <a class="hover:text-white transition-colors" href="#">Chính sách bảo mật</a>
        </div>
      </div>
    </div>
  </footer>
  <!-- Company Modal -->
  <div id="company-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm transition-all" role="dialog" aria-modal="true" aria-labelledby="modal-company-name">
    <section class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl sm:p-8 transform transition-all">
      <div class="flex items-start justify-between gap-4">
        <div>
          <span class="inline-block rounded-full bg-blue-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-secondary border border-blue-100 mb-1.5">Hồ sơ doanh nghiệp</span>
          <h2 id="modal-company-name" class="text-xl font-extrabold text-primary sm:text-2xl"></h2>
        </div>
        <button id="close-company-modal" type="button" class="rounded-full bg-slate-100 p-2 text-slate-400 hover:bg-slate-200 hover:text-slate-700 transition" aria-label="Đóng">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <div class="mt-4 flex flex-wrap gap-2 text-xs font-semibold">
        <span id="modal-company-location" class="inline-flex items-center gap-1 rounded-xl bg-slate-100 px-3 py-1.5 text-slate-600"></span>
        <span id="modal-company-category" class="inline-flex items-center gap-1 rounded-xl bg-blue-50 px-3 py-1.5 text-blue-700 border border-blue-100"></span>
        <span id="modal-company-employees" class="inline-flex items-center gap-1 rounded-xl bg-slate-100 px-3 py-1.5 text-slate-600"></span>
      </div>

      <p id="modal-company-description" class="mt-4 text-sm leading-relaxed text-slate-600"></p>

      <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5">
        <span id="modal-company-jobs" class="text-xs font-bold text-primary"></span>
        <a id="modal-jobs-link" href="../jobs/jobs.php" class="inline-flex items-center gap-2 rounded-xl bg-secondary px-5 py-3 text-xs font-bold text-white shadow-md hover:bg-primary transition">
          Khám phá việc làm
          <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
        </a>
      </div>
    </section>
  </div>

  <!-- Toast Feedback -->
  <div id="company-feedback" class="fixed bottom-5 right-5 z-[60] hidden rounded-2xl bg-slate-900 px-5 py-3 text-xs font-bold text-white shadow-2xl transition-all" role="status" aria-live="polite"></div>

  <!-- JavaScript -->
  <script>
    const companyCards = [...document.querySelectorAll(".company-card")];
    const searchInput = document.getElementById("company-search");
    const locationFilter = document.getElementById("location-filter");
    const categoryFilter = document.getElementById("category-filter");
    const followedButton = document.getElementById("show-followed");
    const resultsCount = document.getElementById("results-count");
    const noCompanies = document.getElementById("no-companies");
    const modal = document.getElementById("company-modal");
    const feedback = document.getElementById("company-feedback");
    const followedStorageKey = "archhire-followed-companies";
    let followedCompanies = [];
    let showFollowedOnly = false;
    let feedbackTimeout;

    function normalize(value) {
      return value.toLocaleLowerCase("vi").normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/đ/g, "d");
    }

    function showFeedback(message) {
      feedback.textContent = message;
      feedback.classList.remove("hidden");
      window.clearTimeout(feedbackTimeout);
      feedbackTimeout = window.setTimeout(() => feedback.classList.add("hidden"), 2600);
    }

    function renderCompanies() {
      const query = normalize(searchInput.value.trim());
      const location = locationFilter.value;
      const category = categoryFilter.value;
      let visible = 0;

      companyCards.forEach(card => {
        const matchesQuery = normalize(card.dataset.search).includes(query);
        const matchesLocation = !location || card.dataset.location === location;
        const matchesCategory = !category || normalize(card.dataset.category).includes(normalize(category));
        const matchesFollowed = !showFollowedOnly || followedCompanies.includes(card.dataset.company);
        const isVisible = matchesQuery && matchesLocation && matchesCategory && matchesFollowed;
        card.classList.toggle("hidden", !isVisible);
        if (isVisible) visible += 1;
      });

      resultsCount.textContent = `Hiển thị ${visible} / ${companyCards.length} công ty`;
      noCompanies.classList.toggle("hidden", visible !== 0);
    }

    function updateFollowButtons() {
      document.querySelectorAll(".follow-button").forEach(button => {
        const card = button.closest(".company-card");
        const isFollowed = followedCompanies.includes(card.dataset.company);
        button.setAttribute("aria-pressed", String(isFollowed));
        button.classList.toggle("border-rose-200", isFollowed);
        button.classList.toggle("bg-rose-50", isFollowed);
        button.classList.toggle("text-rose-600", isFollowed);
        button.classList.toggle("text-slate-400", !isFollowed);
        button.querySelector("span").textContent = isFollowed ? "favorite" : "favorite_border";
      });
    }

    function saveFollowedCompanies() {
      try {
        localStorage.setItem(followedStorageKey, JSON.stringify(followedCompanies));
        updateFollowButtons();
        renderCompanies();
        showFeedback("Đã cập nhật danh sách công ty theo dõi.");
      } catch (error) {
        showFeedback(`Không thể lưu công ty theo dõi: ${error.message}`);
      }
    }

    try {
      const saved = JSON.parse(localStorage.getItem(followedStorageKey) || "[]");
      if (!Array.isArray(saved) || saved.some(name => typeof name !== "string")) {
        throw new Error("Dữ liệu công ty theo dõi không đúng định dạng.");
      }
      followedCompanies = saved;
    } catch (error) {
      showFeedback(`Không thể tải công ty đã theo dõi: ${error.message}`);
    }

    document.getElementById("company-search-form").addEventListener("submit", event => {
      event.preventDefault();
      renderCompanies();
      document.getElementById("company-grid").scrollIntoView({ behavior: "smooth", block: "start" });
    });
    searchInput.addEventListener("input", renderCompanies);
    locationFilter.addEventListener("change", renderCompanies);
    categoryFilter.addEventListener("change", renderCompanies);

    followedButton.addEventListener("click", () => {
      showFollowedOnly = !showFollowedOnly;
      followedButton.setAttribute("aria-pressed", String(showFollowedOnly));
      followedButton.classList.toggle("border-blue-200", showFollowedOnly);
      followedButton.classList.toggle("bg-blue-50", showFollowedOnly);
      followedButton.classList.toggle("text-secondary", showFollowedOnly);
      renderCompanies();
    });

    document.getElementById("company-grid").addEventListener("click", event => {
      const followButton = event.target.closest(".follow-button");
      if (followButton) {
        const company = followButton.closest(".company-card").dataset.company;
        followedCompanies = followedCompanies.includes(company)
          ? followedCompanies.filter(name => name !== company)
          : [...followedCompanies, company];
        saveFollowedCompanies();
        return;
      }

      const detailsButton = event.target.closest("[data-company-details]");
      if (!detailsButton) return;
      const card = detailsButton.closest(".company-card");
      document.getElementById("modal-company-name").textContent = card.dataset.company;
      document.getElementById("modal-company-location").textContent = card.dataset.location;
      document.getElementById("modal-company-category").textContent = card.dataset.category;
      document.getElementById("modal-company-employees").textContent = card.dataset.employees;
      document.getElementById("modal-company-description").textContent = card.dataset.description;
      document.getElementById("modal-company-jobs").textContent = `${card.dataset.jobs} việc làm đang tuyển`;
      document.getElementById("modal-jobs-link").href = card.dataset.jobUrl;
      modal.classList.remove("hidden");
      modal.classList.add("flex");
      document.getElementById("close-company-modal").focus();
    });

    function closeModal() {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
    }

    document.getElementById("close-company-modal").addEventListener("click", closeModal);
    modal.addEventListener("click", event => {
      if (event.target === modal) closeModal();
    });
    document.addEventListener("keydown", event => {
      if (event.key === "Escape" && !modal.classList.contains("hidden")) closeModal();
    });
    document.getElementById("reset-filters").addEventListener("click", () => {
      searchInput.value = "";
      locationFilter.value = "";
      categoryFilter.value = "";
      showFollowedOnly = false;
      followedButton.setAttribute("aria-pressed", "false");
      followedButton.classList.remove("border-blue-200", "bg-blue-50", "text-secondary");
      renderCompanies();
    });

    updateFollowButtons();
    renderCompanies();
  </script>
</body>
</html>