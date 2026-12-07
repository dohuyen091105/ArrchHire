<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta content="web_standard" name="shell-type" />
  <title>ArchHire - Cổng Tuyển Dụng &amp; Hỗ trợ và tìm kiếm việc làm</title>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico">

  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&amp;display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/css/jobs.css">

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
            "surface-container-highest": "#d6e3fe",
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
            "surface-bright": "#f9f9ff",
            "surface-variant": "#d6e3fe",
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
            "margin": "2rem",
            "space-xs": "0.25rem",
            "gutter": "1.5rem",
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
</head>

<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
  <!-- Header Navigation -->
  <header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-16 max-w-[1280px] mx-auto px-margin flex items-center justify-between">
      <div class="flex items-center gap-space-lg">
        <a class="flex items-center gap-2" data-path="trang-chu" href="../../index.php" aria-label="ArchHire- Trang chủ">
          <span class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-lg bg-white"><img src="/images/logo.ico" alt="ArchHire" class="h-full w-full object-contain"/></span>
          <span class="text-lg font-bold tracking-tight text-primary">ArchHire</span>
        </a>
        <nav class="hidden md:flex items-center gap-space-xs p-space-xs" data-active-classes="bg-surface-container text-primary font-label-lg text-label-lg rounded-lg">
          <a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface transition-colors font-label-lg text-label-lg" data-path="trang-chu" href="../../index.php">Trang chủ</a>
          <a aria-current="page" class="px-space-md py-space-sm transition-colors bg-surface-container text-primary font-label-lg text-label-lg rounded-lg" data-path="viec-lam-it" href="jobs.php">Việc làm</a>
          <a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface transition-colors font-label-lg text-label-lg" data-path="danh-sach-cong-ty" href="../companies/companies.php">Công ty</a>
          <a class="px-space-md py-space-sm rounded-lg text-on-surface-variant hover:text-on-surface transition-colors font-label-lg text-label-lg" data-path="cam-nang-nghe-nghiep" href="creater-cv.php">Tạo CV</a>
        </nav>
      </div>
      <div class="flex items-center gap-space-md">
        <a class="hidden sm:inline-flex items-center justify-center px-space-md py-space-sm font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface transition-colors" data-path="dang-nhap" href="../auth/login.php">Đăng nhập</a>
        <a class="inline-flex items-center justify-center h-10 px-space-lg rounded-lg bg-secondary text-on-secondary font-label-lg text-label-lg shadow-sm hover:bg-primary transition-all" data-path="dang-ky-tai-khoan" href="../auth/register.php">Đăng ký</a>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="w-full pt-16 bg-background min-h-screen">
    <div class="flex flex-col w-full">
      <!-- Top Ambient Banner & Search Module -->
      <section class="w-full bg-gradient-to-b from-surface-container-high/60 via-surface-container-low to-background pb-space-xl">
        <div class="max-w-[1280px] mx-auto px-margin-mobile md:px-margin pt-space-lg">
          <!-- Breadcrumb -->
          <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm mb-space-md">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
              <span class="material-symbols-outlined text-[16px]">home</span>
              Trang chủ
            </a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="#">Việc làm</a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
            <span class="text-primary font-label-md text-label-md">Tìm kiếm việc làm</span>
          </nav>

          <!-- Headline Block -->
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
            <div class="max-w-2xl">
              <div class="inline-flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-secondary-fixed/50 text-primary font-label-sm text-label-sm mb-space-sm">
                <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                Tuyển dụng Công nghệ 2026
              </div>
              <h1 class="font-headline-xl text-headline-xl text-primary tracking-tight mb-space-xs">
                Tìm công việc IT phù hợp với bạn
              </h1>
              <p class="font-body-lg text-body-lg text-on-surface-variant">
                Khám phá hơn 1,250+ cơ hội việc làm được xác thực từ các công ty công nghệ hàng đầu
              </p>
            </div>

            <!-- Quick Trending Tech Badges -->
            <div class="hidden lg:flex items-center gap-space-xs flex-wrap justify-end">
              <span class="font-label-sm text-label-sm text-on-surface-variant">Từ khóa hot:</span>
              <a class="px-space-sm py-1 bg-surface-container-lowest shadow-sm rounded-full font-label-sm text-label-sm text-on-surface hover:text-secondary transition-colors" href="#">Spring Boot</a>
              <a class="px-space-sm py-1 bg-surface-container-lowest shadow-sm rounded-full font-label-sm text-label-sm text-on-surface hover:text-secondary transition-colors" href="#">Golang</a>
              <a class="px-space-sm py-1 bg-surface-container-lowest shadow-sm rounded-full font-label-sm text-label-sm text-on-surface hover:text-secondary transition-colors" href="#">Next.js</a>
              <a class="px-space-sm py-1 bg-surface-container-lowest shadow-sm rounded-full font-label-sm text-label-sm text-on-surface hover:text-secondary transition-colors" href="#">Generative AI</a>
            </div>
          </div>

          <!-- Master Search Hub -->
          <div class="bg-surface-container-lowest rounded-xl p-space-sm md:p-space-md shadow-xl relative z-20">
            <form class="grid grid-cols-1 md:grid-cols-12 gap-space-sm items-center" onsubmit="event.preventDefault();">
              <!-- Keyword input -->
              <div class="md:col-span-6 flex items-center gap-space-sm px-space-md py-space-sm bg-surface-container-low rounded-lg focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all">
                <span class="material-symbols-outlined text-secondary text-[22px]">search</span>
                <div class="flex flex-col w-full min-w-0">
                  <label class="font-label-sm text-label-sm text-on-surface-variant leading-none mb-1" for="search-keyword">Chức danh, kỹ năng hoặc công ty</label>
                  <input class="bg-transparent border-none outline-none font-body-md text-body-md text-on-surface placeholder:text-outline w-full p-0" id="search-keyword" placeholder="Ví dụ: Backend, ReactJS, Solution Architect..." type="text" value="Backend Developer" />
                </div>
                <button class="text-outline hover:text-on-surface p-1" title="Xóa từ khóa" type="button">
                  <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
              </div>

              <!-- Location selection -->
              <div class="md:col-span-4 flex items-center gap-space-sm px-space-md py-space-sm bg-surface-container-low rounded-lg focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all">
                <span class="material-symbols-outlined text-primary text-[22px]">location_on</span>
                <div class="flex flex-col w-full min-w-0">
                  <label class="font-label-sm text-label-sm text-on-surface-variant leading-none mb-1" for="search-location">Địa điểm làm việc</label>
                  <select class="bg-transparent border-none outline-none font-body-md text-body-md text-on-surface font-semibold w-full p-0 cursor-pointer" id="search-location">
                    <option value="all">Tất cả địa điểm</option>
                    <option selected="" value="hn">Hà Nội (480 việc làm)</option>
                    <option value="hcm">TP. Hồ Chí Minh (620 việc làm)</option>
                    <option value="dn">Đà Nẵng (120 việc làm)</option>
                    <option value="remote">Toàn quốc / Remote (135 việc làm)</option>
                  </select>
                </div>
              </div>

              <!-- Action Button -->
              <div class="md:col-span-2">
                <button class="w-full h-[52px] bg-secondary hover:bg-primary text-on-secondary rounded-lg font-label-lg text-label-lg shadow-md hover:shadow-lg flex items-center justify-center gap-space-xs transition-all active:scale-[0.98]" type="submit">
                  <span class="material-symbols-outlined text-[20px]">manage_search</span>
                  <span>Tìm việc ngay</span>
                </button>
              </div>
            </form>

            <!-- Active quick filters chips -->
            <div class="flex items-center gap-space-xs flex-wrap mt-space-sm pt-space-xs px-1">
              <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">filter_alt</span> Đang lọc:
              </span>
              <span class="inline-flex items-center gap-1 bg-surface-container text-primary px-space-sm py-0.5 rounded-full font-label-sm text-label-sm">
                Hà Nội
                <button class="hover:text-error flex items-center"><span class="material-symbols-outlined text-[14px]">cancel</span></button>
              </span>
              <span class="inline-flex items-center gap-1 bg-surface-container text-primary px-space-sm py-0.5 rounded-full font-label-sm text-label-sm">
                PHP / Laravel
                <button class="hover:text-error flex items-center"><span class="material-symbols-outlined text-[14px]">cancel</span></button>
              </span>
              <button class="font-label-sm text-label-sm text-secondary hover:underline ml-2">Xóa tất cả lọc</button>
            </div>
          </div>
        </div>
      </section>

      <!-- Main Portal Layout: Sidebar + Listings -->
      <section class="max-w-[1280px] w-full mx-auto px-margin-mobile md:px-margin py-space-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
          
          <!-- LEFT COLUMN: ADVANCED FILTER SIDEBAR -->
          <aside class="lg:col-span-4 xl:col-span-3 space-y-space-md">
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
                    <input checked="" class="w-4 h-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary" type="checkbox" />
                    Hà Nội
                  </span>
                  <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant group-hover:bg-surface-container-lowest">482</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary" type="checkbox" />
                    TP. Hồ Chí Minh
                  </span>
                  <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant group-hover:bg-surface-container-lowest">618</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary" type="checkbox" />
                    Đà Nẵng
                  </span>
                  <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant group-hover:bg-surface-container-lowest">124</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 rounded text-secondary focus:ring-0 cursor-pointer accent-secondary" type="checkbox" />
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
                    <input checked="" class="w-4 h-4 rounded text-secondary cursor-pointer accent-secondary" type="checkbox" />
                    Toàn thời gian (Full-time)
                  </span>
                  <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">940</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 rounded text-secondary cursor-pointer accent-secondary" type="checkbox" />
                    Linh hoạt / Hybrid
                  </span>
                  <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">210</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 rounded text-secondary cursor-pointer accent-secondary" type="checkbox" />
                    Làm việc từ xa (Remote)
                  </span>
                  <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant">86</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors group">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 rounded text-secondary cursor-pointer accent-secondary" type="checkbox" />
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
                    <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio" />
                    Tất cả mức lương
                  </span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio" />
                    Dưới 15 triệu VND
                  </span>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">110</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg bg-surface-container/60 cursor-pointer transition-colors">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-primary font-semibold">
                    <input checked="" class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio" />
                    15 - 25 triệu VND
                  </span>
                  <span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container-lowest text-primary">435</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio" />
                    25 - 40 triệu VND
                  </span>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">360</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio" />
                    Trên 40 triệu VND ($1,800+)
                  </span>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">185</span>
                </label>
                <label class="flex items-center justify-between p-2 rounded-lg hover:bg-surface-container cursor-pointer transition-colors">
                  <span class="flex items-center gap-space-sm font-body-sm text-body-sm text-on-surface">
                    <input class="w-4 h-4 text-secondary accent-secondary cursor-pointer" name="salary" type="radio" />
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
                  <input class="sr-only" type="checkbox" />
                  <span>Fresher / Intern</span>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">88 việc</span>
                </label>
                <label class="p-2 rounded-lg bg-surface-container text-primary font-semibold cursor-pointer text-center font-body-sm text-body-sm flex flex-col items-center shadow-sm">
                  <input checked="" class="sr-only" type="checkbox" />
                  <span>Junior</span>
                  <span class="font-label-sm text-label-sm text-primary">312 việc</span>
                </label>
                <label class="p-2 rounded-lg bg-surface-container text-primary font-semibold cursor-pointer text-center font-body-sm text-body-sm flex flex-col items-center shadow-sm">
                  <input checked="" class="sr-only" type="checkbox" />
                  <span>Middle</span>
                  <span class="font-label-sm text-label-sm text-primary">450 việc</span>
                </label>
                <label class="p-2 rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer text-center text-on-surface font-body-sm text-body-sm flex flex-col items-center">
                  <input class="sr-only" type="checkbox" />
                  <span>Senior</span>
                  <span class="font-label-sm text-label-sm text-on-surface-variant">280 việc</span>
                </label>
                <label class="col-span-2 p-2 rounded-lg bg-surface-container-low hover:bg-surface-container cursor-pointer text-center text-on-surface font-body-sm text-body-sm flex items-center justify-between px-3">
                  <input class="sr-only" type="checkbox" />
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
                  Công nghệ &amp; Framework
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

            <!-- Candidate Helper Mini-Widget -->
            <div class="rounded-xl p-space-md bg-gradient-to-br from-primary-container to-primary text-on-primary shadow-md relative overflow-hidden">
              <div class="relative z-10">
                <span class="material-symbols-outlined text-secondary-fixed text-[32px] mb-1">auto_awesome</span>
                <h4 class="font-headline-sm text-headline-sm mb-1 text-on-primary">Chưa có CV chuẩn IT?</h4>
                <p class="font-body-sm text-body-sm text-surface-container-highest mb-space-md">Sử dụng hệ thống khởi tạo CV chuẩn công nghệ thông tin tự động tối ưu ATS.</p>
                <button class="w-full py-2 bg-secondary text-on-secondary rounded-lg font-label-sm text-label-sm hover:bg-secondary-container transition-colors shadow" type="button">
                  Tạo hồ sơ Tech ngay
                </button>
              </div>
              <div class="absolute -right-6 -bottom-6 w-32 h-32 rounded-full bg-secondary/20 blur-xl"></div>
            </div>
          </aside>

          <!-- RIGHT COLUMN: JOB LISTINGS & TOOLBAR -->
          <main class="lg:col-span-8 xl:col-span-9 flex flex-col space-y-space-md">
            <!-- Results Bar & Sorters -->
            <div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
              <div class="flex items-center gap-space-sm">
                <span class="w-3 h-3 rounded-full bg-secondary"></span>
                <div>
                  <p class="font-headline-sm text-headline-sm text-primary">
                    Tìm thấy <span class="text-secondary font-bold">1,250</span> việc làm phù hợp
                  </p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Cập nhật thời gian thực từ các đối tác công nghệ</p>
                </div>
              </div>
              
              <!-- Sort dropdown control -->
              <div class="flex items-center gap-space-sm">
                <label class="font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap" for="job-sort">Sắp xếp theo:</label>
                <div class="relative min-w-[170px]">
                  <select class="w-full bg-surface-container-low text-on-surface font-label-md text-label-md rounded-lg py-2 pl-3 pr-8 appearance-none outline-none focus:bg-surface-container cursor-pointer transition-colors" id="job-sort">
                    <option selected="" value="newest">Mới nhất hôm nay</option>
                    <option value="salary">Lương cao nhất</option>
                    <option value="deadline">Hạn nộp gần nhất</option>
                    <option value="relevance">Độ phù hợp cao nhất</option>
                  </select>
                  <span class="material-symbols-outlined text-[18px] text-on-surface-variant absolute right-2.5 top-2.5 pointer-events-none">expand_more</span>
                </div>
              </div>
            </div>

            <!-- JOB CARDS STREAM -->
            <!-- JOB 1: PHP Backend Developer - TechViet Solutions (Featured) -->
            <article class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
              <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                <div class="flex items-start gap-space-md w-full">
                  <!-- Company Logo -->
                  <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                    <img class="w-full h-full object-contain" data-alt="Modern tech company logo featuring a blue geometric abstract software bracket symbol with subtle gradient on clean white background, enterprise software brand style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB8OoVzhlBQ80Lvaj_D1XfCw0n3zQ87qtMaMwebXdTrf8mz4AnWYHM86sSq2FPufTGp4qaga8OobmWej0klXEcend4Q1kMFyR6Tcp08uKVwxMlu8IdpyXok0jLELUV_GT9B0I0V8Q5OgfGXJo7ItiuIPOjJJ9zlwHbY5w9BAEIvfxxAMu_6UwPcPgg8xUtGD3sA6GT9MYe2gys6MSn_rEaFSopE5shXcEl26qqiXtdDRwfxJrjveP6B-w" />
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
                      <a class="focus:outline-none" href="#">PHP Backend Developer (Laravel / Clean Architecture)</a>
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
                  <button class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button">
                    <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                  </button>
                  <a class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" href="#">
                    Ứng tuyển ngay
                  </a>
                </div>
              </div>
            </article>

            <!-- JOB 2: Senior Fullstack Developer - FPT Software -->
            <article class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
              <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                <div class="flex items-start gap-space-md w-full">
                  <!-- Company Logo -->
                  <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                    <img class="w-full h-full object-contain" data-alt="Modern enterprise technology corporation logo with geometric lettermark on crisp clean backdrop, corporate software services styling." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_-gF1NZBUD4GFQTpuqIq44KE4wznHj9j88VCZ4wCNWd_CLyKyCF43AP3oMAXHmv3fko4t7GIaQfZ0Jy_hLhPrCv0AcH2Owdw2b9yDwRsK1NTHEKiuqSwt7CbH-iCUbCMxJJQXxqGXCi76XviomIbP0lhS8Uka3K_yi1__wqmK3OaGvIG0WJp-1hgb7Xd3B2gipdar0WIGvmnI1XRHiAATCcjMMq14fF8g4dKcE-680vf06rL-oCvcgA" />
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
                      <a class="focus:outline-none" href="#">Senior Fullstack Developer (Node.js &amp; React / Cloud Native)</a>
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
                  <button class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button">
                    <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                  </button>
                  <a class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" href="#">
                    Ứng tuyển ngay
                  </a>
                </div>
              </div>
            </article>

            <!-- JOB 3: Java Spring Boot Engineer - VNG Corporation -->
            <article class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
              <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                <div class="flex items-start gap-space-md w-full">
                  <!-- Company Logo -->
                  <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                    <img class="w-full h-full object-contain" data-alt="Digital entertainment and fintech unicorn company emblem in flat modern gradient styling with tech blue and dynamic typography on light background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB0r4Zro9sGKDF_D-EZKtc55nwxE3WGGty0b4cePByRCi7UiA5yRtEGmx652j2CSDs-ZL2xrvJTg_aS6kkb01EISqjinBqodRC81Ajflaj4Sn5yoBRcagozq79BwinutNvx1eeCtjbIHuoclurYJs16G0j67He-ZltlZrmCT_54RpDThmcgISf5TJa8J8JuA2vcYJeofQYCAovPgkofOihVyjgvn7rUK2qdOQiTk4Gdh3hxqUxhgmTPvg" />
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
                      <a class="focus:outline-none" href="#">Java Spring Boot Engineer (High Throughput Microservices)</a>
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
                  <button class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button">
                    <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                  </button>
                  <a class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" href="#">
                    Ứng tuyển ngay
                  </a>
                </div>
              </div>
            </article>

            <!-- JOB 4: AI / Python Engineer - Viettel Solutions -->
            <article class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
              <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                <div class="flex items-start gap-space-md w-full">
                  <!-- Company Logo -->
                  <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                    <img class="w-full h-full object-contain" data-alt="Telecommunication tech enterprise brand insignia with sleek modern industrial curves, deep red and metallic blue hues on minimal white canvas." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCL_kq9vifi9kH7_YChGUIhJj_fG6XMRTZFGB5p1v-AzBr3EJ6CBFz98Zwbu7WXV2hjqr8reWbSzPEBNZ3b8C4aTiXO5c8MDqaIK3_4OI7SlLdYo-eTnma7h6TjUAv5DD80966U5XCghRaAQ9-VczRc1PRUzVpCG_fwJS-qT6zR_4aPU16rb-DoUGgXzBwS36b2tj2y6qKcdIigRkXFh5FexISsFPJprMgMf2bCRDbJYGPQ4jh-l36nRQ" />
                  </div>
                  <!-- Main Details -->
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-space-xs flex-wrap mb-1">
                      <span class="inline-flex items-center gap-1 font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-secondary-fixed text-primary font-semibold">
                        <span class="material-symbols-outlined text-[14px]">psychology</span> AI &amp; Data Tech
                      </span>
                      <span class="font-body-sm text-body-sm text-on-surface-variant">Viettel Solutions</span>
                      <span class="text-outline-variant">•</span>
                      <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">security</span> Viễn thông &amp; AI Lab
                      </span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-secondary transition-colors mb-2">
                      <a class="focus:outline-none" href="#">AI / Python Engineer (LLM &amp; Computer Vision Optimization)</a>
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
                  <button class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button">
                    <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                  </button>
                  <a class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" href="#">
                    Ứng tuyển ngay
                  </a>
                </div>
              </div>
            </article>

            <!-- JOB 5: Frontend Engineer - MoMo Fintech -->
            <article class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-xl transition-all duration-300 relative group">
              <div class="flex flex-col sm:flex-row items-start justify-between gap-space-md">
                <div class="flex items-start gap-space-md w-full">
                  <!-- Company Logo -->
                  <div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-2 shrink-0 shadow-sm overflow-hidden">
                    <img class="w-full h-full object-contain" data-alt="Digital wallet fintech application icon, modern vibrant geometric emblem showcasing tech innovation and seamless payment aesthetic on clean backdrop." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDaEJNIyOTrtgnVsOYgpF4GvuGX5FFdulFCXbZK8Kh1j4CKBeVLF3R_xnTkqouIcdoKWQfavtEe-oa7qYqO4SDrhw0gaRPDFwvFK6sDAfPx7G59ttaSxDgmdl7mrCWkoDNMJE_ldaic1dH9ZQSmMusWvKgKzj1kOjupTd0Jx6T61wHAH3oAaC_eU8HpWz73gsUUMD11sLwMl-xLmk5F_hs15-U_tm1pt4E8HJBV3b8So_R899XIL4pu7A" />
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
                      <a class="focus:outline-none" href="#">Frontend Engineer (Vue.js / TypeScript &amp; Micro-frontends)</a>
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
                  <button class="w-10 h-10 rounded-lg bg-surface-container hover:bg-surface-container-highest text-primary flex items-center justify-center transition-colors" title="Lưu công việc" type="button">
                    <span class="material-symbols-outlined text-[20px]">bookmark_border</span>
                  </button>
                  <a class="px-space-md py-2.5 bg-secondary hover:bg-primary text-on-secondary font-label-md text-label-md rounded-lg shadow-sm hover:shadow transition-all text-center whitespace-nowrap" href="#">
                    Ứng tuyển ngay
                  </a>
                </div>
              </div>
            </article>

            <!-- Pagination Module -->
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

            <!-- Newsletter / Job Alert Box -->
            <div class="rounded-xl p-space-lg bg-surface-container-low shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-lg mt-space-md">
              <div class="flex items-center gap-space-md">
                <div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-primary shrink-0">
                  <span class="material-symbols-outlined text-[28px]">notifications_active</span>
                </div>
                <div>
                  <h4 class="font-headline-sm text-headline-sm text-primary mb-0.5">Nhận thông báo việc làm IT phù hợp</h4>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Không bỏ lỡ cơ hội việc làm tốt nhất mỗi tuần theo đúng kỹ năng của bạn.</p>
                </div>
              </div>
              <div class="flex w-full md:w-auto items-center gap-space-xs">
                <input class="px-space-md py-2.5 rounded-lg bg-surface-container-lowest text-on-surface font-body-sm text-body-sm outline-none w-full md:w-64 focus:shadow-md" placeholder="Nhập email của bạn..." type="email" />
                <button class="px-space-md py-2.5 bg-primary hover:bg-secondary text-on-primary rounded-lg font-label-md text-label-md shrink-0 transition-colors shadow" type="button">
                  Đăng ký
                </button>
              </div>
            </div>
          </main>

        </div>
      </section>
    </div>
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
  <script>
    (() => {
      const searchInput = document.getElementById("search-keyword");
      const searchForm = searchInput?.closest("form");
      const jobCards = [...document.querySelectorAll("main article")];
      if (!searchInput || jobCards.length === 0) return;

      const emptyState = document.createElement("div");
      emptyState.className = "hidden rounded-xl border border-dashed border-outline-variant bg-surface-container-lowest p-space-xl text-center";
      emptyState.innerHTML = '<span class="material-symbols-outlined text-3xl text-outline-variant">search_off</span><p class="mt-2 font-label-lg text-label-lg text-primary">Không tìm thấy việc làm phù hợp</p><p class="mt-1 font-body-sm text-body-sm text-on-surface-variant">Thử từ khóa khác hoặc quay lại danh sách công ty.</p><a class="mt-3 inline-flex font-label-md text-label-md text-secondary hover:underline" href="../companies/companies.php">Quay lại danh sách công ty</a>';
      jobCards[jobCards.length - 1].insertAdjacentElement("afterend", emptyState);

      const filterJobs = () => {
        const keyword = searchInput.value.trim().toLocaleLowerCase("vi");
        let visibleJobs = 0;
        jobCards.forEach(card => {
          const matches = !keyword || card.innerText.toLocaleLowerCase("vi").includes(keyword);
          card.hidden = !matches;
          if (matches) visibleJobs += 1;
        });
        emptyState.classList.toggle("hidden", visibleJobs > 0);
      };

      const requestedKeyword = new URLSearchParams(window.location.search).get("keyword");
      if (requestedKeyword) {
        searchInput.value = requestedKeyword;
        filterJobs();
      }
      searchInput.addEventListener("input", filterJobs);
      searchForm?.addEventListener("submit", event => {
        event.preventDefault();
        filterJobs();
      });
    })();
  </script>
</body>
</html>