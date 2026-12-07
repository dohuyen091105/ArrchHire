<?php
$headerAdminName = auth()->user()?->name ?? 'Quản trị viên';
$headerAdminAvatar = auth()->user()?->avatar;
$headerAdminInitials = mb_strtoupper(mb_substr($headerAdminName, 0, 2));
$headerAdminLabel = auth()->user()?->role === 'mod' ? 'Kiểm duyệt viên' : 'Quản trị viên';
?>
<div class="flex items-center gap-2.5" title="<?= e($headerAdminLabel) ?>">
  <?php if ($headerAdminAvatar): ?>
    <img src="<?= e(str_starts_with($headerAdminAvatar, '/uploads/') ? $headerAdminAvatar : Storage::disk('public')->url($headerAdminAvatar)) ?>" alt="Ảnh đại diện <?= e($headerAdminName) ?>" class="h-9 w-9 shrink-0 rounded-full border border-slate-200 object-cover"/>
  <?php else: ?>
    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white"><?= e($headerAdminInitials) ?></span>
  <?php endif; ?>
  <div class="hidden text-left sm:block">
    <span class="block text-sm font-semibold leading-tight text-slate-800"><?= e($headerAdminName) ?></span>
    <span class="text-[11px] text-slate-500"><?= e($headerAdminLabel) ?></span>
  </div>
</div>
