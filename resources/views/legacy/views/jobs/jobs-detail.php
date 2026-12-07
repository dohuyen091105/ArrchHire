<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta content="web_standard" name="shell-type" />
  <title>ArchHire - Cổng Tuyển Dụng &amp; Hỗ trọ và tìm kiếm việc làm</title>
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
      main > :first-child {
        margin-top: 0 !important;
      }
      main > :last-child {
        margin-bottom: 0 !important;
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
</head>

<body class="bg-surface font-body-md text-on-surface antialiased">
  <!-- Navigation Header -->
  <header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
    <div class="h-16 max-w-[1280px] mx-auto px-margin flex items-center justify-between">
      <div class="flex items-center gap-space-lg">
        <a class="flex items-center gap-2" data-path="trang-chu" href="../../index.php" aria-label="ArchHire IT - Trang chủ">
          <span class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-lg bg-white"><img src="/images/logo.ico" alt="ArchHire" class="h-full w-full object-contain"/></span>
          <span class="text-lg font-bold tracking-tight text-primary">ArchHire <span class="text-secondary">IT</span></span>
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
        <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Section -->
  <main class="w-full pt-20 bg-surface">
    <div class="flex flex-col w-full">
      <!-- Top Breadcrumbs Bar -->
      <section class="w-full bg-surface-container-low py-space-sm px-margin border-none">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
          <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm mb-space-md">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="">
              <span class="material-symbols-outlined text-[16px]">home</span>
              Trang chủ
            </a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="#">Việc làm</a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
            <span class="text-primary font-label-md text-label-md">Tìm kiếm việc làm</span>
          </nav>
          <div class="hidden lg:flex items-center gap-space-sm">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
              <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
              Đang nhận hồ sơ
            </span>
            <span class="text-on-surface-variant font-label-sm text-label-sm">Mã JD: #NEXUS-2025-FS88</span>
          </div>
        </div>
      </section>

      <!-- Job Summary Hero Card -->
      <section class="w-full max-w-7xl mx-auto px-margin mt-space-lg">
        <div class="relative bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-md overflow-hidden">
          <div class="absolute -top-24 -right-24 w-96 h-96 bg-gradient-to-br from-secondary/10 via-primary/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>
          
          <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
            <!-- Logo & Details -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-lg min-w-0">
              <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-xl bg-surface-container flex items-center justify-center p-3 shadow-sm flex-shrink-0">
                <img class="w-full h-full object-contain rounded-lg" data-alt="High tech modern corporate geometric logo of Nexus Innovations" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmwW9sM8ZH1zGSpXMb19JS-a3rfmwYAoAaMwMaJBmnaS_BLBZugBGodAIR_lyJ1ZLuWbOZHR71LVzOdFSNs6VNYcLGMHdhBRejiJ9dKaAHptlppKtPXhO2IoTOpKz8448x3wJpxrbkwISoZF7Gs0U9zzioCYGz3K-hHBruOk5AvEmbJb9Xu0r23J1CRFecuNhdYRaKMtg8rwyq9gsFNwzn7DmAJCEMhjdpoAydtVok7KfrgHr_YMqpzw" />
                <span class="absolute -bottom-1.5 -right-1.5 bg-emerald-600 text-on-primary rounded-full p-1 shadow-sm flex items-center justify-center" title="Doanh nghiệp Đã xác thực">
                  <span class="material-symbols-outlined text-xs font-bold" style="font-variation-settings: 'FILL' 1;">verified</span>
                </span>
              </div>
              
              <div class="flex flex-col gap-1.5 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold tracking-wide uppercase">Hot Job</span>
                  <span class="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Tier-1 SaaS Enterprise</span>
                  <span class="text-on-surface-variant font-body-sm text-body-sm flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">schedule</span> Đăng 2 giờ trước
                  </span>
                </div>
                
                <h1 class="font-headline-lg text-headline-lg text-on-background tracking-tight">
                  Senior Fullstack Developer (Node.js, React, AWS)
                </h1>
                
                <div class="flex flex-wrap items-center gap-x-space-md gap-y-1 text-on-surface-variant font-body-md text-body-md">
                  <a class="font-semibold text-secondary hover:text-primary transition-colors flex items-center gap-1" href="#">
                    Công ty Cổ phần Công nghệ Nexus Innovations
                    <span class="material-symbols-outlined text-sm text-emerald-600" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                  </a>
                  <span class="hidden sm:inline text-outline-variant">•</span>
                  <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm text-outline">domain</span> 100 - 499 Nhân sự
                  </span>
                  <span class="hidden sm:inline text-outline-variant">•</span>
                  <span class="flex items-center gap-1 text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-sm">alarm_on</span> Còn 18 ngày để ứng tuyển
                  </span>
                </div>
              </div>
            </div>

            <!-- Call to Action Buttons -->
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-space-sm flex-shrink-0">
              <button class="h-11 px-4 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-all flex items-center gap-2 font-label-lg text-label-lg group" id="bookmarkBtn" onclick="toggleBookmark()" title="Lưu tin này">
                <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors" id="bookmarkIcon">bookmark_border</span>
                <span class="hidden sm:inline">Lưu tin</span>
              </button>
              <button class="h-11 px-4 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface transition-all flex items-center gap-2 font-label-lg text-label-lg group" onclick="shareJob()" title="Chia sẻ công việc">
                <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">share</span>
                <span class="hidden sm:inline">Chia sẻ</span>
              </button>
              <button class="h-11 px-6 rounded-lg bg-secondary hover:bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:shadow-md transition-all flex items-center gap-2 transform active:scale-95" onclick="openApplyModal()">
                <span class="material-symbols-outlined text-base">send</span>
                <span>Ứng tuyển ngay</span>
              </button>
            </div>
          </div>

          <!-- Quick Metrics Grid -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-space-md mt-space-lg pt-space-md bg-surface-container-low rounded-xl p-space-md">
            <div class="flex items-center gap-space-sm">
              <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-emerald-600 shadow-sm flex-shrink-0">
                <span class="material-symbols-outlined">payments</span>
              </div>
              <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Mức lương cạnh tranh</p>
                <p class="font-headline-sm text-headline-sm text-emerald-700 font-bold">$1,800 - $3,000 <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">/ tháng</span></p>
              </div>
            </div>
            
            <div class="flex items-center gap-space-sm">
              <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary shadow-sm flex-shrink-0">
                <span class="material-symbols-outlined">location_on</span>
              </div>
              <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Địa điểm làm việc</p>
                <p class="font-label-lg text-label-lg text-on-surface">Cầu Giấy, Hà Nội <span class="text-secondary font-medium"></span></p>
              </div>
            </div>

            <div class="flex items-center gap-space-sm">
              <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm flex-shrink-0">
                <span class="material-symbols-outlined">psychology</span>
              </div>
              <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Kinh nghiệm</p>
                <p class="font-label-lg text-label-lg text-on-surface">3 - 5 Năm kinh nghiệm</p>
              </div>
            </div>

            <div class="flex items-center gap-space-sm">
              <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-on-surface-variant shadow-sm flex-shrink-0">
                <span class="material-symbols-outlined">event_available</span>
              </div>
              <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Hạn nộp hồ sơ</p>
                <p class="font-label-lg text-label-lg text-on-surface font-semibold text-error">30/12/2025</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Main Split Layout (70% Left - 30% Right) -->
      <section class="w-full max-w-7xl mx-auto px-margin mt-space-lg pb-space-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
          
          <!-- Left Column: Detailed Job Description -->
          <div class="lg:col-span-8 flex flex-col gap-space-lg">
            <!-- Key Skills Bar -->
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-sm">
              <h3 class="font-label-lg text-label-lg text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary text-base">code</span>
                Kỹ năng &amp; Công nghệ yêu cầu
              </h3>
              <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 rounded-md bg-surface-container font-label-md text-label-md text-primary font-medium hover:bg-surface-container-high transition-colors">Node.js</span>
                <span class="px-3 py-1 rounded-md bg-surface-container font-label-md text-label-md text-primary font-medium hover:bg-surface-container-high transition-colors">ReactJS / Next.js</span>
                <span class="px-3 py-1 rounded-md bg-surface-container font-label-md text-label-md text-primary font-medium hover:bg-surface-container-high transition-colors">TypeScript</span>
                <span class="px-3 py-1 rounded-md bg-surface-container font-label-md text-label-md text-primary font-medium hover:bg-surface-container-high transition-colors">AWS (EC2, S3, RDS)</span>
                <span class="px-3 py-1 rounded-md bg-surface-container font-label-md text-label-md text-primary font-medium hover:bg-surface-container-high transition-colors">Docker &amp; K8s</span>
                <span class="px-3 py-1 rounded-md bg-surface-container font-label-md text-label-md text-primary font-medium hover:bg-surface-container-high transition-colors">PostgreSQL / MongoDB</span>
                <span class="px-3 py-1 rounded-md bg-surface-container font-label-md text-label-md text-primary font-medium hover:bg-surface-container-high transition-colors">Microservices</span>
                <span class="px-3 py-1 rounded-md bg-surface-container font-label-md text-label-md text-primary font-medium hover:bg-surface-container-high transition-colors">CI/CD Pipeline</span>
              </div>
            </div>

            <!-- Section 1: Job Description -->
            <div class="bg-surface-container-lowest p-space-lg lg:p-space-xl rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-sm pb-space-sm">
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
                  <span class="material-symbols-outlined text-lg">assignment</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface">Mô tả Công việc (Job Description)</h2>
              </div>
              
              <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                Nexus Innovations đang mở rộng quy mô giải pháp nền tảng Enterprise SaaS phục vụ hơn 2,000,000 người dùng hàng tháng tại thị trường Đông Nam Á và Bắc Mỹ. Vị trí <strong class="text-on-surface">Senior Fullstack Developer</strong> sẽ là nhân tố hạt nhân trực tiếp tham gia vào kiến trúc hệ sinh thái và dẫn dắt các module kỹ thuật trọng yếu.
              </p>
              
              <ul class="flex flex-col gap-space-sm font-body-md text-body-md text-on-surface-variant mt-2">
                <li class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1 flex-shrink-0">check_circle</span>
                  <span><strong>Kiến trúc &amp; Phát triển:</strong> Thiết kế, phát triển và tối ưu hoá các dịch vụ Microservices backend bằng Node.js (NestJS / Express) cùng giao diện người dùng độ phản hồi cao với ReactJS và Next.js.</span>
                </li>
                <li class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1 flex-shrink-0">check_circle</span>
                  <span><strong>Mở rộng quy mô:</strong> Tối ưu hiệu suất xử lý dữ liệu tải lớn, đảm bảo độ trễ thấp (&lt;100ms) và tính sẵn sàng cao (High Availability 99.99%) trên nền tảng AWS Cloud.</span>
                </li>
                <li class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1 flex-shrink-0">check_circle</span>
                  <span><strong>Hợp tác đa bộ phận:</strong> Làm việc chặt chẽ cùng Product Manager, UI/UX Designers, QA Automation và DevOps Engineers để hiện thực hóa các tính năng theo phương pháp Agile/Scrum sprint 2 tuần.</span>
                </li>
                <li class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1 flex-shrink-0">check_circle</span>
                  <span><strong>Code Review &amp; Kèm cặp:</strong> Thực hiện review mã nguồn nghiêm ngặt, chuẩn hoá Clean Code, thiết lập Unit Testing (Jest, React Testing Library) và hỗ trợ nâng cao năng lực cho các kỹ sư Junior/Mid-level.</span>
                </li>
              </ul>
            </div>

            <!-- Section 2: Job Requirements -->
            <div class="bg-surface-container-lowest p-space-lg lg:p-space-xl rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-sm pb-space-sm">
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary">
                  <span class="material-symbols-outlined text-lg">verified_user</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface">Yêu cầu Công việc (Job Requirements)</h2>
              </div>
              
              <div class="flex flex-col gap-space-sm font-body-md text-body-md text-on-surface-variant">
                <h4 class="font-label-lg text-label-lg text-primary uppercase tracking-wide">Yêu cầu chuyên môn bắt buộc:</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-space-sm">
                  <div class="p-space-sm rounded-lg bg-surface-container-low flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-sm mt-0.5">terminal</span>
                    <span>Từ <strong>3 - 5 năm kinh nghiệm</strong> thực chiến với JavaScript/TypeScript, chuyên sâu về Node.js (NestJS/Express) và ReactJS.</span>
                  </div>
                  <div class="p-space-sm rounded-lg bg-surface-container-low flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-sm mt-0.5">database</span>
                    <span>Nắm vững cơ sở dữ liệu quan hệ (PostgreSQL, MySQL) và NoSQL (MongoDB, Redis caching), kinh nghiệm indexing &amp; query optimization.</span>
                  </div>
                  <div class="p-space-sm rounded-lg bg-surface-container-low flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-sm mt-0.5">cloud</span>
                    <span>Thành thạo triển khai hệ thống với Docker, Docker-compose, hiểu về Kubernetes căn bản và dịch vụ AWS (EC2, S3, RDS, Lambda).</span>
                  </div>
                  <div class="p-space-sm rounded-lg bg-surface-container-low flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-secondary text-sm mt-0.5">hub</span>
                    <span>Kinh nghiệm thiết kế RESTful APIs chuẩn chỉnh, am hiểu GraphQL, WebSockets và Event-Driven architecture (Kafka/RabbitMQ).</span>
                  </div>
                </div>

                <h4 class="font-label-lg text-label-lg text-primary uppercase tracking-wide mt-space-sm">Kỹ năng mềm &amp; Điểm cộng:</h4>
                <ul class="flex flex-col gap-2">
                  <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-sm">done</span>
                    <span>Tư duy phản biện logic, tinh thần tự chủ (ownership) cao và chủ động đưa ra giải pháp giải quyết vấn đề kỹ thuật.</span>
                  </li>
                  <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-sm">done</span>
                    <span>Khả năng đọc hiểu tài liệu chuyên ngành và giao tiếp kỹ thuật bằng Tiếng Anh lưu loát (tương đương TOEIC 700+ hoặc IELTS 6.0).</span>
                  </li>
                  <li class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-emerald-600 text-sm">done</span>
                    <span>Ưu tiên ứng viên có chứng chỉ AWS Certified Solutions Architect Associate hoặc CKAD.</span>
                  </li>
                </ul>
              </div>
            </div>

            <!-- Section 3: Benefits & Perks -->
            <div class="bg-surface-container-lowest p-space-lg lg:p-space-xl rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-sm pb-space-sm">
                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-emerald-600">
                  <span class="material-symbols-outlined text-lg">card_giftcard</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface">Quyền lợi &amp; Đãi ngộ (Benefits &amp; Perks)</h2>
              </div>
              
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
                    <p class="font-semibold text-on-surface">Địa chỉ văn phòng chính:</p>
                    <p>Tầng 12, Tòa nhà Discovery Complex, 302 Cầu Giấy, Phường Dịch Vọng, Quận Cầu Giấy, Hà Nội.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1">access_time</span>
                  <div>
                    <p class="font-semibold text-on-surface">Thời gian làm việc:</p>
                    <p>Thứ Hai đến Thứ Sáu (8:30 - 17:30, nghỉ trưa 12:00 - 13:30). Hoàn toàn nghỉ Thứ Bảy và Chủ Nhật.</p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-secondary text-base mt-1">sync_alt</span>
                  <div>
                    <p class="font-semibold text-on-surface">Chế độ làm việc linh hoạt (Hybrid Mode):</p>
                    <p>Hỗ trợ làm việc từ xa (Work from home) 02 ngày mỗi tuần sau khi hoàn thành 02 tháng thử việc.</p>
                  </div>
                </div>
              </div>

              <!-- Static Map Component -->
              <div class="w-full h-48 bg-cover bg-center rounded-xl overflow-hidden relative shadow-inner mt-2" data-location="Discovery Complex, 302 Cau Giay, Hanoi">
                <div class="absolute inset-0 bg-primary/20 backdrop-blur-[1px] flex items-center justify-center">
                  <div class="bg-surface-container-lowest px-4 py-2 rounded-lg shadow-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-error">location_on</span>
                    <span class="font-label-md text-label-md text-on-surface font-semibold">Tòa nhà Discovery Complex, 302 Cầu Giấy</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Bottom CTA Banner -->
            <div class="bg-surface-container p-space-md rounded-xl flex flex-col sm:flex-row items-center justify-between gap-space-md">
              <div>
                <h4 class="font-label-lg text-label-lg text-primary">Bạn đã sẵn sàng gia nhập Nexus Innovations?</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Chỉ mất 2 phút để nộp CV và nhận phản hồi phỏng vấn trong vòng 48h làm việc.</p>
              </div>
              <button class="w-full sm:w-auto h-11 px-8 rounded-lg bg-secondary hover:bg-primary text-on-primary font-label-lg text-label-lg shadow-sm transition-colors flex items-center justify-center gap-2 flex-shrink-0" onclick="openApplyModal()">
                <span class="material-symbols-outlined text-base">send</span>
                Ứng tuyển công việc này
              </button>
            </div>
          </div>

          <!-- Right Column: Sidebar -->
          <div class="lg:col-span-4 flex flex-col gap-space-lg">
            <!-- Company Profile Card -->
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center gap-space-md">
                <div class="w-14 h-14 rounded-lg bg-surface-container flex items-center justify-center p-2 flex-shrink-0">
                  <img class="w-full h-full object-contain" data-alt="High tech minimalist logo of Nexus Innovations" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAc3g3vM6jB8-1kvXOUN0RedNKZFfYLjIuXuRbLJGY2iYoYtVw1wm9sUa-OnL3ioNPjtuJt9_IQkdrIxmpaZ_Y8d1enwLAulQjIrOypywpZe6Jw-rYFAzBzG_popqm0YItOH7ZGgNubJPNSKESU8le_Jv0p0aWURkd8Fml859BgQR_RKeV1CngAWhuJJzW6pegl5nP5INKVIVUK53gubUKXa7126Fj7GMA4OGtfAW5vN9V3ctvtnwlIGA" />
                </div>
                <div class="min-w-0">
                  <h3 class="font-label-lg text-label-lg text-on-surface truncate">Nexus Innovations JSC</h3>
                  <p class="font-body-sm text-body-sm text-secondary truncate">nexus-innovations.io</p>
                </div>
              </div>

              <div class="flex flex-col gap-space-xs text-on-surface-variant font-body-sm text-body-sm pt-space-xs">
                <div class="flex items-center justify-between py-1.5">
                  <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">groups</span> Quy mô
                  </span>
                  <span class="font-semibold text-on-surface">150 - 300 nhân sự</span>
                </div>
                <div class="flex items-center justify-between py-1.5">
                  <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">category</span> Lĩnh vực
                  </span>
                  <span class="font-semibold text-on-surface">SaaS, FinTech, Cloud</span>
                </div>
                <div class="flex items-center justify-between py-1.5">
                  <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">public</span> Trụ sở
                  </span>
                  <span class="font-semibold text-on-surface">Hà Nội &amp; Singapore</span>
                </div>
                <div class="flex items-center justify-between py-1.5">
                  <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">verified</span> Trạng thái
                  </span>
                  <span class="text-emerald-700 font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">check_circle</span> Đã chứng thực
                  </span>
                </div>
              </div>

              <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-3">
                Nexus Innovations là công ty công nghệ tiên phong chuyên cung cấp giải pháp chuyển đổi số toàn diện và hệ thống SaaS đám mây cho các tập đoàn tài chính đa quốc gia.
              </p>

              <a class="h-10 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md flex items-center justify-center gap-2 transition-colors" href="#">
                Xem trang công ty
                <span class="material-symbols-outlined text-sm">open_in_new</span>
              </a>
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
                    <p class="font-semibold text-on-surface">Senior / Chuyên viên cao cấp</p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary flex-shrink-0">
                    <span class="material-symbols-outlined text-sm">person_add</span>
                  </div>
                  <div>
                    <p class="text-on-surface-variant">Số lượng tuyển dụng</p>
                    <p class="font-semibold text-on-surface">03 Lập trình viên</p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary flex-shrink-0">
                    <span class="material-symbols-outlined text-sm">badge</span>
                  </div>
                  <div>
                    <p class="text-on-surface-variant">Hình thức làm việc</p>
                    <p class="font-semibold text-on-surface">Toàn thời gian (Full-time)</p>
                  </div>
                </div>
                <div class="flex items-start gap-3">
                  <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-secondary flex-shrink-0">
                    <span class="material-symbols-outlined text-sm">transgender</span>
                  </div>
                  <div>
                    <p class="text-on-surface-variant">Giới tính</p>
                    <p class="font-semibold text-on-surface">Không yêu cầu</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Related Jobs Stream -->
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
              <div class="flex items-center justify-between">
                <h3 class="font-label-lg text-label-lg text-on-surface">Việc làm IT tương tự</h3>
                <a class="font-label-sm text-label-sm text-secondary hover:underline" href="#">Xem thêm</a>
              </div>

              <div class="flex flex-col gap-space-md">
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
              </div>
            </div>

            <!-- Career Support Banner -->
            <div class="bg-gradient-to-br from-primary-container to-primary p-space-lg rounded-xl text-on-primary shadow-sm flex flex-col gap-space-sm relative overflow-hidden">
              <div class="relative z-10">
                <span class="material-symbols-outlined text-3xl text-on-primary-container">article</span>
                <h4 class="font-label-lg text-label-lg mt-2">Cần nâng cấp CV chuẩn IT?</h4>
                <p class="font-body-sm text-body-sm text-on-primary-container mt-1">Sử dụng công cụ tạo CV trực tuyến của ArchHire IT để tối ưu hóa từ khóa ATS chuẩn quốc tế.</p>
                <a class="mt-space-md inline-flex items-center gap-2 px-4 py-2 bg-on-primary text-primary font-label-sm text-label-sm font-semibold rounded-lg hover:bg-surface-container transition-colors shadow-sm" href="creater-cv.php">
                  Tạo CV ngay
                  <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Apply Modal -->
      <div class="fixed inset-0 z-50 bg-inverse-surface/60 backdrop-blur-sm hidden flex items-center justify-center p-4" id="applyModal">
        <div class="bg-surface-container-lowest w-full max-w-xl rounded-2xl shadow-2xl overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-200">
          <!-- Modal Header -->
          <div class="px-space-lg py-space-md bg-surface-container flex items-center justify-between">
            <div>
              <span class="text-secondary font-label-sm text-label-sm font-semibold uppercase tracking-wider">Hồ sơ ứng tuyển trực tuyến</span>
              <h3 class="font-headline-sm text-headline-sm text-on-surface">Ứng tuyển Senior Fullstack Developer</h3>
            </div>
            <button class="w-8 h-8 rounded-full bg-surface-container-highest hover:bg-surface-container-high text-on-surface-variant flex items-center justify-center transition-colors" onclick="closeApplyModal()">
              <span class="material-symbols-outlined text-lg">close</span>
            </button>
          </div>

          <!-- Modal Body -->
          <form class="p-space-lg flex flex-col gap-space-md max-h-[819px] overflow-y-auto" id="applyForm" onsubmit="submitApplication(event)">
            <!-- CV Upload Option -->
            <div class="flex flex-col gap-2">
              <label class="font-label-md text-label-md text-on-surface flex items-center justify-between">
                <span>Tải lên CV của bạn <span class="text-error">*</span></span>
                <span class="font-label-sm text-label-sm text-on-surface-variant font-normal">Hỗ trợ PDF, DOCX (≤ 5MB)</span>
              </label>

              <!-- Dropzone Container -->
              <div class="cursor-pointer border-2 border-dashed border-outline-variant hover:border-secondary bg-surface-container-low rounded-xl p-space-lg text-center flex flex-col items-center justify-center gap-2 transition-all" id="dropzone" onclick="triggerFileInput()">
                <div class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center text-secondary">
                  <span class="material-symbols-outlined text-2xl">cloud_upload</span>
                </div>
                <div>
                  <p class="font-label-md text-label-md text-on-surface font-semibold">Nhấn để tải file lên hoặc kéo thả vào đây</p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5" id="fileNameDisplay">CV tiếng Anh hoặc tiếng Việt chuẩn PDF</p>
                </div>
                <input accept=".pdf,.docx,.doc" class="hidden" id="cvFileInput" onchange="handleFileSelect(event)" type="file" />
              </div>

              <!-- Sync Checkbox -->
              <label class="flex items-center gap-2 cursor-pointer mt-1">
                <input checked="" class="w-4 h-4 rounded text-secondary focus:ring-0" id="syncProfileCheck" type="checkbox" />
                <span class="font-body-sm text-body-sm text-on-surface-variant">Sử dụng thông tin đã lưu từ hồ sơ <strong>ArchHire IT (Nguyen Van A)</strong></span>
              </label>
            </div>

            <!-- Personal Info Inputs -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
              <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm text-on-surface font-semibold">Họ và Tên <span class="text-error">*</span></label>
                <input class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-on-surface font-body-md text-body-md outline-none" required="" type="text" value="Nguyễn Văn An" />
              </div>
              <div class="flex flex-col gap-1">
                <label class="font-label-sm text-label-sm text-on-surface font-semibold">Số điện thoại <span class="text-error">*</span></label>
                <input class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-on-surface font-body-md text-body-md outline-none" required="" type="tel" value="0987 654 321" />
              </div>
            </div>

            <div class="flex flex-col gap-1">
              <label class="font-label-sm text-label-sm text-on-surface font-semibold">Email nhận phản hồi <span class="text-error">*</span></label>
              <input class="h-10 px-3 rounded-lg bg-surface-container-lowest border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-on-surface font-body-md text-body-md outline-none" required="" type="email" value="candidate@ArchHire.it" />
            </div>

            <!-- Cover Letter Textarea -->
            <div class="flex flex-col gap-1">
              <label class="font-label-sm text-label-sm text-on-surface font-semibold">Thư giới thiệu ngắn (Cover letter)</label>
              <textarea class="p-3 rounded-lg bg-surface-container-lowest border border-outline-variant focus:border-secondary focus:ring-1 focus:ring-secondary text-on-surface font-body-sm text-body-sm outline-none resize-none" placeholder="Chia sẻ tóm tắt thế mạnh chuyên môn, kinh nghiệm Node.js/React hoặc lý do bạn phù hợp với Nexus Innovations..." rows="3"></textarea>
            </div>

            <!-- Notice -->
            <div class="flex items-start gap-2 p-2.5 bg-surface-container-low rounded-lg text-on-surface-variant font-body-sm text-body-sm">
              <span class="material-symbols-outlined text-sm text-secondary mt-0.5">lock</span>
              <span>Hồ sơ của bạn được bảo mật tuyệt đối và chỉ được chuyển trực tiếp tới Bộ phận Tuyển dụng của Nexus Innovations.</span>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-space-sm pt-space-xs">
              <button class="h-10 px-5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" onclick="closeApplyModal()" type="button">Hủy bỏ</button>
              <button class="h-10 px-6 rounded-lg bg-secondary hover:bg-primary text-on-primary font-label-md text-label-md shadow-sm transition-colors flex items-center gap-2" type="submit">
                <span class="material-symbols-outlined text-base">check_circle</span>
                Nộp hồ sơ ứng tuyển
              </button>
            </div>
          </form>
        </div>
      </div>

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
      function openApplyModal() {
        const modal = document.getElementById('applyModal');
        if (modal) modal.classList.remove('hidden');
      }

      function closeApplyModal() {
        const modal = document.getElementById('applyModal');
        if (modal) modal.classList.add('hidden');
      }

      function triggerFileInput() {
        const input = document.getElementById('cvFileInput');
        if (input) input.click();
      }

      function handleFileSelect(event) {
        const file = event.target.files[0];
        const display = document.getElementById('fileNameDisplay');
        if (file && display) {
          display.textContent = 'Đã chọn: ' + file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
          display.classList.add('text-secondary', 'font-semibold');
        }
      }

      let isBookmarked = false;
      function toggleBookmark() {
        isBookmarked = !isBookmarked;
        const icon = document.getElementById('bookmarkIcon');
        
        if (isBookmarked) {
          icon.textContent = 'bookmark';
          icon.classList.add('text-secondary');
          icon.style.fontVariationSettings = "'FILL' 1";
          showToast('Đã lưu công việc', 'Vị trí này đã được lưu vào danh sách việc làm quan tâm của bạn.');
        } else {
          icon.textContent = 'bookmark_border';
          icon.classList.remove('text-secondary');
          icon.style.fontVariationSettings = "'FILL' 0";
          showToast('Đã bỏ lưu', 'Đã xóa công việc khỏi danh sách lưu trữ.');
        }
      }

      function shareJob() {
        if (navigator.share) {
          navigator.share({
            title: 'Senior Fullstack Developer (Node.js & ReactJS) - Nexus Innovations',
            url: window.location.href
          }).catch(() => {});
        } else {
          navigator.clipboard.writeText(window.location.href);
          showToast('Đã sao chép liên kết', 'Link tuyển dụng đã được lưu vào bộ nhớ tạm để chia sẻ.');
        }
      }

      function submitApplication(event) {
        event.preventDefault();
        closeApplyModal();
        showToast('Ứng tuyển thành công!', 'Hồ sơ đã được chuyển đến Nexus Innovations. HR sẽ liên hệ qua email.');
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

      window.addEventListener('click', function(e) {
        const modal = document.getElementById('applyModal');
        if (e.target === modal) {
          closeApplyModal();
        }
      });
    </script>
  </main>

  <!-- Footer -->
  <footer class="w-full bg-surface-container-low text-on-surface mt-space-xl">
    <div class="max-w-7xl mx-auto px-margin py-space-xl">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
        <div class="flex flex-col gap-space-md">
          <div class="flex items-center gap-space-sm">
            <img alt="ArchHire IT Logo" class="h-8 w-auto object-contain" src="/images/logo.ico"/>
            <span class="font-headline-sm text-headline-sm text-primary tracking-tight">ArchHire <span class="text-secondary">IT</span></span>
          </div>
          <p class="font-body-sm text-body-sm text-on-surface-variant">Nền tảng công nghệ số một kết nối kỹ sư phần mềm, sinh viên CNTT xuất sắc với hàng nghìn doanh nghiệp công nghệ hàng đầu tại Việt Nam.</p>
          <div class="inline-flex items-center gap-space-xs px-space-sm py-space-xs bg-surface-container rounded-lg w-fit">
            <span class="material-symbols-outlined text-secondary text-sm">terminal</span>
            <span class="font-label-sm text-label-sm text-on-surface-variant">Đồ án Tốt nghiệp CNTT 2026</span>
          </div>
        </div>

        <div class="flex flex-col gap-space-md">
          <h4 class="font-label-lg text-label-lg text-primary uppercase tracking-wider">Dành cho Ứng viên</h4>
          <ul class="flex flex-col gap-space-sm">
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" data-path="it-jobs" href="#">Tìm việc IT chất lượng</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" data-path="create-cv-online" href="creater-cv.php">Tạo CV chuyên nghiệp</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" data-path="salary-calculator" href="#">Tính lương Gross / Net</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" data-path="career-advice" href="#">Cẩm nang nghề nghiệp</a></li>
          </ul>
        </div>

        <div class="flex flex-col gap-space-md">
          <h4 class="font-label-lg text-label-lg text-primary uppercase tracking-wider">Dành cho Nhà tuyển dụng</h4>
          <ul class="flex flex-col gap-space-sm">
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" data-path="post-job" href="#">Đăng tin tuyển dụng nhanh</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" data-path="candidate-search" href="#">Tìm kiếm hồ sơ lập trình</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" data-path="service-pricing" href="#">Bảng giá dịch vụ tuyển dụng</a></li>
            <li><a class="font-body-md text-body-md text-on-surface-variant hover:text-secondary transition-colors" data-path="ats-management" href="#">Quản lý ứng viên (ATS)</a></li>
          </ul>
        </div>

        <div class="flex flex-col gap-space-md">
          <h4 class="font-label-lg text-label-lg text-primary uppercase tracking-wider">Liên hệ &amp; Hỗ trợ</h4>
          <ul class="flex flex-col gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
            <li class="flex items-start gap-space-xs">
              <span class="material-symbols-outlined text-base text-secondary flex-shrink-0">call</span>
              <span>Hotline: 1900 6868 (8:00 - 18:00)</span>
            </li>
            <li class="flex items-start gap-space-xs">
              <span class="material-symbols-outlined text-base text-secondary flex-shrink-0">mail</span>
              <span>Email: support@ArchHire.it</span>
            </li>
            <li class="flex items-start gap-space-xs">
              <span class="material-symbols-outlined text-base text-secondary flex-shrink-0">location_on</span>
              <span>Khu Công nghệ cao, TP. Thủ Đức, TP. Hồ Chí Minh</span>
            </li>
          </ul>
          <div class="flex items-center gap-space-sm mt-space-xs">
            <a class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-secondary hover:text-on-secondary transition-colors" href="#"><span class="material-symbols-outlined text-sm">share</span></a>
            <a class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-secondary hover:text-on-secondary transition-colors" href="#"><span class="material-symbols-outlined text-sm">code</span></a>
            <a class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-secondary hover:text-on-secondary transition-colors" href="#"><span class="material-symbols-outlined text-sm">hub</span></a>
          </div>
        </div>
      </div>

      <div class="mt-space-xl pt-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-sm text-center sm:text-left">
        <p class="font-body-sm text-body-sm text-on-surface-variant">© 2025 ArchHire IT - Đồ án Công nghệ Thông tin. Mọi quyền được bảo lưu.</p>
        <div class="flex items-center gap-space-md font-body-sm text-body-sm text-on-surface-variant">
          <a class="hover:text-on-surface transition-colors" href="#">Điều khoản sử dụng</a>
          <a class="hover:text-on-surface transition-colors" href="#">Chính sách bảo mật</a>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>