<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Tạo CV chuyên nghiệp</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>

  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] },
          colors: { primary: '#00236f', secondary: '#0051d5', background: '#f9f9ff' }
        }
      }
    };
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    @media print {
      body { background: #fff !important; }
      #sidebar-candidate, header, #cv-form, .no-print { display: none !important; }
      #cv-main { display: block !important; margin: 0 !important; padding: 0 !important; max-width: none !important; }
      #cv-preview-wrapper { position: static !important; margin: 0 !important; }
      #cv-preview { min-height: 0 !important; border: 0 !important; box-shadow: none !important; }
    }
  </style>
  <link rel="stylesheet" href="/css/candidate-ui.css"/>
</head>
<body class="candidate-page min-h-screen bg-slate-50 text-slate-800 antialiased">
  <?php include __DIR__ . '/menu.php'; ?>

  <div class="pl-0 md:pl-64 flex min-h-screen min-w-0 flex-1 flex-col">
    <header class="sticky top-0 z-40 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-5 shadow-sm sm:px-8">
      <div class="flex items-center gap-2 text-sm text-slate-500">
        <a href="dashboard.php" class="hover:text-blue-600">Ứng viên</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <a href="my-cv.php" class="hover:text-blue-600">Quản lý CV</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="font-semibold text-slate-900">Tạo CV</span>
      </div>
      <div class="flex items-center gap-3">
        <a href="notifications.php" class="relative rounded-lg p-2 text-slate-500 transition hover:bg-slate-100" aria-label="Thông báo">
          <span class="material-symbols-outlined text-[22px]">notifications</span>
        </a>
        <div class="hidden h-6 w-px bg-slate-200 sm:block"></div>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <main id="cv-main" class="mx-auto w-full max-w-[1500px] flex-1 space-y-6 p-4 sm:p-6 lg:p-8">
      <section class="flex flex-col justify-between gap-4 rounded-2xl bg-gradient-to-r from-slate-900 to-blue-900 p-6 text-white shadow-sm sm:flex-row sm:items-center">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-blue-200">Công cụ ứng viên ArchHire</p>
          <h1 class="mt-1 text-2xl font-bold tracking-tight">Tạo CV chuyên nghiệp</h1>
          <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-300">Điền thông tin kinh nghiệm và kỹ năng, xem trước CV ngay khi chỉnh sửa để chuẩn bị hồ sơ ứng tuyển ngành IT.</p>
        </div>
        <a href="my-cv.php" class="no-print inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20">
          <span class="material-symbols-outlined text-[18px]">folder_open</span>
          Quản lý CV
        </a>
      </section>

      <?php if (session('status') || $errors->any()): ?>
        <div id="cv-feedback" class="rounded-lg border px-4 py-3 text-sm <?= $errors->any() ? 'border-rose-200 bg-rose-50 text-rose-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' ?>" role="status" aria-live="polite">
          <?= e(session('status') ?? $errors->first()) ?>
        </div>
      <?php else: ?>
        <div id="cv-feedback" class="hidden rounded-lg border px-4 py-3 text-sm" role="status" aria-live="polite"></div>
      <?php endif; ?>

      <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_430px]">
        <form id="cv-form" action="<?= e(route('candidate.cv-builder.store')) ?>" method="POST" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <?= csrf_field() ?>
          <section class="border-b border-slate-100 p-5 sm:p-6">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">01</span>
              <div><h2 class="font-bold text-slate-900">Thông tin cá nhân</h2><p class="mt-0.5 text-xs text-slate-500">Thông tin để nhà tuyển dụng liên hệ với bạn.</p></div>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label for="cv-name" class="mb-1.5 block text-xs font-semibold text-slate-700">Họ và tên <span class="text-rose-500">*</span></label>
                <input id="cv-name" name="name" required maxlength="100" value="<?= e(old('name', $cvBuilder['name'] ?? $candidate->full_name)) ?>" placeholder="Nguyễn Văn A" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white"/>
              </div>
              <div>
                <label for="cv-title" class="mb-1.5 block text-xs font-semibold text-slate-700">Vị trí mong muốn <span class="text-rose-500">*</span></label>
                <input id="cv-title" name="title" required maxlength="120" value="<?= e(old('title', $cvBuilder['title'] ?? $candidate->job_title)) ?>" placeholder="Ví dụ: Backend Developer" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white"/>
              </div>
              <div>
                <label for="cv-email" class="mb-1.5 block text-xs font-semibold text-slate-700">Email <span class="text-rose-500">*</span></label>
                <input id="cv-email" name="email" type="email" required maxlength="150" value="<?= e(old('email', $cvBuilder['email'] ?? $user->email)) ?>" placeholder="email@example.com" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white"/>
              </div>
              <div>
                <label for="cv-phone" class="mb-1.5 block text-xs font-semibold text-slate-700">Số điện thoại</label>
                <input id="cv-phone" name="phone" type="tel" maxlength="30" value="<?= e(old('phone', $cvBuilder['phone'] ?? $candidate->phone)) ?>" placeholder="09xxxxxxxx" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white"/>
              </div>
              <div class="sm:col-span-2">
                <label for="cv-address" class="mb-1.5 block text-xs font-semibold text-slate-700">Địa chỉ</label>
                <input id="cv-address" name="address" maxlength="160" value="<?= e(old('address', $cvBuilder['address'] ?? $candidate->address)) ?>" placeholder="Hà Nội, Việt Nam" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:bg-white"/>
              </div>
            </div>
          </section>

          <section class="border-b border-slate-100 p-5 sm:p-6">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">02</span>
              <div><h2 class="font-bold text-slate-900">Mục tiêu nghề nghiệp</h2><p class="mt-0.5 text-xs text-slate-500">Nêu định hướng và giá trị bạn có thể đóng góp.</p></div>
            </div>
            <textarea id="cv-objective" name="objective" rows="4" maxlength="1200" placeholder="Mong muốn phát triển chuyên môn, tham gia xây dựng sản phẩm thực tế và đóng góp cho đội ngũ..." class="w-full resize-y rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm leading-6 outline-none transition focus:border-blue-500 focus:bg-white"><?= e(old('objective', $cvBuilder['objective'] ?? $candidate->bio)) ?></textarea>
          </section>

          <section class="border-b border-slate-100 p-5 sm:p-6">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">03</span>
              <div><h2 class="font-bold text-slate-900">Kinh nghiệm làm việc</h2><p class="mt-0.5 text-xs text-slate-500">Nêu vai trò, thời gian và trách nhiệm/thành tích chính.</p></div>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div><label for="cv-experience-title" class="mb-1.5 block text-xs font-semibold text-slate-700">Vị trí</label><input id="cv-experience-title" name="experienceTitle" maxlength="120" placeholder="Web Developer" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
              <div><label for="cv-company" class="mb-1.5 block text-xs font-semibold text-slate-700">Công ty</label><input id="cv-company" name="company" maxlength="120" placeholder="Tên công ty" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
              <div><label for="cv-experience-period" class="mb-1.5 block text-xs font-semibold text-slate-700">Thời gian</label><input id="cv-experience-period" name="experiencePeriod" maxlength="80" placeholder="2024 - 2026" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
              <div><label for="cv-experience-location" class="mb-1.5 block text-xs font-semibold text-slate-700">Địa điểm</label><input id="cv-experience-location" name="experienceLocation" maxlength="100" placeholder="Hà Nội / Remote" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
              <div class="sm:col-span-2"><label for="cv-experience-description" class="mb-1.5 block text-xs font-semibold text-slate-700">Mô tả công việc và thành tích</label><textarea id="cv-experience-description" name="experienceDescription" rows="4" maxlength="1600" placeholder="Mô tả nhiệm vụ, công nghệ sử dụng và kết quả đạt được..." class="w-full resize-y rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm leading-6 outline-none focus:border-blue-500 focus:bg-white"></textarea></div>
            </div>
          </section>

          <section class="border-b border-slate-100 p-5 sm:p-6">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">04</span>
              <div><h2 class="font-bold text-slate-900">Học vấn</h2><p class="mt-0.5 text-xs text-slate-500">Thông tin về trường học và chuyên ngành.</p></div>
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div><label for="cv-school" class="mb-1.5 block text-xs font-semibold text-slate-700">Trường</label><input id="cv-school" name="school" maxlength="150" placeholder="Tên trường đại học" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
              <div><label for="cv-major" class="mb-1.5 block text-xs font-semibold text-slate-700">Chuyên ngành</label><input id="cv-major" name="major" maxlength="120" placeholder="Công nghệ thông tin" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
              <div><label for="cv-education-period" class="mb-1.5 block text-xs font-semibold text-slate-700">Thời gian</label><input id="cv-education-period" name="educationPeriod" maxlength="80" placeholder="2022 - 2026" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
              <div><label for="cv-education-note" class="mb-1.5 block text-xs font-semibold text-slate-700">Thông tin bổ sung</label><input id="cv-education-note" name="educationNote" maxlength="160" placeholder="GPA, thành tích, hoạt động..." class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/></div>
            </div>
          </section>

          <section class="p-5 sm:p-6">
            <div class="mb-5 flex items-center gap-3">
              <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold text-blue-700">05</span>
              <div><h2 class="font-bold text-slate-900">Kỹ năng</h2><p class="mt-0.5 text-xs text-slate-500">Phân tách kỹ năng bằng dấu phẩy.</p></div>
            </div>
            <label for="cv-skills" class="mb-1.5 block text-xs font-semibold text-slate-700">Kỹ năng chuyên môn</label>
            <input id="cv-skills" name="skills" maxlength="500" placeholder="PHP, MySQL, JavaScript, Git..." class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/>
          </section>

          <div class="no-print flex flex-col gap-3 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="text-[11px] leading-5 text-slate-500">CV được lưu tạm trong trình duyệt này. Chọn “In / lưu PDF” để xuất file PDF.</p>
            <div class="flex flex-col-reverse gap-2 sm:flex-row">
              <button id="print-cv" type="button" class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                <span class="material-symbols-outlined text-[17px]">picture_as_pdf</span>In / lưu PDF
              </button>
              <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-secondary px-5 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-primary">
                <span class="material-symbols-outlined text-[17px]">save</span>Lưu CV
              </button>
            </div>
          </div>
        </form>

        <aside id="cv-preview-wrapper" class="xl:sticky xl:top-24">
          <div class="no-print mb-3 flex items-center justify-between">
            <div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Xem trước trực tiếp</p><p class="mt-1 text-[11px] text-slate-500">Nội dung thay đổi theo thông tin bạn nhập.</p></div>
            <span class="material-symbols-outlined text-blue-600">visibility</span>
          </div>
          <article id="cv-preview" class="min-h-[620px] border border-slate-200 bg-white p-7 shadow-lg shadow-slate-900/5 sm:p-9">
            <div class="border-b-[3px] border-blue-600 pb-4">
              <h2 id="preview-name" class="break-words text-2xl font-bold uppercase tracking-wide text-slate-900">Đỗ Thị Thu Huyền</h2>
              <p id="preview-title" class="mt-1 text-xs font-bold uppercase tracking-widest text-blue-700">Backend Developer</p>
            </div>
            <p id="preview-contact" class="border-b border-slate-100 py-3 text-[10px] leading-5 text-slate-500">dohuyen09112005@gmail.com · 0987654321</p>
            <section id="preview-objective-section" class="mt-5">
              <h3 class="mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-700">Mục tiêu nghề nghiệp</h3>
              <p id="preview-objective" class="whitespace-pre-line text-[11px] leading-5 text-slate-600">Mong muốn phát triển chuyên môn, tham gia xây dựng sản phẩm công nghệ thực tế và đóng góp cho đội ngũ.</p>
            </section>
            <section id="preview-experience-section" class="mt-5 hidden">
              <h3 class="mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-700">Kinh nghiệm làm việc</h3>
              <strong id="preview-experience-title" class="text-xs text-slate-900"></strong>
              <p id="preview-experience-meta" class="mt-1 text-[10px] text-slate-500"></p>
              <p id="preview-experience-description" class="mt-2 whitespace-pre-line text-[10px] leading-5 text-slate-600"></p>
            </section>
            <section id="preview-education-section" class="mt-5 hidden">
              <h3 class="mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-700">Học vấn</h3>
              <strong id="preview-major" class="text-xs text-slate-900"></strong>
              <p id="preview-education-meta" class="mt-1 text-[10px] text-slate-500"></p>
              <p id="preview-education-note" class="mt-1 text-[10px] text-slate-600"></p>
            </section>
            <section id="preview-skills-section" class="mt-5 hidden">
              <h3 class="mb-2 text-[10px] font-bold uppercase tracking-widest text-blue-700">Kỹ năng</h3>
              <div id="preview-skills" class="flex flex-wrap gap-1.5"></div>
            </section>
            <div class="no-print mt-8 border-t border-dashed border-slate-200 pt-3 text-center text-[9px] text-slate-400">Bản xem trước • ArchHire CV Builder</div>
          </article>
          <a href="my-cv.php" class="no-print mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-blue-100 bg-blue-50 px-4 py-2.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">
            <span class="material-symbols-outlined text-[17px]">folder_open</span>
            Đi tới Quản lý CV
          </a>
        </aside>
      </div>
    </main>
  </div>

  <script>
    (() => {
      const form = document.getElementById("cv-form");
      const feedback = document.getElementById("cv-feedback");
      const storageKey = "archhire-created-cv";
      const fields = [...form.querySelectorAll("[name]")];

      function getCvData() {
        return Object.fromEntries(fields.map(field => [field.name, field.value.trim()]));
      }

      function setText(id, value, fallback = "") {
        document.getElementById(id).textContent = value || fallback;
      }

      function renderPreview() {
        const cv = getCvData();
        setText("preview-name", cv.name, "Họ và tên");
        setText("preview-title", cv.title, "Vị trí mong muốn");
        const contact = [cv.email, cv.phone, cv.address].filter(Boolean).join(" · ");
        setText("preview-contact", contact, "Email · Số điện thoại · Địa chỉ");
        setText("preview-objective", cv.objective, "Thêm mục tiêu nghề nghiệp để giới thiệu định hướng của bạn.");
        document.getElementById("preview-objective-section").classList.toggle("hidden", !cv.objective);

        const hasExperience = Boolean(cv.experienceTitle || cv.company || cv.experiencePeriod || cv.experienceDescription);
        document.getElementById("preview-experience-section").classList.toggle("hidden", !hasExperience);
        setText("preview-experience-title", cv.experienceTitle || cv.company, "Kinh nghiệm làm việc");
        setText("preview-experience-meta", [cv.company, cv.experiencePeriod, cv.experienceLocation].filter(Boolean).join(" · "));
        setText("preview-experience-description", cv.experienceDescription);

        const hasEducation = Boolean(cv.school || cv.major || cv.educationPeriod || cv.educationNote);
        document.getElementById("preview-education-section").classList.toggle("hidden", !hasEducation);
        setText("preview-major", cv.major || cv.school, "Học vấn");
        setText("preview-education-meta", [cv.school, cv.educationPeriod].filter(Boolean).join(" · "));
        setText("preview-education-note", cv.educationNote);

        const skills = cv.skills.split(",").map(skill => skill.trim()).filter(Boolean);
        const skillsSection = document.getElementById("preview-skills-section");
        const skillsContainer = document.getElementById("preview-skills");
        skillsSection.classList.toggle("hidden", skills.length === 0);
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
        const savedCv = <?= json_encode($cvBuilder, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        if (savedCv !== null) {
          if (!savedCv || typeof savedCv !== "object" || Array.isArray(savedCv)) {
            throw new Error("Dữ liệu CV đã lưu không đúng định dạng.");
          }
          fields.forEach(field => {
            if (typeof savedCv[field.name] === "string") field.value = savedCv[field.name];
          });
        }
      } catch (error) {
        showFeedback(`Không thể tải CV đã lưu: ${error.message}`, false);
      }

      fields.forEach(field => field.addEventListener("input", renderPreview));
      document.getElementById("print-cv").addEventListener("click", () => {
        renderPreview();
        window.print();
      });

      renderPreview();
    })();
  </script>
</body>
</html>
