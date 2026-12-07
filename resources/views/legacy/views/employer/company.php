<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Quản lý Công ty & Xác minh</title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Be Vietnam Pro', 'sans-serif'] },
          colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#2563eb', 600: '#1d4ed8', 700: '#1e40af', 900: '#0f172a' } }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Be Vietnam Pro', sans-serif; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

  <!-- SIDEBAR NHÀ TUYỂN DỤNG -->
  <?php include __DIR__ . '/menu.php'; ?>

  <!-- MAIN CONTENT AREA -->
  <div class="pl-64 flex-1 flex flex-col min-w-0">
    
    <!-- TOP HEADER -->
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <span>Nhà tuyển dụng</span>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Quản lý hồ sơ công ty</span>
      </div>

      <div class="flex items-center gap-3">
        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
        <span class="material-symbols-outlined text-[15px]">verified</span> <?= e($company->verification_status === 'verified' ? 'Đã xác minh GPKD' : 'Chưa xác minh') ?>
        </span>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="p-8 space-y-6 max-w-5xl mx-auto w-full">
      
      <!-- TIÊU ĐỀ TRANG -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Thông tin Doanh nghiệp & Hồ sơ Pháp lý</h1>
          <p class="text-xs text-slate-500 mt-1">Cập nhật thương hiệu tuyển dụng và tài liệu xác minh GPKD để gia tăng uy tín đối với ứng viên.</p>
        </div>
      </div>

      <!-- STATUS BANNER -->
      <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 flex items-start gap-3 text-xs text-blue-900">
        <span class="material-symbols-outlined text-blue-600 text-[22px] shrink-0">verified_user</span>
        <div>
          <h4 class="font-bold text-sm text-blue-900"><?= e($company->verification_status === 'verified' ? 'Doanh nghiệp đã được xác thực chính thức' : 'Hồ sơ xác minh doanh nghiệp') ?></h4>
          <p class="mt-0.5 text-blue-700">Mã số thuế <strong><?= e($company->tax_id ?: 'chưa cung cấp') ?></strong> · Trạng thái: <?= e($company->verification_status) ?><?= $company->verification_feedback ? ' · '.e($company->verification_feedback) : '' ?></p>
        </div>
      </div>

      <!-- FORM CẬP NHẬT THÔNG TIN CÔNG TY (UC11) -->
      <form action="<?= e(route('employer.company.update')) ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
        <?= csrf_field() ?><?= method_field('PUT') ?>
        
        <!-- THÔNG TIN CHUNG -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
          <h3 class="font-bold text-base text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600 text-[20px]">store</span>
            1. Thông tin chung về Doanh nghiệp
          </h3>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="sm:col-span-2">
              <label class="block font-semibold text-slate-700 mb-2">Logo doanh nghiệp</label>
              <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-center overflow-hidden">
                  <img id="company-logo-preview" src="<?= e($company->logo ? (str_starts_with($company->logo, '/uploads/') ? $company->logo : \Illuminate\Support\Facades\Storage::disk('public')->url($company->logo)) : '/images/logo.ico') ?>" alt="Logo doanh nghiệp" class="w-full h-full object-contain"/>
                </div>
                <div>
                  <input id="company-logo" type="file" name="logo" accept="image/jpeg,image/png,image/gif" class="block w-full max-w-xs text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-700"/>
                  <p class="mt-1 text-[11px] text-slate-500">JPG, PNG hoặc GIF; tối đa 2MB.</p>
                </div>
              </div>
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold text-slate-700 mb-1">Tên công ty <span class="text-rose-500">*</span></label>
              <input type="text" name="name" required maxlength="255" value="<?= e(old('name', $company->name)) ?>" class="w-full border border-slate-300 rounded-lg p-2.5 text-xs outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Email liên hệ tuyển dụng <span class="text-rose-500">*</span></label>
              <input type="email" name="email" required maxlength="255" value="<?= e(old('email', $company->email)) ?>" class="w-full border border-slate-300 rounded-lg p-2.5 text-xs outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Số điện thoại hotline <span class="text-rose-500">*</span></label>
              <input type="text" name="phone" required maxlength="40" value="<?= e(old('phone', $company->phone)) ?>" class="w-full border border-slate-300 rounded-lg p-2.5 text-xs outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Website doanh nghiệp</label>
              <input type="url" name="website" maxlength="255" value="<?= e(old('website', $company->website)) ?>" class="w-full border border-slate-300 rounded-lg p-2.5 text-xs outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Địa chỉ trụ sở chính <span class="text-rose-500">*</span></label>
              <input type="text" name="address" required maxlength="255" value="<?= e(old('address', $company->address)) ?>" class="w-full border border-slate-300 rounded-lg p-2.5 text-xs outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
            </div>

            <div class="sm:col-span-2">
              <label class="block font-semibold text-slate-700 mb-1">Mô tả / Giới thiệu công ty <span class="text-rose-500">*</span></label>
              <textarea name="description" rows="4" required maxlength="5000" class="w-full border border-slate-300 rounded-lg p-3 text-xs outline-none focus:border-blue-500 bg-slate-50 focus:bg-white leading-relaxed"><?= e(old('description', $company->description)) ?></textarea>
            </div>
          </div>
        </div>

        <!-- HỒ SƠ PHÁP LÝ & TÀI LIỆU XÁC MINH -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
          <h3 class="font-bold text-base text-slate-900 pb-2 border-b border-slate-100 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600 text-[20px]">badge</span>
            2. Thông tin xác minh & Giấy phép Kinh doanh (GPKD)
          </h3>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
              <label class="block font-semibold text-slate-700 mb-1">Mã số thuế / Mã số ĐKKD <span class="text-rose-500">*</span></label>
              <input type="text" name="tax_id" required maxlength="32" value="<?= e(old('tax_id', $company->tax_id)) ?>" class="w-full border border-slate-300 rounded-lg p-2.5 text-xs outline-none focus:border-blue-500 font-mono bg-slate-50 focus:bg-white"/>
            </div>

            <div>
              <label class="block font-semibold text-slate-700 mb-1">Tải lên Giấy phép kinh doanh (PDF/Scan)</label>
              <input type="file" name="business_license" accept=".pdf,.png,.jpg,.jpeg" class="w-full border border-slate-300 rounded-lg p-2 text-xs bg-slate-50 cursor-pointer"/>
            </div>
          </div>

          <?php if ($company->business_license_path): ?><div class="p-3 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-between text-xs text-slate-600">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-red-500 text-[20px]">picture_as_pdf</span>
              <span class="font-semibold text-slate-800"><?= e(basename($company->business_license_path)) ?></span>
            </div>
            <a href="<?= e(\Illuminate\Support\Facades\Storage::disk('public')->url($company->business_license_path)) ?>" target="_blank" rel="noopener" class="text-blue-600 font-semibold hover:underline">Xem file</a>
          </div><?php endif; ?>
        </div>

        <!-- SUBMIT -->
        <div class="flex items-center justify-end gap-3 pt-2">
          <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 text-white font-semibold text-xs hover:bg-blue-700 shadow-sm transition-all">
            Lưu thay đổi hồ sơ công ty
          </button>
        </div>
      </form>

    </main>
  </div>

  <script>
    document.getElementById('company-logo')?.addEventListener('change', event => {
      const file = event.target.files?.[0];
      if (!file) return;
      const preview = document.getElementById('company-logo-preview');
      if (preview) preview.src = URL.createObjectURL(file);
    });
  </script>
</body>
</html>