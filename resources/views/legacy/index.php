<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ArchHire - Cổng Thông Tin Việc Làm & Tuyển Dụng Công Nghệ</title>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-background": "#0e1c2f", "error-container": "#ffdad6", "inverse-on-surface": "#ebf1ff", "background": "#f9f9ff", "secondary": "#0051d5", "primary-container": "#1e3a8a", "outline": "#757682", "on-secondary-fixed": "#00174b", "on-primary-container": "#90a8ff", "on-tertiary-fixed": "#001f26", "tertiary-fixed": "#acedff", "outline-variant": "#c5c5d3", "on-secondary-container": "#fefcff", "on-primary": "#ffffff", "on-surface": "#0e1c2f", "primary": "#00236f", "surface-container-high": "#dee8ff", "inverse-surface": "#243145", "surface-container-lowest": "#ffffff", "secondary-fixed": "#dbe1ff", "inverse-primary": "#b6c4ff", "secondary-fixed-dim": "#b4c5ff", "tertiary": "#002f38", "tertiary-container": "#004754", "on-surface-variant": "#444651", "on-error": "#ffffff", "on-primary-fixed-variant": "#264191", "surface-container": "#e7eeff", "surface-container-highest": "#d6e3fe", "on-error-container": "#93000a", "on-secondary-fixed-variant": "#003ea8", "surface-container-low": "#f0f3ff", "primary-fixed": "#dce1ff", "error": "#ba1a1a", "on-tertiary-container": "#1dbcda", "surface-bright": "#f9f9ff", "surface-variant": "#d6e3fe", "secondary-container": "#316bf3", "surface": "#f9f9ff", "on-tertiary": "#ffffff", "primary-fixed-dim": "#b6c4ff", "on-secondary": "#ffffff", "on-tertiary-fixed-variant": "#004e5c", "surface-dim": "#cddbf5", "on-primary-fixed": "#00164e", "surface-tint": "#4059aa", "tertiary-fixed-dim": "#4cd7f6" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" } } } };
  </script>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">

  <!-- Header -->
  <header class="fixed top-0 left-0 right-0 w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-sm">
    <div class="h-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
      <div class="flex items-center gap-4 flex-shrink-0">
        <a class="flex items-center gap-2.5 group" href="index.php" aria-label="ArchHir - Trang chủ">
          <span class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-slate-50 border border-slate-200">
            <img src="/images/logo.ico" alt="ArchHire" class="h-6 w-6 object-contain"/>
          </span>
          <span class="text-xl font-bold tracking-tight text-primary">ArchHire</span>
        </a>
      </div>
      <nav class="hidden lg:flex items-center gap-1.5" aria-label="Điều hướng chính">
        <a class="rounded-lg bg-blue-50 px-3.5 py-2 text-sm font-semibold text-secondary" href="index.php">Trang chủ</a>
        <a class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-50 hover:text-primary" href="views/jobs/jobs.php">Việc làm</a>
        <a class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-50 hover:text-primary" href="views/companies/companies.php">Công ty</a>
        <a class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-50 hover:text-primary" href="views/jobs/creater-cv.php">Tạo CV</a>
      </nav>
      <div class="flex items-center gap-3 flex-shrink-0">
        <a class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:text-primary sm:inline-flex" href="views/auth/login.php">Đăng nhập</a>
        <a class="inline-flex items-center rounded-lg bg-secondary px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-primary" href="views/auth/register.php">Đăng ký</a>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="w-full pt-16 bg-surface">
    
    <!-- Hero Section -->
    <section class="relative w-full bg-gradient-to-b from-blue-50/60 via-surface to-surface overflow-hidden pt-12 pb-16">
      <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-200/40 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute top-20 right-0 w-[30rem] h-[30rem] bg-indigo-100/50 rounded-full blur-3xl pointer-events-none"></div>
      
      <div class="max-w-4xl mx-auto text-center px-4 mb-10 relative z-10">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-primary tracking-tight leading-tight mb-4">
          Kết nối tài nguyên công nghệ với <br class="hidden sm:inline">
          <span class="text-secondary">cơ hội đột phá</span>
        </h1>
        <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">
          Hơn 5,000+ việc làm chất lượng cao từ các doanh nghiệp công nghệ hàng đầu tại Việt Nam và quốc tế. Mức lương minh bạch, ứng tuyển tức thì.
        </p>
      </div>

      <!-- Search Box (Đã bỏ cấp bậc, điều chỉnh phân bổ cột lg:col-span-3) -->
      <div class="max-w-5xl mx-auto px-4 mb-8 relative z-10">
        <div class="bg-white rounded-2xl shadow-xl p-3 border border-slate-100">
          <form action="views/jobs/jobs.php" method="get" class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-center">
            
            <div class="lg:col-span-5 flex items-center gap-3 px-3.5 bg-slate-50 rounded-xl h-12 border border-slate-200/60 focus-within:border-secondary transition-colors">
              <span class="material-symbols-outlined text-secondary text-xl">search</span>
              <input name="keyword" class="w-full bg-transparent text-sm text-on-surface placeholder:text-slate-400 focus:outline-none" placeholder="Vị trí tuyển dụng, kỹ năng (Java, React...)" type="search"/>
            </div>

            <div class="lg:col-span-3 flex items-center gap-2 px-3 bg-slate-50 rounded-xl h-12 border border-slate-200/60">
              <span class="material-symbols-outlined text-slate-400 text-lg">location_on</span>
              <select class="w-full bg-transparent text-sm text-on-surface focus:outline-none cursor-pointer">
                <option value="">Tất cả địa điểm</option>
                <option value="hn">Hà Nội</option>
                <option value="hcm">TP. Hồ Chí Minh</option>
                <option value="dn">Đà Nẵng</option>
                <option value="remote">Remote / Từ xa</option>
              </select>
            </div>

            <div class="lg:col-span-2 flex items-center gap-2 px-3 bg-slate-50 rounded-xl h-12 border border-slate-200/60">
              <span class="material-symbols-outlined text-slate-400 text-lg">payments</span>
              <select class="w-full bg-transparent text-sm text-on-surface focus:outline-none cursor-pointer">
                <option value="">Mức lương</option>
                <option value="under15">&lt; 15 triệu</option>
                <option value="15-30">15 - 30 triệu</option>
                <option value="30-50">30 - 50 triệu</option>
                <option value="over50">&gt; 50 triệu / Thỏa thuận</option>
              </select>
            </div>

            <div class="lg:col-span-2">
              <button class="w-full h-12 bg-secondary hover:bg-primary text-white font-semibold text-sm rounded-xl flex items-center justify-center gap-2 transition shadow-md" type="submit">
                <span class="material-symbols-outlined text-xl">search</span>
                <span>Tìm việc ngay</span>
              </button>
            </div>

          </form>
        </div>
      </div>

      <!-- Hot Keywords -->
      <!-- <div class="flex flex-wrap items-center justify-center gap-2 max-w-4xl mx-auto px-4">
        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider mr-1">Từ khóa hot:</span>
        <a class="px-3.5 py-1.5 bg-white hover:bg-slate-50 border border-slate-200/80 rounded-full text-xs font-medium text-slate-700 transition shadow-sm" href="views/jobs/jobs.php?keyword=ReactJS">ReactJS</a>
        <a class="px-3.5 py-1.5 bg-white hover:bg-slate-50 border border-slate-200/80 rounded-full text-xs font-medium text-slate-700 transition shadow-sm" href="views/jobs/jobs.php?keyword=Node.js">Node.js</a>
        <a class="px-3.5 py-1.5 bg-white hover:bg-slate-50 border border-slate-200/80 rounded-full text-xs font-medium text-slate-700 transition shadow-sm" href="views/jobs/jobs.php?keyword=Golang">Golang</a>
        <a class="px-3.5 py-1.5 bg-white hover:bg-slate-50 border border-slate-200/80 rounded-full text-xs font-medium text-slate-700 transition shadow-sm" href="views/jobs/jobs.php?keyword=Spring%20Boot">Spring Boot</a>
        <a class="px-3.5 py-1.5 bg-secondary text-white rounded-full text-xs font-medium transition shadow-sm flex items-center gap-1.5" href="views/jobs/jobs.php?keyword=AI%20Engineer">
          <span class="material-symbols-outlined text-xs">auto_awesome</span> AI Engineer
        </a>
        <a class="px-3.5 py-1.5 bg-white hover:bg-slate-50 border border-slate-200/80 rounded-full text-xs font-medium text-slate-700 transition shadow-sm" href="views/jobs/jobs.php?keyword=Flutter">Flutter</a>
        <a class="px-3.5 py-1.5 bg-white hover:bg-slate-50 border border-slate-200/80 rounded-full text-xs font-medium text-slate-700 transition shadow-sm" href="views/jobs/jobs.php?keyword=Tester">Tester / QA</a>
      </div> -->
    </section>

    <!-- Stats Bar -->
    <section class="w-full bg-white border-y border-slate-100 py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          <div class="flex items-center gap-4 p-2">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary">
              <span class="material-symbols-outlined text-2xl">work</span>
            </div>
            <div>
              <div class="text-2xl font-bold text-primary tracking-tight">5,200+</div>
              <div class="text-xs text-slate-500">Việc làm đang tuyển</div>
            </div>
          </div>
          <div class="flex items-center gap-4 p-2">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary">
              <span class="material-symbols-outlined text-2xl">domain</span>
            </div>
            <div>
              <div class="text-2xl font-bold text-primary tracking-tight">1,800+</div>
              <div class="text-xs text-slate-500">Doanh nghiệp hàng đầu</div>
            </div>
          </div>
          <div class="flex items-center gap-4 p-2">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary">
              <span class="material-symbols-outlined text-2xl">send</span>
            </div>
            <div>
              <div class="text-2xl font-bold text-primary tracking-tight">120,000+</div>
              <div class="text-xs text-slate-500">Lượt ứng tuyển thành công</div>
            </div>
          </div>
          <div class="flex items-center gap-4 p-2">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary">
              <span class="material-symbols-outlined text-2xl">verified</span>
            </div>
            <div>
              <div class="text-2xl font-bold text-primary tracking-tight">98%</div>
              <div class="text-xs text-slate-500">Đánh giá hài lòng</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Jobs Section -->
    <section class="w-full py-16 bg-surface">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-8">
          <div>
            <div class="flex items-center gap-1.5 text-xs font-semibold text-secondary uppercase tracking-wider mb-1">
              <span class="material-symbols-outlined text-sm">local_fire_department</span>
              <span>Cơ hội mới mở tuần này</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-primary">Việc làm nổi bật & Mới nhất</h2>
          </div>
          
          <div class="flex items-center gap-2 overflow-x-auto pb-2 lg:pb-0 scrollbar-none" id="job-tabs">
            <button class="px-4 py-2 rounded-lg text-sm font-semibold bg-primary text-white whitespace-nowrap shadow-sm">Tất cả (520)</button>
            <button class="px-4 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 whitespace-nowrap transition-colors">Lương cao</button>
            <button class="px-4 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 whitespace-nowrap transition-colors">Fresher / Intern</button>
            <button class="px-4 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 whitespace-nowrap transition-colors">Từ xa (Remote)</button>
            <button class="px-4 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 whitespace-nowrap transition-colors">Hot nhất tuần</button>
          </div>
        </div>

        <!-- Job Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          
          <!-- Job Card 1 -->
          <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
            <div>
              <div class="flex items-start justify-between gap-4 mb-4">
                <div class="flex items-center gap-3.5">
                  <img class="w-12 h-12 rounded-xl object-cover bg-slate-50 border border-slate-100 flex-shrink-0" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4kJ8n0LyXtFvCLxr8U7KFLmSCObbGMfvADcIxicdn9da11PX4G7qsJJZWAhmcL7kNXj-mSG7oqzDjPvYVBTZw0k0a9Nqyy4pkro8ESvaziXck-55bZn1Pher5cLGc3yCGDVMAJQ_2dUB_x4tG_TeETYfxY-ljkil1TnPmxQH6tmp5bf-nvAASjGVrs13-6Pk9WiY6dN0fMZPeBWlAgkIoRrNuyUzKZz6Yay7mFOSzb8d7Z-kUj1dbXA" alt="Company logo"/>
                  <div class="min-w-0">
                    <a class="text-base font-semibold text-primary group-hover:text-secondary transition-colors truncate block" href="#">Senior Fullstack Developer (Node.js/React)</a>
                    <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
                      <span>FPT Software Corp</span>
                      <span class="material-symbols-outlined text-secondary text-xs" title="Doanh nghiệp xác thực">verified</span>
                    </p>
                  </div>
                </div>
                <button aria-label="Lưu tin" class="text-slate-400 hover:text-red-500 transition-colors p-1" onclick="this.classList.toggle('text-red-500')" type="button">
                  <span class="material-symbols-outlined text-xl">favorite</span>
                </button>
              </div>

              <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-secondary text-xs font-semibold">35 - 55 triệu VNĐ</span>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs flex items-center gap-1">
                  <span class="material-symbols-outlined text-xs">location_on</span> Hà Nội (Hybrid)
                </span>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs">Senior • 4+ năm</span>
              </div>

              <div class="flex flex-wrap gap-1.5 mb-4">
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">React</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Node.js</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">TypeScript</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">AWS</span>
              </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
              <span class="text-xs text-slate-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">schedule</span> Mới đăng 2 giờ trước
              </span>
              <button class="px-4 py-1.5 bg-secondary text-white text-xs font-semibold rounded-lg hover:bg-primary transition">Ứng tuyển ngay</button>
            </div>
          </div>

          <!-- Job Card 2 -->
          <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
            <div>
              <div class="flex items-start justify-between gap-4 mb-4">
                <div class="flex items-center gap-3.5">
                  <img class="w-12 h-12 rounded-xl object-cover bg-slate-50 border border-slate-100 flex-shrink-0" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAkgUE8L7TxJpRAfgfAmDkUacSNYboOoVj9-3y0tjNSoV3rvgfMFURVn8eyFhTWWz_YYiBQOL4RSeCxRtC2wWsV4e8LWtYlUQihSw5xnv43MgjTvgOapZBjluqL9Emu2T9g_cVYSYPsrbwuVhBYu0hbhljB7fM3mK1iDuDnBT80Wr4WHXzdLREhHi-fH1AVDwIErFDwPrP9R-UxRe9XG5zwARm61ufotjxq9ZaLBRaeFslOjhZW_YQftw" alt="Company logo"/>
                  <div class="min-w-0">
                    <a class="text-base font-semibold text-primary group-hover:text-secondary transition-colors truncate block" href="#">AI/ML Engineer (LLMs & Recommendation)</a>
                    <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
                      <span>MoMo Fintech Labs</span>
                      <span class="material-symbols-outlined text-secondary text-xs">verified</span>
                    </p>
                  </div>
                </div>
                <button aria-label="Lưu tin" class="text-slate-400 hover:text-red-500 transition-colors p-1" onclick="this.classList.toggle('text-red-500')" type="button">
                  <span class="material-symbols-outlined text-xl">favorite</span>
                </button>
              </div>

              <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-secondary text-xs font-semibold">$2,000 - $3,500 USD</span>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs flex items-center gap-1">
                  <span class="material-symbols-outlined text-xs">location_on</span> TP. Hồ Chí Minh
                </span>
                <span class="px-3 py-1 rounded-full bg-cyan-50 text-cyan-700 text-xs font-medium">Hot Job 🔥</span>
              </div>

              <div class="flex flex-wrap gap-1.5 mb-4">
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Python</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">PyTorch</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">LangChain</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Docker</span>
              </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
              <span class="text-xs text-slate-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">event</span> Hạn nộp: 20/12/2026
              </span>
              <button class="px-4 py-1.5 bg-secondary text-white text-xs font-semibold rounded-lg hover:bg-primary transition">Ứng tuyển ngay</button>
            </div>
          </div>

          <!-- Job Card 3 -->
          <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
            <div>
              <div class="flex items-start justify-between gap-4 mb-4">
                <div class="flex items-center gap-3.5">
                  <img class="w-12 h-12 rounded-xl object-cover bg-slate-50 border border-slate-100 flex-shrink-0" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAb00Q_fzBAZI_vtj5mI_NktWNeTZCRamZigvG0DcQ3iQ1hbnwYSuUVJvx6oRatiO5KJoym3hR8SUbp0cCwIVyWzOB3zcMgyOQrHL_TboCj5iGOxShaNxysB-oXvWStDqI0uE-FOElYAPWqxKMCmW2EyUdA8TZysy0stU4x5SZWvhzyW1smZl3vZzlP2s91BT2H3UWayJI2_ycfcqIsp8IIy24jwdC49NGqQQt6XuKdlgpfBn4T5E_fVQ" alt="Company logo"/>
                  <div class="min-w-0">
                    <a class="text-base font-semibold text-primary group-hover:text-secondary transition-colors truncate block" href="#">Java Backend Engineer (Spring Cloud)</a>
                    <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
                      <span>VNG Corporation</span>
                      <span class="material-symbols-outlined text-secondary text-xs">verified</span>
                    </p>
                  </div>
                </div>
                <button aria-label="Lưu tin" class="text-slate-400 hover:text-red-500 transition-colors p-1" onclick="this.classList.toggle('text-red-500')" type="button">
                  <span class="material-symbols-outlined text-xl">favorite</span>
                </button>
              </div>

              <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-secondary text-xs font-semibold">30 - 48 triệu VNĐ</span>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs flex items-center gap-1">
                  <span class="material-symbols-outlined text-xs">location_on</span> TP. Hồ Chí Minh
                </span>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs">Middle - Senior</span>
              </div>

              <div class="flex flex-wrap gap-1.5 mb-4">
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Java 17</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Spring Boot</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Kafka</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Redis</span>
              </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
              <span class="text-xs text-slate-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">schedule</span> Mới đăng 5 giờ trước
              </span>
              <button class="px-4 py-1.5 bg-secondary text-white text-xs font-semibold rounded-lg hover:bg-primary transition">Ứng tuyển ngay</button>
            </div>
          </div>

          <!-- Job Card 4 -->
          <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
            <div>
              <div class="flex items-start justify-between gap-4 mb-4">
                <div class="flex items-center gap-3.5">
                  <img class="w-12 h-12 rounded-xl object-cover bg-slate-50 border border-slate-100 flex-shrink-0" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBSf4k-tjIoPczDjujqjkudMmQLERNDZNXJRwa9VfkBfdsmJNweJTgS6Df7bAOsk_PEGNJV_drRGUIfjAcFRPTaa-Jx1Kij46M69C4Uwl5vLlt8Ds_lCCIsk_vbCZSlJWVgLgYOkiVPGQPOTHbb6QO-lwu688y-cHmfGGHbqSxauuSPnU8CBn-1gv2L6EsKCFWtk_hJqLD963uy-sgwbkhypM3ZK6kK-msD_xzXSA8_4eNcAAMElZx_nQ" alt="Company logo"/>
                  <div class="min-w-0">
                    <a class="text-base font-semibold text-primary group-hover:text-secondary transition-colors truncate block" href="#">DevOps / Cloud Platform Specialist</a>
                    <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
                      <span>Viettel Telecom Solutions</span>
                      <span class="material-symbols-outlined text-secondary text-xs">verified</span>
                    </p>
                  </div>
                </div>
                <button aria-label="Lưu tin" class="text-slate-400 hover:text-red-500 transition-colors p-1" onclick="this.classList.toggle('text-red-500')" type="button">
                  <span class="material-symbols-outlined text-xl">favorite</span>
                </button>
              </div>

              <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-secondary text-xs font-semibold">40 - 60 triệu VNĐ</span>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs flex items-center gap-1">
                  <span class="material-symbols-outlined text-xs">location_on</span> Hà Nội
                </span>
                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs">Senior</span>
              </div>

              <div class="flex flex-wrap gap-1.5 mb-4">
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Kubernetes</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">Terraform</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">CI/CD</span>
                <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-mono rounded-md border border-slate-100">GCP</span>
              </div>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
              <span class="text-xs text-slate-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">event</span> Hạn nộp: 15/12/2026
              </span>
              <button class="px-4 py-1.5 bg-secondary text-white text-xs font-semibold rounded-lg hover:bg-primary transition">Ứng tuyển ngay</button>
            </div>
          </div>

        </div>

        <div class="text-center mt-10">
          <a class="inline-flex items-center gap-2 px-8 py-3 bg-slate-100 hover:bg-slate-200 text-primary font-semibold text-sm rounded-xl transition-colors shadow-sm" href="views/jobs/jobs.php">
            <span>Xem tất cả 5,200+ việc làm</span>
            <span class="material-symbols-outlined text-lg">arrow_forward</span>
          </a>
        </div>
      </div>
    </section>

    <!-- Categories Section -->
    <section class="w-full py-16 bg-slate-50/70 border-y border-slate-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <span class="text-xs font-semibold text-secondary uppercase tracking-wider block mb-1">Định hướng nghề nghiệp</span>
          <h2 class="text-2xl sm:text-3xl font-bold text-primary">Khám phá theo danh mục chuyên môn</h2>
          <p class="text-sm text-slate-600 mt-2">Tìm kiếm các cơ hội việc làm chuẩn xác dựa theo công nghệ và lĩnh vực sở trường của bạn.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          
          <a class="group p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex items-start gap-4" href="#">
            <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary group-hover:bg-primary group-hover:text-white transition-colors">
              <span class="material-symbols-outlined text-2xl">language</span>
            </div>
            <div>
              <h3 class="text-base font-semibold text-primary group-hover:text-secondary transition-colors">Lập trình Web & Frontend</h3>
              <p class="text-xs text-slate-500 mt-1">React, Vue.js, Angular, Next.js, HTML5/CSS3</p>
              <div class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-secondary">
                <span>1,240 việc làm đang mở</span>
                <span class="material-symbols-outlined text-xs">arrow_forward</span>
              </div>
            </div>
          </a>

          <a class="group p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex items-start gap-4" href="#">
            <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary group-hover:bg-primary group-hover:text-white transition-colors">
              <span class="material-symbols-outlined text-2xl">dns</span>
            </div>
            <div>
              <h3 class="text-base font-semibold text-primary group-hover:text-secondary transition-colors">Backend & Kiến trúc</h3>
              <p class="text-xs text-slate-500 mt-1">Java Spring, Node.js, Go, Python Django, .NET</p>
              <div class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-secondary">
                <span>1,580 việc làm đang mở</span>
                <span class="material-symbols-outlined text-xs">arrow_forward</span>
              </div>
            </div>
          </a>

          <a class="group p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex items-start gap-4" href="#">
            <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary group-hover:bg-primary group-hover:text-white transition-colors">
              <span class="material-symbols-outlined text-2xl">phone_iphone</span>
            </div>
            <div>
              <h3 class="text-base font-semibold text-primary group-hover:text-secondary transition-colors">Lập trình Di động (Mobile)</h3>
              <p class="text-xs text-slate-500 mt-1">Flutter, React Native, Swift, Kotlin</p>
              <div class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-secondary">
                <span>650 việc làm đang mở</span>
                <span class="material-symbols-outlined text-xs">arrow_forward</span>
              </div>
            </div>
          </a>

          <a class="group p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex items-start gap-4" href="#">
            <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary group-hover:bg-primary group-hover:text-white transition-colors">
              <span class="material-symbols-outlined text-2xl">psychology</span>
            </div>
            <div>
              <h3 class="text-base font-semibold text-primary group-hover:text-secondary transition-colors">AI & Data Science</h3>
              <p class="text-xs text-slate-500 mt-1">Machine Learning, LLMs, NLP, Big Data, PyTorch</p>
              <div class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-secondary">
                <span>420 việc làm đang mở</span>
                <span class="material-symbols-outlined text-xs">arrow_forward</span>
              </div>
            </div>
          </a>

          <a class="group p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex items-start gap-4" href="#">
            <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary group-hover:bg-primary group-hover:text-white transition-colors">
              <span class="material-symbols-outlined text-2xl">cloud_queue</span>
            </div>
            <div>
              <h3 class="text-base font-semibold text-primary group-hover:text-secondary transition-colors">DevOps & Điện toán đám mây</h3>
              <p class="text-xs text-slate-500 mt-1">Kubernetes, Docker, AWS, Azure, Terraform</p>
              <div class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-secondary">
                <span>510 việc làm đang mở</span>
                <span class="material-symbols-outlined text-xs">arrow_forward</span>
              </div>
            </div>
          </a>

          <a class="group p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex items-start gap-4" href="#">
            <div class="w-14 h-14 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 text-secondary group-hover:bg-primary group-hover:text-white transition-colors">
              <span class="material-symbols-outlined text-2xl">bug_report</span>
            </div>
            <div>
              <h3 class="text-base font-semibold text-primary group-hover:text-secondary transition-colors">Kiểm thử phần mềm (QA/QC)</h3>
              <p class="text-xs text-slate-500 mt-1">Manual Testing, Automation, Security Testing</p>
              <div class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-secondary">
                <span>380 việc làm đang mở</span>
                <span class="material-symbols-outlined text-xs">arrow_forward</span>
              </div>
            </div>
          </a>

        </div>
      </div>
    </section>

    <!-- Top Companies Section -->
    <section class="w-full py-16 bg-surface">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
          <div>
            <span class="text-xs font-semibold text-secondary uppercase tracking-wider block mb-1">Môi trường làm việc lý tưởng</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-primary">Top nhà tuyển dụng hàng đầu</h2>
          </div>
          <a class="hidden sm:inline-flex items-center gap-1 text-sm font-semibold text-secondary hover:text-primary transition-colors" href="views/companies/companies.php">
            <span>Xem tất cả 1,800+ công ty</span>
            <span class="material-symbols-outlined text-base">chevron_right</span>
          </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
          
          <a class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center group" href="#">
            <img class="w-16 h-16 rounded-xl object-cover bg-slate-50 border border-slate-100 mb-3" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB1nQU9V3GuMs4Lh_pzfJYvWMHHdBDstN7tDyJGrHPVfN_A6loX1m_HHLwv0zDhl3b-4JDbB6-lhHn91gUIHqHdAGiDp7bdqimImteHgbF_mqw5LoC6XaYz9oneV-KLq8FaOuxDCs9chRJWA5D-YRX5nb6wSrvw76jDRJFsrGqzJvUib0Qqm6CS8pcz5R6c3rZCDbrwV3iQScsVepQggPvosB66dUAoOf_ir5YKMYPc2ogFEdmcepBTRw" alt="FPT Software"/>
            <h4 class="text-sm font-bold text-primary group-hover:text-secondary transition-colors line-clamp-1">FPT Software</h4>
            <span class="text-xs text-slate-500 mt-0.5">142 vị trí</span>
          </a>

          <a class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center group" href="#">
            <img class="w-16 h-16 rounded-xl object-cover bg-slate-50 border border-slate-100 mb-3" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7OAS1C9mYmtSU82xBucsw_wpUNp0k4Y21JyRATKO6qA3xFfqAak0UtxcvQC7x7EOruaVsHe1LTWVP3oWCaWJj-hxIfQSvdL5gFt3U73jT4qlLRSPK29s1oTT32uR3EDXPGWeApAIj4G9MAuT5KhFIxxKQoDFj8bVHKuyjbTtDA35RUos5DGxAF_k_92tqwY8vZYiLadCvG4XtzcL0Yjv_jkS7w1UtPplgBGoQp1JWPAPOiIBnO1xUew" alt="Viettel Solutions"/>
            <h4 class="text-sm font-bold text-primary group-hover:text-secondary transition-colors line-clamp-1">Viettel Solutions</h4>
            <span class="text-xs text-slate-500 mt-0.5">86 vị trí</span>
          </a>

          <a class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center group" href="#">
            <img class="w-16 h-16 rounded-xl object-cover bg-slate-50 border border-slate-100 mb-3" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD68gm4sAVOOmQhWml3dEgIpJGt--N58vvszfbP-1vzi-GAUmryKoAktzKCMpd4QYIBfG5KkYFRR_nSWctH0PkZCyeKTxu0ZRX4uBaJcPSMREyKxr9d3JBdq1EweaMQd9lLWu8RElkBEt1Dw4yoaY0kSBWU5GI82AqeSYBeKFiLxKllg3HtbQquaKzSpeZVH4Vu1wRK8FUcZ-6Kz-I75S-EkZVH0CgdfpYFgn9hhxGQFmnLUhmCks9R0g" alt="VNG Corporation"/>
            <h4 class="text-sm font-bold text-primary group-hover:text-secondary transition-colors line-clamp-1">VNG Corporation</h4>
            <span class="text-xs text-slate-500 mt-0.5">95 vị trí</span>
          </a>

          <a class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center group" href="#">
            <img class="w-16 h-16 rounded-xl object-cover bg-slate-50 border border-slate-100 mb-3" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhl7qaJwQK8X8CIyduyQ2-4YVc6g8chgawbwv5LLg36qpCf3JlTSkaZ6iJ9qfR8J8enFga2VJnZ1yyJujGx56JAidv7ZThYnpTN8lm_6Ju0EJLnIzvC6CG1KxoOg9TH03X3HGTBhtoWFCx1WLnZzTYLrlJWa926g_UkewQvDqulsV0bZG57Iv6A8m-aS4d1NPQbcPAHNQC9UcxLTp1i2WHfCuJ-kbGe3_4SkJr3K8Yz0XouVn1GQ-FKA" alt="MoMo Platform"/>
            <h4 class="text-sm font-bold text-primary group-hover:text-secondary transition-colors line-clamp-1">MoMo Platform</h4>
            <span class="text-xs text-slate-500 mt-0.5">64 vị trí</span>
          </a>

          <a class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center group" href="#">
            <img class="w-16 h-16 rounded-xl object-cover bg-slate-50 border border-slate-100 mb-3" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAIFj21gNZKbf4QtTgeIpQ6T5x7nfwaDiuQzjTYMXeTxDOJd9_P5Cnq76e1wAByOCJm2RW6RopCrqaaWM0xliJqwja4BkRHIgtBd1bFONloT91GIQ4b4laYgJo89VFbZE9d6szZ4LFsk9xz0bBHQEFziTzxOIN6I3CLPc7sn0Wl0oDu-prsBTtsQ5xTCLDKclf-8l_Kbvtqf3ReQgucyqj6WnvbNydXUg5QJIJCzhYC6U4iQMX0CVWp_A" alt="One Mount"/>
            <h4 class="text-sm font-bold text-primary group-hover:text-secondary transition-colors line-clamp-1">One Mount</h4>
            <span class="text-xs text-slate-500 mt-0.5">52 vị trí</span>
          </a>

          <a class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col items-center justify-center group" href="#">
            <img class="w-16 h-16 rounded-xl object-cover bg-slate-50 border border-slate-100 mb-3" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDodjffMNgT5MuNaonJp-IgXar-HY9zW4s3es8Gx7jqUntMEluRN29xKs7qyig6ImMlxRg7EpNloR0FIvS8NN7gZj9cuUZbUbKfOB-BhH9Gdd3oCB8up_ytXjNuL1x2MplgYBAsVjUIujCexCsdsooX_S02nJsqkSmS9l5qYMyG0ZeflkncEbA1_AXRnTwxiq3L7DSkn502b2L3J-2m5bAcKrNm82IIwprtCfTSmls8Tfvd6iOa1c5v9w" alt="NashTech"/>
            <h4 class="text-sm font-bold text-primary group-hover:text-secondary transition-colors line-clamp-1">NashTech</h4>
            <span class="text-xs text-slate-500 mt-0.5">48 vị trí</span>
          </a>

        </div>
      </div>
    </section>

    <!-- Banners Section -->
    <section class="w-full py-16 bg-slate-50/70 border-t border-slate-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          
          <!-- Banner Candidate -->
          <div class="bg-gradient-to-br from-primary to-blue-900 text-white rounded-3xl p-8 sm:p-10 flex flex-col justify-between shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-secondary/30 rounded-full blur-2xl pointer-events-none"></div>
            <div class="relative z-10 mb-8">
              <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white/10 backdrop-blur rounded-full text-xs font-semibold mb-4">
                <span class="material-symbols-outlined text-sm">badge</span>
                <span>Dành cho Ứng viên IT</span>
              </div>
              <h3 class="text-2xl font-bold mb-3">Bạn chưa có CV chuyên nghiệp?</h3>
              <p class="text-sm text-slate-200 max-w-md leading-relaxed">
                Tạo CV chuẩn IT hoàn toàn miễn phí chỉ trong 5 phút. Tối ưu từ khóa công nghệ, vượt qua bộ lọc ATS của các tập đoàn công nghệ lớn.
              </p>
            </div>
            <div class="relative z-10 flex flex-wrap items-center gap-4">
              <a class="h-11 px-6 bg-white hover:bg-slate-100 text-primary font-semibold text-sm rounded-xl flex items-center gap-2 transition shadow-sm" href="views/jobs/creater-cv.php">
                <span class="material-symbols-outlined text-lg">description</span>
                <span>Tạo CV ngay</span>
              </a>
              <span class="text-xs text-slate-300">Hoàn toàn miễn phí • Xuất file PDF nhanh</span>
            </div>
          </div>

          <!-- Banner Employer -->
          <div class="bg-white rounded-3xl p-8 sm:p-10 flex flex-col justify-between shadow-xl border border-slate-100 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-blue-100/50 rounded-full blur-2xl pointer-events-none"></div>
            <div class="relative z-10 mb-8">
              <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-blue-50 text-secondary rounded-full text-xs font-semibold mb-4">
                <span class="material-symbols-outlined text-sm">business_center</span>
                <span>Dành cho Doanh nghiệp & Nhà tuyển dụng</span>
              </div>
              <h3 class="text-2xl font-bold mb-3 text-primary">Tìm kiếm nhân sự IT chất lượng cao?</h3>
              <p class="text-sm text-slate-600 max-w-md leading-relaxed">
                Tiếp cận hơn 100,000+ hồ sơ kỹ sư phần mềm, AI specialist và lập trình viên giàu kinh nghiệm. Đăng tin tuyển dụng và nhận CV ngay hôm nay.
              </p>
            </div>
            <div class="relative z-10 flex flex-wrap items-center gap-4">
              <a class="h-11 px-6 bg-secondary hover:bg-primary text-white font-semibold text-sm rounded-xl flex items-center gap-2 transition shadow-md" href="#">
                <span class="material-symbols-outlined text-lg">add_circle</span>
                <span>Đăng tin tuyển dụng ngay</span>
              </a>
            </div>
          </div>

        </div>
      </div>
    </section>

    <script>
      // Micro-interaction for job category filter tabs
      document.addEventListener('DOMContentLoaded', () => {
        const tabContainer = document.getElementById('job-tabs');
        if (tabContainer) {
          const tabs = tabContainer.querySelectorAll('button');
          tabs.forEach(tab => {
            tab.addEventListener('click', () => {
              tabs.forEach(t => {
                t.className = 'px-4 py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 whitespace-nowrap transition-colors';
              });
              tab.className = 'px-4 py-2 rounded-lg text-sm font-semibold bg-primary text-white whitespace-nowrap shadow-sm';
            });
          });
        }
      });
    </script>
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

</body>
</html>