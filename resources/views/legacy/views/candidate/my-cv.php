<?php
$cityLabels = ['hn' => 'Hà Nội', 'hcm' => 'TP. Hồ Chí Minh', 'dn' => 'Đà Nẵng', 'other' => 'Khu vực khác'];
$candidateLocation = $candidate->address ?: ($cityLabels[$candidate->city] ?? $candidate->city ?: 'Chưa cập nhật');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire IT - Hồ Sơ Cá Nhân & Quản Lý CV</title>

  <!-- Google Fonts & Material Symbols -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>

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
    .tab-active {
      border-bottom: 2px solid #0051d5;
      color: #0051d5;
      font-weight: 600;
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
        <span class="text-primary font-semibold">Hồ sơ cá nhân & Quản lý CV</span>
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

      <!-- PROFILE BANNER & HERO CARD -->
      <section class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm relative overflow-hidden">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
          
          <!-- Avatar & Primary Info -->
          <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
            <div class="relative group">
              <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-primary-container to-primary text-white font-bold text-2xl flex items-center justify-center shadow-md border-2 border-white">
                <?= e(\Illuminate\Support\Str::substr($candidate->full_name, 0, 2)) ?>
              </div>
            </div>

            <div>
              <div class="flex items-center gap-2 flex-wrap">
                <h1 class="text-xl font-bold text-primary tracking-tight"><?= e($candidate->full_name) ?></h1>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Hồ sơ ứng viên
                </span>
              </div>
              <p class="text-sm font-medium text-on-surface-variant mt-1"><?= e($candidate->job_title ?: 'Ứng viên') ?></p>
              
              <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-3 text-xs text-on-surface-variant">
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-outline">mail</span> <?= e($user->email) ?></span>
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-outline">call</span> <?= e($candidate->phone ?: 'Chưa cập nhật') ?></span>
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-outline">location_on</span> <?= e($candidateLocation) ?></span>
              </div>
            </div>
          </div>

          <!-- Profile Strength Widget -->
          <div class="w-full md:w-72 p-4 rounded-xl bg-surface-container-low border border-outline-variant/30 flex flex-col justify-between shrink-0">
            <div class="flex items-center justify-between mb-2">
              <span class="text-xs font-bold text-primary">Độ hoàn thiện hồ sơ</span>
              <span class="text-xs font-bold text-secondary"><?= $profileCompletion ?>%</span>
            </div>
            <div class="h-2.5 w-full bg-surface-container rounded-full overflow-hidden mb-3">
              <div class="h-full bg-secondary rounded-full" style="width: <?= $profileCompletion ?>%"></div>
            </div>
            <p class="text-[11px] text-on-surface-variant leading-relaxed">Cập nhật đầy đủ hồ sơ và CV để nhà tuyển dụng hiểu rõ năng lực của bạn.</p>
          </div>

        </div>
      </section>

      <!-- MAIN LAYOUT: LEFT CONTENT TABS + RIGHT CV SIDEBAR -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- ================= LEFT COLUMN: DETAILED SECTIONS ================= -->
        <div class="lg:col-span-8 space-y-6">

          <!-- TAB CONTENT: GIỚI THIỆU BẢN THÂN -->
          <section class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <h2 class="text-base font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-secondary">person_outline</span>
                Mục tiêu nghề nghiệp & Giới thiệu
              </h2>
              <a href="create-cv.php" class="text-xs font-semibold text-secondary hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">edit</span> Chỉnh sửa
              </a>
            </div>
            <p class="whitespace-pre-line text-xs leading-relaxed text-on-surface-variant"><?= e($cvBuilder['objective'] ?? $candidate->bio ?? 'Bạn chưa bổ sung mục tiêu nghề nghiệp.') ?></p>
          </section>

          <!-- TAB CONTENT: KINH NGHIỆM LÀM VIỆC -->
          <section class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <h2 class="text-base font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-secondary">work_outline</span>
                Kinh nghiệm làm việc
              </h2>
              <a href="create-cv.php" class="text-xs font-semibold text-secondary hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">add_circle</span> Thêm kinh nghiệm
              </a>
            </div>

            <div class="space-y-6">
              <?php if (filled($cvBuilder['experienceTitle'] ?? null) || filled($cvBuilder['company'] ?? null)): ?>
                <div class="relative pl-6 border-l-2 border-secondary-fixed space-y-1">
                  <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-secondary border-2 border-white"></div>
                  <div class="flex items-center justify-between flex-wrap gap-2">
                    <h3 class="text-sm font-bold text-on-surface"><?= e($cvBuilder['experienceTitle'] ?? 'Kinh nghiệm') ?></h3>
                    <span class="text-[11px] font-semibold text-secondary px-2 py-0.5 rounded-full bg-surface-container"><?= e($cvBuilder['experiencePeriod'] ?? '') ?></span>
                  </div>
                  <p class="text-xs font-semibold text-primary"><?= e($cvBuilder['company'] ?? '') ?></p>
                  <p class="whitespace-pre-line text-xs text-on-surface-variant leading-relaxed pt-1"><?= e($cvBuilder['experienceDescription'] ?? '') ?></p>
                </div>
              <?php else: ?>
                <p class="text-xs text-on-surface-variant">Bạn chưa bổ sung kinh nghiệm. <a href="create-cv.php" class="font-semibold text-secondary hover:underline">Cập nhật trong CV builder</a>.</p>
              <?php endif; ?>
            </div>
          </section>

          <!-- TAB CONTENT: HỌC VẤN & CHỨNG CHỈ -->
          <section class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <h2 class="text-base font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-secondary">school</span>
                Học vấn & Bằng cấp
              </h2>
              <a href="create-cv.php" class="text-xs font-semibold text-secondary hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">add_circle</span> Thêm học vấn
              </a>
            </div>

            <?php if (filled($cvBuilder['school'] ?? null) || filled($cvBuilder['major'] ?? null)): ?>
              <div><h3 class="text-sm font-bold text-on-surface"><?= e($cvBuilder['major'] ?? 'Học vấn') ?></h3><p class="text-xs text-primary font-medium mt-0.5"><?= e($cvBuilder['school'] ?? '') ?></p><p class="text-[11px] text-on-surface-variant mt-1"><?= e($cvBuilder['educationPeriod'] ?? '') ?> · <?= e($cvBuilder['educationNote'] ?? '') ?></p></div>
            <?php else: ?>
              <p class="text-xs text-on-surface-variant">Bạn chưa bổ sung thông tin học vấn. <a href="create-cv.php" class="font-semibold text-secondary hover:underline">Cập nhật trong CV builder</a>.</p>
            <?php endif; ?>
          </section>

          <!-- TAB CONTENT: KỸ NĂNG CHUYÊN MÔN -->
          <section class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <h2 class="text-base font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-secondary">code</span>
                Kỹ năng chuyên môn Tech
              </h2>
              <a href="create-cv.php" class="text-xs font-semibold text-secondary hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">edit</span> Chỉnh sửa
              </a>
            </div>

            <?php $skills = array_filter(array_map('trim', explode(',', $cvBuilder['skills'] ?? ''))); ?>
            <?php if ($skills): ?>
              <div class="flex flex-wrap gap-2">
                <?php foreach ($skills as $skill): ?><span class="rounded-lg border border-primary/10 bg-surface-container px-3 py-1 text-xs font-semibold text-primary"><?= e($skill) ?></span><?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="text-xs text-on-surface-variant">Bạn chưa thêm kỹ năng. <a href="create-cv.php" class="font-semibold text-secondary hover:underline">Cập nhật trong CV builder</a>.</p>
            <?php endif; ?>
          </section>

        </div>

        <!-- ================= RIGHT COLUMN: CV MANAGEMENT SIDEBAR ================= -->
        <div class="lg:col-span-4 space-y-6">

          <!-- MANAGE UPLOADED CVS PANEL -->
          <section class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <h2 class="text-base font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-secondary">folder_shared</span>
                Danh sách CV đã tải lên
              </h2>
            </div>

            <!-- Upload CV Zone -->
            <form id="cv-upload-form" action="<?= e(route('candidate.cvs.store')) ?>" method="POST" enctype="multipart/form-data" class="border-2 border-dashed border-secondary/40 rounded-xl p-5 text-center bg-surface-container-low/60 hover:bg-surface-container transition-all">
              <?= csrf_field() ?>
              <span class="material-symbols-outlined text-[36px] text-secondary mb-1">cloud_upload</span>
              <p class="text-xs font-bold text-primary">Tải lên CV mới của bạn</p>
              <p class="text-[11px] text-on-surface-variant mt-0.5">Hỗ trợ PDF, DOC, DOCX (tối đa 5MB)</p>
              <input type="file" name="cv" id="cv-file-input" class="mt-2 block w-full text-xs" accept=".pdf,.doc,.docx" required/>
              <button type="submit" class="mt-3 rounded-lg bg-secondary px-4 py-2 text-xs font-semibold text-white hover:bg-primary">Tải CV lên</button>
            </form>

            <!-- CV List -->
            <div class="space-y-3 pt-2" id="cv-list">
              <?php if ($cvs->isEmpty()): ?>
                <p class="rounded-lg bg-surface-container-low p-4 text-xs text-on-surface-variant">Bạn chưa tải lên hoặc tạo CV nào.</p>
              <?php endif; ?>
              <?php foreach ($cvs as $cv): ?>
                <article class="rounded-xl border <?= $cv->is_default ? 'border-2 border-secondary bg-blue-50/40' : 'border-outline-variant/30 bg-white' ?> p-3.5">
                  <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                      <p class="truncate text-xs font-bold text-on-surface"><?= e($cv->file_name) ?></p>
                      <p class="mt-1 text-[10px] text-on-surface-variant">
                        <?= $cv->file_type === 'archhire-builder' ? 'CV tạo bằng ArchHire' : number_format(($cv->file_size ?? 0) / 1024, 0).' KB' ?>
                        · <?= e(\Illuminate\Support\Carbon::parse($cv->updated_at)->format('d/m/Y')) ?>
                      </p>
                    </div>
                    <?php if ($cv->is_default): ?>
                      <span class="shrink-0 rounded bg-secondary px-2 py-0.5 text-[10px] font-bold text-white">CV chính</span>
                    <?php endif; ?>
                  </div>
                  <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-outline-variant/20 pt-2">
                    <div class="flex gap-3">
                      <?php if ($cv->file_type === 'archhire-builder'): ?>
                        <a href="/views/candidate/create-cv.php" class="text-[11px] font-semibold text-secondary hover:underline">Mở / chỉnh sửa</a>
                      <?php else: ?>
                        <a href="<?= e(route('candidate.cvs.download', $cv->id)) ?>" class="text-[11px] font-semibold text-secondary hover:underline">Tải xuống</a>
                      <?php endif; ?>
                      <?php if (! $cv->is_default): ?>
                        <form action="<?= e(route('candidate.cvs.default', $cv->id)) ?>" method="POST">
                          <?= csrf_field() ?>
                          <?= method_field('PUT') ?>
                          <button class="text-[11px] font-semibold text-secondary hover:underline">Đặt làm CV chính</button>
                        </form>
                      <?php endif; ?>
                    </div>
                    <form action="<?= e(route('candidate.cvs.destroy', $cv->id)) ?>" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa CV này?')">
                      <?= csrf_field() ?>
                      <?= method_field('DELETE') ?>
                      <button class="text-[11px] font-semibold text-error hover:underline" title="Xóa CV">Xóa</button>
                    </form>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </section>

          <!-- JOB SEARCH PREFERENCES -->
          <section class="bg-surface-container-lowest rounded-2xl p-6 border border-outline-variant/30 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
              <h2 class="text-base font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-secondary">tune</span>
                Nhu cầu công việc
              </h2>
            </div>

            <div class="space-y-3 text-xs">
              <div class="flex justify-between">
                <span class="text-on-surface-variant">Địa điểm làm việc:</span>
                <span class="font-semibold text-on-surface"><?= e($candidateLocation) ?></span>
              </div>
              <div class="flex justify-between">
                <span class="text-on-surface-variant">Cấp bậc mong muốn:</span>
                <span class="font-semibold text-on-surface"><?= e($candidate->job_title ?: 'Chưa cập nhật') ?></span>
              </div>
            </div>
          </section>

        </div>

      </div>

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
      // Header notification button
      document.getElementById('notifications-button')?.addEventListener('click', () => {
        window.location.href = 'notifications.php';
      });
    })();
  </script>
</body>
</html>