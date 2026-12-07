<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ArchHire - Đăng tin tuyển dụng</title>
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
  <?php include __DIR__ . '/menu.php'; ?>
  <?php
    $jobTypes = ['full_time' => 'Toàn thời gian', 'part_time' => 'Bán thời gian', 'hybrid' => 'Hybrid', 'remote' => 'Remote', 'internship' => 'Thực tập'];
    $editingSalary = $editingJob && ($editingJob->salary_min || $editingJob->salary_max)
      ? number_format((float) ($editingJob->salary_min / 1000000), 2, ',', '').' - '.number_format((float) ($editingJob->salary_max / 1000000), 2, ',', '').' triệu VNĐ'
      : '';
  ?>

  <div class="pl-64 flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-40 px-8 flex items-center justify-between shadow-sm">
      <div class="flex items-center gap-2 text-slate-500 text-sm">
        <a href="dashboard.php" class="hover:text-blue-600">Nhà tuyển dụng</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-slate-900 font-semibold">Đăng tin tuyển dụng</span>
      </div>
      <div class="flex items-center gap-3">
      <a href="jobs.php" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">
        <span class="material-symbols-outlined text-[18px]">list_alt</span>
        Tin tuyển dụng của tôi
      </a>
      <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <main class="p-8 space-y-6 max-w-5xl mx-auto w-full">
      <section class="bg-gradient-to-r from-slate-900 to-blue-900 p-6 rounded-xl text-white shadow-sm">
        <div class="flex items-start gap-4">
          <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-2xl">post_add</span>
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-200"><?= e($company->name) ?></p>
            <h1 class="text-xl font-bold mt-1"><?= $editingJob ? 'Chỉnh sửa tin tuyển dụng' : 'Đăng tin tuyển dụng mới' ?></h1>
            <p class="text-sm text-blue-100 mt-2">Cung cấp thông tin rõ ràng để ứng viên phù hợp dễ dàng tìm thấy cơ hội.</p>
          </div>
        </div>
      </section>

      <div id="form-notice" class="hidden rounded-lg border px-4 py-3 text-sm" role="status" aria-live="polite"></div>

      <form id="job-form" action="<?= e($editingJob ? route('employer.jobs.update', $editingJob->id) : route('employer.jobs.store')) ?>" method="POST" class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <?= csrf_field() ?><?= $editingJob ? method_field('PUT') : '' ?>
        <div class="p-6 border-b border-slate-100">
          <h2 class="font-bold text-slate-900 flex items-center gap-2">
            <span class="material-symbols-outlined text-blue-600">edit_document</span>
            Thông tin vị trí tuyển dụng
          </h2>
          <p class="text-xs text-slate-500 mt-1">Các mục có dấu <span class="text-rose-500">*</span> là bắt buộc.</p>
        </div>

        <div class="p-6 space-y-5">
          <div>
            <label for="job-title" class="block text-xs font-semibold text-slate-700 mb-1.5">Tiêu đề tuyển dụng <span class="text-rose-500">*</span></label>
            <div class="flex gap-2">
              <input id="job-title" name="title" value="<?= e(old('title', $editingJob->title ?? '')) ?>" required maxlength="120" placeholder="Ví dụ: Senior Fullstack Developer (Node.js/React)" class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/>
              <button type="button" id="btn-ai-jd" class="shrink-0 px-4 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60">
                <span aria-hidden="true">✨</span> Viết bằng AI
              </button>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="job-category" class="block text-xs font-semibold text-slate-700 mb-1.5">Ngành nghề <span class="text-rose-500">*</span></label>
              <select id="job-category" name="category_id" required class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500">
                <option value="">Chọn ngành nghề</option>
                <?php foreach ($categories as $category): ?><option value="<?= e($category->id) ?>" <?= old('category_id', $editingJob->category_id ?? '') == $category->id ? 'selected' : '' ?>><?= e($category->name) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="job-type" class="block text-xs font-semibold text-slate-700 mb-1.5">Hình thức làm việc <span class="text-rose-500">*</span></label>
              <select id="job-type" name="type" required class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500">
                <option value="">Chọn hình thức</option>
                <?php foreach ($jobTypes as $typeValue => $typeLabel): ?><option value="<?= e($typeLabel) ?>" <?= old('type', $jobTypes[$editingJob->employment_type ?? ''] ?? '') === $typeLabel ? 'selected' : '' ?>><?= e($typeLabel) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="job-location" class="block text-xs font-semibold text-slate-700 mb-1.5">Địa điểm làm việc <span class="text-rose-500">*</span></label>
              <input id="job-location" name="location" value="<?= e(old('location', $editingJob->location ?? '')) ?>" required maxlength="100" placeholder="Ví dụ: Hà Nội, Cầu Giấy" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/>
            </div>
            <div>
              <label for="job-salary" class="block text-xs font-semibold text-slate-700 mb-1.5">Mức lương <span class="text-rose-500">*</span></label>
              <input id="job-salary" name="salary" value="<?= e(old('salary', $editingSalary)) ?>" required maxlength="100" placeholder="Ví dụ: 25 - 40 triệu VNĐ" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"/>
            </div>
            <div>
              <label for="job-level" class="block text-xs font-semibold text-slate-700 mb-1.5">Cấp bậc</label>
              <select id="job-level" name="level" class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500">
                <?php foreach (['Nhân viên', 'Thực tập sinh', 'Junior', 'Middle', 'Senior', 'Trưởng nhóm / Quản lý'] as $level): ?><option <?= old('level', $editingJob->experience ?? '') === $level ? 'selected' : '' ?>><?= e($level) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="job-deadline" class="block text-xs font-semibold text-slate-700 mb-1.5">Hạn nhận hồ sơ <span class="text-rose-500">*</span></label>
              <input id="job-deadline" name="deadline" value="<?= e(old('deadline', $editingJob->deadline ?? '')) ?>" type="date" required class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500"/>
            </div>
          </div>

          <div>
            <label for="job-description" class="block text-xs font-semibold text-slate-700 mb-1.5">Mô tả công việc <span class="text-rose-500">*</span></label>
            <textarea id="job-description" name="description" rows="5" required maxlength="5000" placeholder="Mô tả nhiệm vụ, trách nhiệm và mục tiêu của vị trí..." class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"><?= e(old('description', $editingJob->description ?? '')) ?></textarea>
          </div>
          <div>
            <label for="job-requirements" class="block text-xs font-semibold text-slate-700 mb-1.5">Yêu cầu ứng viên <span class="text-rose-500">*</span></label>
            <textarea id="job-requirements" name="requirements" rows="4" required maxlength="4000" placeholder="Kinh nghiệm, kỹ năng chuyên môn, bằng cấp hoặc ngoại ngữ..." class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"><?= e(old('requirements', $editingJob->requirements ?? '')) ?></textarea>
          </div>
          <div>
            <label for="job-benefits" class="block text-xs font-semibold text-slate-700 mb-1.5">Quyền lợi</label>
            <textarea id="job-benefits" name="benefits" rows="3" maxlength="3000" placeholder="Lương thưởng, bảo hiểm, ngày nghỉ, cơ hội phát triển..." class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white"><?= e(old('benefits', $editingJob->benefits ?? '')) ?></textarea>
          </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <p class="text-[11px] text-slate-500 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[16px]">info</span>
            Tin mới sẽ ở trạng thái chờ Admin duyệt.
          </p>
          <div class="flex items-center justify-end gap-2">
            <a href="jobs.php" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-xs font-semibold hover:bg-slate-100">Hủy</a>
            <button type="submit" class="flex items-center gap-2 px-5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
              <span class="material-symbols-outlined text-[17px]">send</span>
              Gửi tin chờ duyệt
            </button>
          </div>
        </div>
      </form>
    </main>
  </div>

<script>
document.getElementById('btn-ai-jd').addEventListener('click', async function () {
    const title = document.getElementById('job-title').value.trim();
    if (!title) {
        alert('Vui lòng nhập chức danh công việc trước khi dùng AI!');
        document.getElementById('job-title').focus();
        return;
    }

    const btn = this;
    btn.disabled = true;
    btn.textContent = 'Đang tạo...';

    try {
        const response = await fetch('<?= route('employer.ai.generate-jd') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '<?= csrf_token() ?>'
            },
            body: JSON.stringify({
                title: title,
                keywords: [
                    document.getElementById('job-description')?.value || '',
                    document.getElementById('job-requirements')?.value || '',
                    document.getElementById('job-benefits')?.value || ''
                ].filter(Boolean).join('\n'),
                level: document.getElementById('job-level')?.value || ''
            })
        });

        const res = await response.json();
        if (res.status === 'success') {
            document.getElementById('job-description').value = res.data.description;
            document.getElementById('job-requirements').value = res.data.requirements;
            document.getElementById('job-benefits').value = res.data.benefits;
        } else {
            alert(res.message || 'Không thể tạo nội dung lúc này.');
        }
    } catch (err) {
        alert('Có lỗi xảy ra khi kết nối máy chủ.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<span aria-hidden="true">✨</span> Viết bằng AI';
    }
});
</script>
</body>
</html>
