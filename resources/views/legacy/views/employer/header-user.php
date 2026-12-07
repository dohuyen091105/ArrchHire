<?php
$headerEmployerName = auth()->user()?->name ?? 'Nhà tuyển dụng';
$headerEmployerCompanyId = DB::table('companies')->where('user_id', auth()->id())->value('id');
$headerEmployerLogo = $headerEmployerCompanyId ? DB::table('companies')->where('id', $headerEmployerCompanyId)->value('logo') : null;
$headerEmployerInitials = mb_strtoupper(mb_substr($headerEmployerName, 0, 2));
?>
<a href="/views/employer/company.php" class="flex items-center gap-2 rounded-lg px-1 py-1 hover:bg-slate-100 sm:px-2" title="Hồ sơ công ty">
  <?php if ($headerEmployerLogo): ?>
    <img src="<?= e(str_starts_with($headerEmployerLogo, '/uploads/') ? $headerEmployerLogo : Storage::disk('public')->url($headerEmployerLogo)) ?>" alt="Logo <?= e($headerEmployerName) ?>" class="h-8 w-8 shrink-0 rounded-lg border border-slate-200 bg-white object-contain"/>
  <?php else: ?>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white"><?= e($headerEmployerInitials) ?></span>
  <?php endif; ?>
  <span class="hidden max-w-36 truncate text-xs font-semibold text-slate-800 sm:block"><?= e($headerEmployerName) ?></span>
</a>
