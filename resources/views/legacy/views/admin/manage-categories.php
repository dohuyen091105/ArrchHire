<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ArchHire - Quản lý danh mục</title>
  <link rel="icon" type="image/x-icon" href="/images/logo.ico"/>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/admin.css"/>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex">
  <?php include __DIR__ . '/menu.php'; ?>
  <div class="pl-64 flex-1 min-w-0">
    <header class="h-16 bg-white/90 border-b border-slate-200 sticky top-0 z-40 px-5 sm:px-8 flex items-center justify-between shadow-sm backdrop-blur">
      <div class="flex items-center gap-2 text-sm text-slate-500"><a href="dashboard.php" class="hover:text-blue-600">Quản trị</a><span class="material-symbols-outlined text-base">chevron_right</span><span class="font-semibold text-slate-900">Danh mục nghề nghiệp</span></div>
      <div class="flex items-center gap-3 sm:gap-4">
        <a href="notifications.php" aria-label="Mở thông báo" class="relative rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-blue-600"><span class="material-symbols-outlined text-[22px]">notifications</span><?php if ($unreadNotifications > 0): ?><span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white ring-2 ring-white"><?= e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?></span><?php endif; ?></a>
        <div class="hidden h-6 w-px bg-slate-200 sm:block"></div>
        <?php include __DIR__ . '/header-user.php'; ?>
      </div>
    </header>

    <main class="mx-auto max-w-7xl space-y-6 p-5 sm:p-8">
      <section class="overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 p-6 text-white shadow-lg sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <span class="inline-flex items-center gap-2 rounded-full border border-blue-300/20 bg-blue-400/10 px-3 py-1 text-xs font-semibold text-blue-100"><span class="material-symbols-outlined text-base">category</span>CẤU HÌNH HỆ THỐNG</span>
            <h1 class="mt-4 text-2xl font-bold tracking-tight sm:text-3xl">Danh mục nghề nghiệp</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-300">Quản lý lĩnh vực dùng trong tìm kiếm việc làm và biểu mẫu đăng tin. Tin đã gắn danh mục được giữ liên kết an toàn.</p>
          </div>
          <span class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200"><span class="material-symbols-outlined text-blue-300">database</span>Dữ liệu trực tiếp</span>
        </div>
      </section>

      <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tổng danh mục</p><p class="mt-2 text-3xl font-bold text-slate-900"><?= e($categories->count()) ?></p><p class="mt-1 text-xs text-slate-500">Lĩnh vực đang được cấu hình</p></article>
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tin đã phân loại</p><p class="mt-2 text-3xl font-bold text-blue-700"><?= e($categories->sum('jobs_count')) ?></p><p class="mt-1 text-xs text-slate-500">Tin đang liên kết với danh mục</p></article>
        <article class="rounded-xl border border-amber-200 bg-amber-50/70 p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Tin chưa phân loại</p><p class="mt-2 text-3xl font-bold text-amber-800"><?= e($uncategorizedJobsCount) ?></p><p class="mt-1 text-xs text-amber-700">Tin chưa gắn danh mục nghề</p></article>
      </section>

      <?php if ($errors->has('category')): ?><div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= e($errors->first('category')) ?></div><?php endif; ?>

      <section class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">
        <form action="<?= e(route('admin.categories.store')) ?>" method="POST" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:sticky lg:top-24">
          <?= csrf_field() ?>
          <div class="border-b border-slate-100 bg-slate-50/80 px-5 py-4">
            <span class="material-symbols-outlined inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 text-blue-700">add</span>
            <h2 class="mt-3 font-bold text-slate-900">Thêm danh mục</h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">Tên danh mục cần duy nhất để dễ chọn khi đăng tin.</p>
          </div>
          <div class="space-y-4 p-5">
            <label class="block text-xs font-semibold text-slate-700" for="category-name">Tên danh mục <span class="text-rose-600">*</span>
              <input id="category-name" name="name" value="<?= e(old('name')) ?>" required maxlength="100" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-normal outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Ví dụ: Phát triển phần mềm"/>
              <?php if ($errors->has('name')): ?><span class="mt-1 block font-normal text-rose-600"><?= e($errors->first('name')) ?></span><?php endif; ?>
            </label>
            <label class="block text-xs font-semibold text-slate-700" for="category-icon">Biểu tượng Material Symbols
              <input id="category-icon" name="icon" value="<?= e(old('icon')) ?>" maxlength="50" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-normal outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Ví dụ: code"/>
              <span class="mt-1 block font-normal text-slate-500">Bỏ trống để dùng biểu tượng công việc mặc định.</span>
            </label>
            <label class="block text-xs font-semibold text-slate-700" for="category-description">Mô tả
              <textarea id="category-description" name="description" rows="3" maxlength="500" class="mt-1.5 w-full resize-y rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-normal outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Mô tả ngắn về lĩnh vực"><?= e(old('description')) ?></textarea>
              <?php if ($errors->has('description')): ?><span class="mt-1 block font-normal text-rose-600"><?= e($errors->first('description')) ?></span><?php endif; ?>
            </label>
            <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200" type="submit"><span class="material-symbols-outlined text-lg">add_circle</span>Tạo danh mục</button>
          </div>
        </form>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
          <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div><h2 class="font-bold text-slate-900">Danh mục hiện có</h2><p class="mt-1 text-xs text-slate-500">Tìm kiếm, xem mức độ sử dụng hoặc xóa danh mục chưa gắn tin.</p></div>
            <label class="relative block w-full sm:max-w-xs"><span class="material-symbols-outlined absolute left-3 top-2.5 text-lg text-slate-400">search</span><input id="category-search" type="search" class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 pl-10 pr-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white" placeholder="Tìm tên danh mục..."/></label>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
              <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500"><tr><th class="px-5 py-3 font-semibold">Lĩnh vực</th><th class="px-5 py-3 font-semibold">Tin liên kết</th><th class="px-5 py-3 font-semibold">Trạng thái</th><th class="px-5 py-3 text-right font-semibold">Thao tác</th></tr></thead>
              <tbody id="category-rows" class="divide-y divide-slate-100">
                <?php foreach ($categories as $category): ?>
                  <tr class="category-row transition hover:bg-slate-50/80" data-name="<?= e(mb_strtolower($category->name)) ?>">
                    <td class="px-5 py-4"><div class="flex items-start gap-3"><span class="material-symbols-outlined mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-700"><?= e($category->icon ?: 'work') ?></span><span class="min-w-0"><span class="block font-semibold text-slate-900"><?= e($category->name) ?></span><?php if ($category->description): ?><span class="mt-1 block max-w-sm text-xs leading-5 text-slate-500"><?= e($category->description) ?></span><?php endif; ?></span></div></td>
                    <td class="px-5 py-4"><span class="font-semibold text-slate-800"><?= e($category->jobs_count) ?></span><span class="ml-1 text-xs text-slate-500">tin</span></td>
                    <td class="px-5 py-4"><?php if ((int) $category->jobs_count > 0): ?><span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Đang sử dụng</span><?php else: ?><span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Chưa sử dụng</span><?php endif; ?></td>
                    <td class="px-5 py-4 text-right"><?php if ((int) $category->jobs_count === 0): ?><form action="<?= e(route('admin.categories.destroy', $category->id)) ?>" method="POST" onsubmit="return confirm('Xóa danh mục này?')" class="inline"><?= csrf_field() ?><?= method_field('DELETE') ?><button type="submit" class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50/60 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:border-rose-300 hover:bg-rose-100" title="Xóa danh mục" aria-label="Xóa danh mục <?= e($category->name) ?>"><span class="material-symbols-outlined text-base">delete</span><span>Xóa</span></button></form><?php else: ?><span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-3 py-2 text-xs text-slate-400" title="Không thể xóa danh mục đang được sử dụng"><span class="material-symbols-outlined text-base">lock</span>Đang dùng</span><?php endif; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <p id="category-empty" class="<?= $categories->isEmpty() ? '' : 'hidden' ?> px-5 py-10 text-center text-sm text-slate-500"><?= $categories->isEmpty() ? 'Chưa có danh mục. Hãy tạo danh mục đầu tiên bằng biểu mẫu bên cạnh.' : 'Không tìm thấy danh mục phù hợp.' ?></p>
          <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-3 text-xs text-slate-500">Danh mục đang được sử dụng không thể xóa để tránh mất liên kết của tin tuyển dụng.</div>
        </section>
      </section>
    </main>
  </div>
  <script>
    document.getElementById('category-search').addEventListener('input', event => {
      const query = event.target.value.trim().toLocaleLowerCase('vi');
      const rows = [...document.querySelectorAll('.category-row')];
      let visible = 0;
      rows.forEach(row => {
        const matches = row.dataset.name.includes(query);
        row.hidden = !matches;
        if (matches) visible++;
      });
      const empty = document.getElementById('category-empty');
      empty.classList.toggle('hidden', visible > 0);
      if (rows.length === 0) empty.textContent = 'Chưa có danh mục. Hãy tạo danh mục đầu tiên bằng biểu mẫu bên cạnh.';
      else if (visible === 0) empty.textContent = 'Không tìm thấy danh mục phù hợp.';
    });
  </script>
</body>
</html>
