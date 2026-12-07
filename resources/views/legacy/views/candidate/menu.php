
<?php
// Tự động xác định trang hiện tại để bật trạng thái Active
$current_page = basename(request()->path());
$jobsPage = in_array($current_page, ['jobs.php', 'job-detail.php'], true);
$applicationsPage = in_array($current_page, ['applications.php', 'application-detail.php'], true);
$candidateName = auth()->user()?->name ?? 'Ứng viên';
$candidateInitials = \Illuminate\Support\Str::substr($candidateName, 0, 2);
$candidateAvatar = DB::table('candidates')->where('user_id', auth()->id())->value('avatar');
?>

<aside id="sidebar-candidate"
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col justify-between border-r border-slate-200 bg-white shadow-sm transition-transform duration-200">

    <div class="flex-1 overflow-y-auto">

        <!-- BRAND LOGO -->
        <div class="flex h-16 items-center gap-3 px-6 border-b border-slate-100">
            <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shadow-md overflow-hidden">
          <img src="/images/logo.ico" alt="ArchHire" class="w-full h-full object-contain">
        </div>

            <div>
                <div class="text-base font-bold tracking-tight text-slate-900">ArchHire</div>
            </div>
        </div>

        <!-- MAIN NAVIGATION -->
        <div class="px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
            Việc làm
        </div>

        <nav class="space-y-1 px-3">

            <!-- TỔNG QUAN -->
            <a href="dashboard.php"
                class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all
                <?php echo ($current_page == 'dashboard.php')
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">

                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                <span>Tổng quan</span>
            </a>

            <!-- TÌM VIỆC -->
            <a href="jobs.php"
                class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all
                <?php echo ($jobsPage)
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">

                <span class="material-symbols-outlined text-[20px]">search</span>
                <span>Tìm kiếm việc làm</span>
            </a>

            <!-- VIỆC ĐÃ LƯU -->
            <a href="saved-jobs.php"
                class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all
                <?php echo ($current_page == 'saved-jobs.php')
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">

                <span class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[20px]">favorite</span>
                    <span>Việc làm đã lưu</span>
                </span>

                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                    <?= (int) ($savedCount ?? 0) ?>
                </span>
            </a>

            <!-- ĐƠN ỨNG TUYỂN -->
            <a href="applications.php"
                class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all
                <?php echo ($applicationsPage)
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">

                <span class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[20px]">description</span>
                    <span>Đơn ứng tuyển</span>
                </span>

                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">
                    <?= (int) ($candidateApplicationCount ?? ($applicationCounts->total ?? 0)) ?>
                </span>
            </a>

        </nav>

        <!-- PROFILE & CV -->
        <div class="mt-6 px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
            Hồ sơ cá nhân
        </div>

        <nav class="space-y-1 px-3">

            <!-- HỒ SƠ CÁ NHÂN -->
            <a href="profile.php"
                class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all
                <?php echo ($current_page == 'profile.php')
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">

                <span class="material-symbols-outlined text-[20px]">person</span>
                <span>Hồ sơ cá nhân</span>
            </a>

            <!-- QUẢN LÝ CV -->
            <a href="my-cv.php"
                class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all
                <?php echo ($current_page == 'my-cv.php')
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">

                <span class="material-symbols-outlined text-[20px]">article</span>
                <span>Quản lý CV</span>
            </a>

            <a href="create-cv.php"
                class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all
                <?php echo ($current_page == 'create-cv.php')
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">

                <span class="material-symbols-outlined text-[20px]">edit_document</span>
                <span>Tạo CV trực tuyến</span>
            </a>

        </nav>

        <!-- ACCOUNT & NOTIFICATIONS -->
        <div class="mt-6 px-5 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
            Tài khoản & thông báo
        </div>

        <nav class="space-y-1 px-3">

            <!-- THÔNG BÁO -->
            <a href="notifications.php"
                class="flex items-center justify-between rounded-lg px-3.5 py-2.5 text-xs font-semibold transition-all
                <?php echo ($current_page == 'notifications.php')
                    ? 'bg-blue-50 text-blue-700'
                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'; ?>">

                <span class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                    <span>Thông báo</span>
                </span>

                <?php if (($unreadNotificationCount ?? 0) > 0): ?>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700"><?= (int) $unreadNotificationCount ?></span>
                <?php endif; ?>
            </a>


        </nav>
    </div>

    <!-- FOOTER: USER INFO & LOGOUT -->
    <div class="p-4 border-t border-slate-100 bg-slate-50/50">

        <div class="flex items-center gap-3 mb-3">
            <?php if ($candidateAvatar): ?>
                <img src="<?= e(str_starts_with($candidateAvatar, '/uploads/') ? $candidateAvatar : Storage::disk('public')->url($candidateAvatar)) ?>" alt="Ảnh đại diện <?= e($candidateName) ?>" class="w-8 h-8 rounded-full object-cover border border-slate-200"/>
            <?php else: ?>
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-xs flex items-center justify-center">
                    <?= e($candidateInitials) ?>
                </div>
            <?php endif; ?>

            <div class="flex flex-col min-w-0">
                <span class="text-xs font-bold text-slate-900 truncate">
                    <?= e($candidateName) ?>
                </span>

                <span class="text-[10px] text-slate-500 font-semibold">
                    Ứng viên
                </span>
            </div>
        </div>

        <form action="<?= e(route('logout')) ?>" method="POST">
            <?= csrf_field() ?>
            <button type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-lg bg-white border border-slate-200 px-3 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition-all shadow-sm">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Đăng xuất</span>
            </button>
        </form>

    </div>
</aside>

<style>
    @media (max-width: 767px) {
        #sidebar-candidate { transform: translateX(-100%); }
        #sidebar-candidate.is-open { transform: translateX(0); }
    }
    @media (min-width: 768px) {
        #sidebar-candidate { transform: translateX(0); }
    }
</style>

<?php if ($current_page !== 'saved-jobs.php'): ?>
    <button id="candidate-menu-open" type="button" class="no-print fixed bottom-4 left-4 z-50 flex items-center gap-2 rounded-full bg-blue-700 px-4 py-3 text-sm font-semibold text-white shadow-lg md:hidden" aria-label="Mở menu ứng viên" aria-expanded="false">
        <span class="material-symbols-outlined">menu</span>
        Menu
    </button>
    <button id="candidate-menu-backdrop" type="button" class="fixed inset-0 z-40 hidden bg-slate-950/40 md:hidden" aria-label="Đóng menu"></button>
    <script>
        (() => {
            const sidebar = document.getElementById('sidebar-candidate');
            const toggle = document.getElementById('candidate-menu-open');
            const backdrop = document.getElementById('candidate-menu-backdrop');
            if (!sidebar || !toggle || !backdrop) return;

            const setOpen = (open) => {
                sidebar.classList.toggle('is-open', open);
                backdrop.classList.toggle('hidden', !open);
                toggle.setAttribute('aria-expanded', String(open));
            };

            toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
            backdrop.addEventListener('click', () => setOpen(false));
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') setOpen(false);
            });
        })();
    </script>
<?php endif; ?>
