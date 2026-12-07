<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Tạo CV online miễn phí</title>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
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
            'on-surface-variant': '#444651',
          }
        }
      }
    };
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    @media print {
      body { background: white !important; }
      .no-print, header, footer, #cv-form { display: none !important; }
      #preview-main { display: block !important; max-width: none !important; padding: 0 !important; }
      #cv-preview { min-height: 0 !important; border: 0 !important; box-shadow: none !important; }
    }
  </style>
</head>
<body class="bg-background text-slate-800 antialiased">
  <header class="no-print sticky top-0 z-40 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
      <a href="../../index.php" class="flex shrink-0 items-center gap-2" aria-label="ArchHire - Trang chủ">
        <span class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-lg bg-white"><img src="/images/logo.ico" alt="ArchHire" class="h-full w-full object-contain"/></span>
        <span class="text-lg font-bold tracking-tight text-primary">ArchHire</span>
      </a>
      <nav class="hidden items-center gap-1 md:flex" aria-label="Điều hướng chính">
        <a href="../../index.php" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-primary">Trang chủ</a>
        <a href="jobs.php" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-primary">Việc làm IT</a>
        <a href="../companies/companies.php" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-primary">Công ty</a>
        <a href="creater-cv.php" aria-current="page" class="rounded-lg bg-blue-50 px-3 py-2 text-sm font-semibold text-secondary">Tạo CV</a>
      </nav>
      <div class="flex shrink-0 items-center gap-2">
        <a href="../auth/login.php" class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 hover:text-primary sm:inline-flex">Đăng nhập</a>
        <a href="../auth/register.php" class="inline-flex items-center rounded-lg bg-secondary px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-primary">Đăng ký</a>
      </div>
    </div>
  </header>

  <main id="preview-main" class="mx-auto w-full max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
    <section class="rounded-2xl bg-gradient-to-r from-slate-900 to-blue-900 p-6 text-white shadow-sm sm:p-8">
      <p class="text-xs font-semibold uppercase tracking-wider text-blue-200">Dành cho mọi ứng viên • Không cần đăng nhập</p>
      <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">Tạo CV online miễn phí</h1>
      <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-300">Nhập thông tin, xem trước CV chuẩn IT và in/lưu thành PDF. CV được lưu tạm trên trình duyệt của thiết bị này.</p>
    </section>

    <div id="cv-feedback" class="hidden rounded-lg border px-4 py-3 text-sm" role="status" aria-live="polite"></div>

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_430px]">
      <form id="cv-form" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <section class="border-b border-slate-100 p-5 sm:p-6">
          <div class="mb-5 flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">01</span>
            <div><h2 class="font-bold text-slate-900">Thông tin cá nhân</h2><p class="mt-0.5 text-xs text-slate-500">Thông tin liên hệ hiển thị trên CV.</p></div>
          </div>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label for="cv-name" class="mb-1.5 block text-xs font-semibold text-slate-700">Họ và tên <span class="text-rose-500">*</span></label><input id="cv-name" name="name" required maxlength="100" placeholder="Nguyễn Văn A" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-title" class="mb-1.5 block text-xs font-semibold text-slate-700">Vị trí ứng tuyển <span class="text-rose-500">*</span></label><input id="cv-title" name="title" required maxlength="120" placeholder="Backend Developer" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-email" class="mb-1.5 block text-xs font-semibold text-slate-700">Email <span class="text-rose-500">*</span></label><input id="cv-email" name="email" type="email" required maxlength="150" placeholder="email@example.com" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-phone" class="mb-1.5 block text-xs font-semibold text-slate-700">Số điện thoại</label><input id="cv-phone" name="phone" type="tel" maxlength="30" placeholder="09xxxxxxxx" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div class="sm:col-span-2"><label for="cv-address" class="mb-1.5 block text-xs font-semibold text-slate-700">Địa chỉ</label><input id="cv-address" name="address" maxlength="160" placeholder="Hà Nội, Việt Nam" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
          </div>
        </section>

        <section class="border-b border-slate-100 p-5 sm:p-6">
          <div class="mb-5 flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">02</span><div><h2 class="font-bold text-slate-900">Mục tiêu nghề nghiệp</h2><p class="mt-0.5 text-xs text-slate-500">Nêu định hướng và giá trị bạn có thể đóng góp.</p></div></div>
          <textarea id="cv-objective" name="objective" rows="4" maxlength="1200" placeholder="Mong muốn phát triển chuyên môn, tham gia xây dựng sản phẩm thực tế và đóng góp cho đội ngũ..." class="w-full resize-y rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm leading-6 outline-none focus:border-blue-500 focus:bg-white"></textarea>
        </section>

        <section class="border-b border-slate-100 p-5 sm:p-6">
          <div class="mb-5 flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">03</span><div><h2 class="font-bold text-slate-900">Kinh nghiệm làm việc</h2><p class="mt-0.5 text-xs text-slate-500">Nếu chưa có kinh nghiệm, hãy mô tả dự án cá nhân hoặc đồ án.</p></div></div>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label for="cv-experience-title" class="mb-1.5 block text-xs font-semibold text-slate-700">Vị trí / vai trò</label><input id="cv-experience-title" name="experienceTitle" maxlength="120" placeholder="Web Developer / Thành viên dự án" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-company" class="mb-1.5 block text-xs font-semibold text-slate-700">Công ty / dự án</label><input id="cv-company" name="company" maxlength="120" placeholder="Tên công ty hoặc dự án" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-experience-period" class="mb-1.5 block text-xs font-semibold text-slate-700">Thời gian</label><input id="cv-experience-period" name="experiencePeriod" maxlength="80" placeholder="2024 - 2026" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-experience-location" class="mb-1.5 block text-xs font-semibold text-slate-700">Địa điểm</label><input id="cv-experience-location" name="experienceLocation" maxlength="100" placeholder="Hà Nội / Remote" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div class="sm:col-span-2"><label for="cv-experience-description" class="mb-1.5 block text-xs font-semibold text-slate-700">Mô tả công việc / thành tích</label><textarea id="cv-experience-description" name="experienceDescription" rows="4" maxlength="1600" placeholder="Mô tả nhiệm vụ, công nghệ sử dụng và kết quả đạt được..." class="w-full resize-y rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm leading-6 outline-none focus:border-blue-500 focus:bg-white"></textarea></div>
          </div>
        </section>

        <section class="border-b border-slate-100 p-5 sm:p-6">
          <div class="mb-5 flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">04</span><div><h2 class="font-bold text-slate-900">Học vấn</h2><p class="mt-0.5 text-xs text-slate-500">Trường học, chuyên ngành và thời gian học tập.</p></div></div>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label for="cv-school" class="mb-1.5 block text-xs font-semibold text-slate-700">Trường</label><input id="cv-school" name="school" maxlength="150" placeholder="Tên trường đại học" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-major" class="mb-1.5 block text-xs font-semibold text-slate-700">Chuyên ngành</label><input id="cv-major" name="major" maxlength="120" placeholder="Công nghệ thông tin" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-education-period" class="mb-1.5 block text-xs font-semibold text-slate-700">Thời gian</label><input id="cv-education-period" name="educationPeriod" maxlength="80" placeholder="2022 - 2026" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            <div><label for="cv-education-note" class="mb-1.5 block text-xs font-semibold text-slate-700">Thông tin bổ sung</label><input id="cv-education-note" name="educationNote" maxlength="160" placeholder="GPA, thành tích, hoạt động..." class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
          </div>
        </section>

        <section class="p-5 sm:p-6">
          <div class="mb-5 flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">05</span><div><h2 class="font-bold text-slate-900">Kỹ năng</h2><p class="mt-0.5 text-xs text-slate-500">Phân tách các kỹ năng bằng dấu phẩy.</p></div></div>
          <label for="cv-skills" class="mb-1.5 block text-xs font-semibold text-slate-700">Kỹ năng chuyên môn</label>
          <input id="cv-skills" name="skills" maxlength="500" placeholder="PHP, MySQL, JavaScript, Git..." class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/>
        </section>

        <div class="no-print flex flex-col gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
          <p class="text-[11px] leading-5 text-slate-500">Không cần đăng nhập. CV lưu tạm trên trình duyệt đang sử dụng.</p>
          <div class="flex flex-col-reverse gap-2 sm:flex-row">
            <button id="print-cv" type="button" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-100"><span class="material-symbols-outlined text-[17px]">picture_as_pdf</span>In / lưu PDF</button>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-secondary px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-primary"><span class="material-symbols-outlined text-[17px]">save</span>Lưu CV tạm</button>
          </div>
        </div>
      </form>

      <aside class="xl:sticky xl:top-24">
        <div class="no-print mb-3 flex items-center justify-between">
          <div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Xem trước trực tiếp</p><p class="mt-1 text-[11px] text-slate-500">Thay đổi nội dung trong biểu mẫu để cập nhật CV.</p></div>
          <span class="material-symbols-outlined text-blue-600">visibility</span>
        </div>
        <article id="cv-preview" class="min-h-[620px] border border-slate-200 bg-white p-7 shadow-lg shadow-slate-900/5 sm:p-9">
          <div class="border-b-[3px] border-blue-600 pb-4">
            <h2 id="preview-name" class="break-words text-2xl font-bold uppercase tracking-wide text-slate-900">HỌ VÀ TÊN</h2>
            <p id="preview-title" class="mt-1 text-xs font-bold uppercase tracking-widest text-blue-700">VỊ TRÍ ỨNG TUYỂN</p>
          </div>
          <p id="preview-contact" class="border-b border-slate-100 py-3 text-[10px] leading-5 text-slate-500">Email · Số điện thoại · Địa chỉ</p>
          <section id="preview-objective-section" class="mt-5 hidden"><h3 class="mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-700">Mục tiêu nghề nghiệp</h3><p id="preview-objective" class="whitespace-pre-line text-[11px] leading-5 text-slate-600"></p></section>
          <section id="preview-experience-section" class="mt-5 hidden"><h3 class="mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-700">Kinh nghiệm / Dự án</h3><strong id="preview-experience-title" class="text-xs text-slate-900"></strong><p id="preview-experience-meta" class="mt-1 text-[10px] text-slate-500"></p><p id="preview-experience-description" class="mt-2 whitespace-pre-line text-[10px] leading-5 text-slate-600"></p></section>
          <section id="preview-education-section" class="mt-5 hidden"><h3 class="mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-700">Học vấn</h3><strong id="preview-major" class="text-xs text-slate-900"></strong><p id="preview-education-meta" class="mt-1 text-[10px] text-slate-500"></p><p id="preview-education-note" class="mt-1 text-[10px] text-slate-600"></p></section>
          <section id="preview-skills-section" class="mt-5 hidden"><h3 class="mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-700">Kỹ năng</h3><div id="preview-skills" class="flex flex-wrap gap-1.5"></div></section>
          <div class="no-print mt-8 border-t border-dashed border-slate-200 pt-3 text-center text-[9px] text-slate-400">Bản xem trước • ArchHire CV Builder</div>
        </article>
        <div class="no-print mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4">
          <p class="flex items-center gap-2 text-xs font-bold text-blue-900"><span class="material-symbols-outlined text-[18px]">lightbulb</span>Mẹo làm CV</p>
          <p class="mt-2 text-[11px] leading-5 text-blue-800">Dùng từ khóa đúng với vị trí IT, nêu rõ công nghệ đã sử dụng và ưu tiên thành tích có thể đo lường.</p>
          <a href="jobs.php" class="mt-3 inline-flex items-center gap-1 text-[11px] font-semibold text-blue-700 hover:underline">Tìm việc phù hợp <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
        </div>
      </aside>
    </div>
  </main>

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
      const form = document.getElementById("cv-form");
      const feedback = document.getElementById("cv-feedback");
      const fields = [...form.querySelectorAll("[name]")];
      const storageKey = "archhire-guest-cv";

      function getCvData() {
        return Object.fromEntries(fields.map(field => [field.name, field.value.trim()]));
      }

      function setText(id, value, fallback = "") {
        document.getElementById(id).textContent = value || fallback;
      }

      function renderPreview() {
        const cv = getCvData();
        setText("preview-name", cv.name, "HỌ VÀ TÊN");
        setText("preview-title", cv.title, "VỊ TRÍ ỨNG TUYỂN");
        setText("preview-contact", [cv.email, cv.phone, cv.address].filter(Boolean).join(" · "), "Email · Số điện thoại · Địa chỉ");
        setText("preview-objective", cv.objective);
        document.getElementById("preview-objective-section").classList.toggle("hidden", !cv.objective);

        const hasExperience = Boolean(cv.experienceTitle || cv.company || cv.experiencePeriod || cv.experienceDescription);
        document.getElementById("preview-experience-section").classList.toggle("hidden", !hasExperience);
        setText("preview-experience-title", cv.experienceTitle || cv.company, "Kinh nghiệm / Dự án");
        setText("preview-experience-meta", [cv.company, cv.experiencePeriod, cv.experienceLocation].filter(Boolean).join(" · "));
        setText("preview-experience-description", cv.experienceDescription);

        const hasEducation = Boolean(cv.school || cv.major || cv.educationPeriod || cv.educationNote);
        document.getElementById("preview-education-section").classList.toggle("hidden", !hasEducation);
        setText("preview-major", cv.major || cv.school, "Học vấn");
        setText("preview-education-meta", [cv.school, cv.educationPeriod].filter(Boolean).join(" · "));
        setText("preview-education-note", cv.educationNote);

        const skills = cv.skills.split(",").map(skill => skill.trim()).filter(Boolean);
        const skillsContainer = document.getElementById("preview-skills");
        document.getElementById("preview-skills-section").classList.toggle("hidden", skills.length === 0);
        skillsContainer.replaceChildren(...skills.map(skill => {
          const tag = document.createElement("span");
          tag.className = "rounded-md border border-blue-100 bg-blue-50 px-2 py-1 text-[9px] font-semibold text-blue-700";
          tag.textContent = skill;
          return tag;
        }));
      }

      function showFeedback(message, success) {
        feedback.textContent = message;
        feedback.className = `rounded-lg border px-4 py-3 text-sm ${success ? "border-emerald-200 bg-emerald-50 text-emerald-700" : "border-rose-200 bg-rose-50 text-rose-700"}`;
      }

      try {
        const savedCv = JSON.parse(localStorage.getItem(storageKey) || "null");
        if (savedCv !== null) {
          if (!savedCv || typeof savedCv !== "object" || Array.isArray(savedCv)) {
            throw new Error("Dữ liệu CV khách đã lưu không đúng định dạng.");
          }
          fields.forEach(field => {
            if (typeof savedCv[field.name] === "string") field.value = savedCv[field.name];
          });
        }
      } catch (error) {
        showFeedback(`Không thể tải CV đã lưu: ${error.message}`, false);
      }

      fields.forEach(field => field.addEventListener("input", renderPreview));
      form.addEventListener("submit", event => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        try {
          const cv = getCvData();
          cv.updatedAt = new Date().toISOString();
          localStorage.setItem(storageKey, JSON.stringify(cv));
          showFeedback("Đã lưu CV tạm trên trình duyệt này. Bạn có thể quay lại chỉnh sửa hoặc in/lưu thành PDF.", true);
        } catch (error) {
          showFeedback(`Không thể lưu CV trên trình duyệt: ${error.message}`, false);
        }
      });

      document.getElementById("print-cv").addEventListener("click", () => {
        if (!form.reportValidity()) return;
        renderPreview();
        window.print();
      });

      renderPreview();
    })();
  </script>
</body>
</html>
