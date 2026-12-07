<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Quản lý Phỏng vấn </title>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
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
        <span class="text-slate-900 font-semibold">Quản lý lịch phỏng vấn</span>
      </div>
      <div class="flex items-center gap-3">
      <button type="button" onclick="openModal('interview-modal')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition-all shadow-sm">
        <span class="material-symbols-outlined text-[18px]">event</span>
        <span>Lập lịch phỏng vấn mới</span>
      </button>
      <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <!-- MAIN BODY -->
    <main class="space-y-6">
      
      <!-- LỊCH PHỎNG VẤN SẮP DỄN RA -->
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden space-y-4 p-6">
        <h2 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-600">event_available</span>
          Danh sách Lịch Phỏng Vấn đã tạo
        </h2>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-sm">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold text-xs uppercase tracking-wider">
                <th class="py-3 px-3">Ứng viên & Vị trí</th>
                <th class="py-3 px-3">Thời gian phỏng vấn</th>
                <th class="py-3 px-3">Hình thức & Địa điểm / Link</th>
                <th class="py-3 px-3">Kết quả phỏng vấn</th>
                <th class="py-3 px-4 text-right">Thao tác</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700 text-xs">
              <?php foreach ($interviews as $interview): ?>
                <tr class="hover:bg-slate-50 transition-colors">
                  <td class="py-3.5 px-3"><a href="<?= e(route('employer.page', ['page' => 'application-detail', 'id' => $interview->application_id])) ?>" class="font-bold text-slate-900 hover:text-blue-700"><?= e($interview->applicant_name ?: $interview->full_name) ?></a><span class="block text-[11px] text-slate-400">Vị trí: <?= e($interview->job_title) ?></span></td>
                  <td class="py-3.5 px-3 font-semibold text-slate-800"><?= e(\Illuminate\Support\Carbon::parse($interview->scheduled_at)->format('d/m/Y H:i')) ?></td>
                  <td class="py-3.5 px-3"><span class="px-2 py-0.5 rounded font-bold bg-blue-50 text-blue-700 border border-blue-200 text-[10px]"><?= e($interview->type) ?></span><?php if ($interview->meeting_url): ?><a href="<?= e($interview->meeting_url) ?>" target="_blank" rel="noopener" class="block text-blue-600 hover:underline mt-0.5 font-mono text-[11px]"><?= e($interview->meeting_url) ?></a><?php else: ?><span class="block mt-1"><?= e($interview->location) ?></span><?php endif; ?></td>
                  <td class="py-3.5 px-3"><span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $interview->status === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' ?>"><?= $interview->status === 'completed' ? 'Đã có kết quả' : 'Chờ phỏng vấn' ?></span></td>
                  <td class="py-3.5 px-4 text-right"><?php if ($interview->status === 'scheduled' && $interview->application_status === 'interview'): ?><form action="<?= e(route('employer.interviews.result', $interview->id)) ?>" method="POST" class="inline-flex items-center gap-2"><?= csrf_field() ?><?= method_field('PATCH') ?><select name="status" aria-label="Kết quả phỏng vấn" required class="rounded border border-slate-300 bg-white px-2 py-1 text-xs"><option value="accepted">Trúng tuyển</option><option value="rejected">Từ chối</option></select><button type="submit" class="rounded bg-blue-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Lưu kết quả</button></form><?php else: ?><a href="<?= e(route('employer.page', ['page' => 'application-detail', 'id' => $interview->application_id])) ?>" class="text-blue-600 hover:underline">Xem hồ sơ</a><?php endif; ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if ($interviews->isEmpty()): ?><tr><td colspan="5" class="px-4 py-10 text-center text-sm text-slate-500">Chưa có lịch phỏng vấn nào.</td></tr><?php endif; ?>
              <?php if (false): ?>
              <!-- Item 1 -->
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="py-3.5 px-3">
                  <div class="font-bold text-slate-900">Lê Thảo My</div>
                  <span class="text-[11px] text-slate-400">Vị trí: PHP Backend Developer</span>
                </td>
                <td class="py-3.5 px-3 font-semibold text-slate-800">
                  Hôm nay, 14:30
                  <span class="block text-[11px] font-normal text-slate-400">22/10/2026</span>
                </td>
                <td class="py-3.5 px-3">
                  <span class="px-2 py-0.5 rounded font-bold bg-blue-50 text-blue-700 border border-blue-200 text-[10px]">Trực tuyến (Google Meet)</span>
                  <a href="https://meet.google.com/abc-defg-hij" target="_blank" class="block text-blue-600 hover:underline mt-0.5 font-mono text-[11px]">meet.google.com/abc-defg-hij</a>
                </td>
                <td class="py-3.5 px-3">
                  <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Chờ phỏng vấn</span>
                </td>
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  <button onclick="updateResult('Lê Thảo My')" class="px-3 py-1.5 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-sm">
                    Cập nhật kết quả
                  </button>
                </td>
              </tr>

              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>

  <!-- MODAL LẬP LỊCH PHỎNG VẤN MỚI (UC14) -->
  <div id="interview-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-xl max-w-lg w-full shadow-2xl overflow-hidden flex flex-col">
      <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
        <h3 class="font-bold text-sm flex items-center gap-2">
          <span class="material-symbols-outlined text-blue-400">event</span>
          Lập Lịch Phỏng Vấn Mới
        </h3>
        <button onclick="closeModal('interview-modal')" class="text-slate-400 hover:text-white">
          <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
      </div>

      <form action="<?= e(route('employer.interviews.store')) ?>" method="POST" class="p-6 space-y-4 text-xs">
        <?= csrf_field() ?>
        <div>
          <label class="block font-semibold text-slate-700 mb-1">Chọn ứng viên <span class="text-rose-500">*</span></label>
          <select name="application_id" required class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 font-semibold bg-slate-50 focus:bg-white cursor-pointer">
            <option value="">Chọn hồ sơ ứng tuyển</option>
            <?php foreach ($applications as $application): ?><option value="<?= e($application->id) ?>"><?= e($application->full_name.' — '.$application->job_title) ?></option><?php endforeach; ?>
          </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block font-semibold text-slate-700 mb-1">Ngày phỏng vấn <span class="text-rose-500">*</span></label>
            <input type="date" name="date" min="<?= e(now()->toDateString()) ?>" required class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white cursor-pointer"/>
          </div>

          <div>
            <label class="block font-semibold text-slate-700 mb-1">Giờ phỏng vấn <span class="text-rose-500">*</span></label>
            <input type="time" name="time" required class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white cursor-pointer"/>
          </div>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Hình thức phỏng vấn <span class="text-rose-500">*</span></label>
          <select name="type" required class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white cursor-pointer">
            <option value="online">Trực tuyến (Google Meet / Zoom)</option>
            <option value="offline">Trực tiếp (Tại văn phòng công ty)</option>
          </select>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Địa điểm phỏng vấn hoặc Đường dẫn Link <span class="text-rose-500">*</span></label>
          <input type="text" name="location" required maxlength="500" placeholder="VD: https://meet.google.com/abc-defg-hij hoặc Phòng họp Tầng 12" class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"/>
        </div>

        <div>
          <label class="block font-semibold text-slate-700 mb-1">Ghi chú dặn dò ứng viên</label>
          <textarea name="notes" rows="2" maxlength="2000" placeholder="Mang theo laptop cá nhân, chuẩn bị slide demo sản phẩm..." class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-blue-500 bg-slate-50 focus:bg-white"></textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
          <button type="button" onclick="closeModal('interview-modal')" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 font-semibold">Hủy</button>
          <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 shadow-sm">Gửi lịch & Thông báo cho Ứng viên</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openModal(id) { document.getElementById(id)?.classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id)?.classList.add('hidden'); }
  </script>
</body>
</html>