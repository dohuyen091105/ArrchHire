<?php
$headerCandidateName = auth()->user()?->name ?? 'Ứng viên';
$headerCandidateAvatar = DB::table('candidates')->where('user_id', auth()->id())->value('avatar');
$headerCandidateInitials = mb_strtoupper(mb_substr($headerCandidateName, 0, 2));
?>
<a href="/views/candidate/profile.php" class="flex items-center gap-2 rounded-lg px-1 py-1 hover:bg-surface-container sm:px-2" title="Hồ sơ cá nhân">
  <?php if ($headerCandidateAvatar): ?>
    <img src="<?= e(str_starts_with($headerCandidateAvatar, '/uploads/') ? $headerCandidateAvatar : Storage::disk('public')->url($headerCandidateAvatar)) ?>" alt="Ảnh đại diện <?= e($headerCandidateName) ?>" class="h-8 w-8 shrink-0 rounded-full border border-outline-variant/40 object-cover"/>
  <?php else: ?>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-bold text-white"><?= e($headerCandidateInitials) ?></span>
  <?php endif; ?>
  <span class="hidden max-w-36 truncate text-xs font-semibold text-on-surface sm:block"><?= e($headerCandidateName) ?></span>
</a>
