<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>SIPERAN PLN</title>
    <meta name="description" content="Sistem Usulan dan Perencanaan">
    
    <link rel="icon" href="<?php echo e(asset('images/Icon.png')); ?>">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sans antialiased bg-light-gray" x-data="{ isSidebarOpen: false }">
    
    <header class="bg-white shadow-md fixed top-0 left-0 right-0 h-20 z-30">
        <div class="h-full flex items-center justify-between px-4 sm:px-6 lg:px-8">
            <button @click="isSidebarOpen = !isSidebarOpen" class="text-gray-600 md:hidden focus:outline-none">
                    <i class="bi bi-list text-3xl"></i>
                </button>
            <a href="<?php echo e(route('dashboard')); ?>" class="no-underline">
                <div class="flex items-center gap-4">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="h-14">
                    <div class="text-sm font-semibold text-gray-700 leading-tight">
                        Unit Induk Distribusi S2JB<br>
                        UP3 Ogan Ilir
                    </div>
                </div>
            </a>

            <div class="flex items-center gap-4">
                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" class="relative text-gray-600 hover:text-primary-blue focus:outline-none">
                        <i class="bi bi-bell-fill text-2xl"></i>
                        <?php if(isset($unreadNotifications) && $unreadNotifications->count() > 0): ?>
                            <span class="absolute -top-1 -right-1 flex h-5 w-5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-5 w-5 bg-red-500 text-white text-xs items-center justify-center"><?php echo e($unreadNotifications->count()); ?></span>
                            </span>
                        <?php endif; ?>
                    </button>
                    <div x-show="open" x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl overflow-hidden z-20" style="display: none;">
                        <div class="py-2 px-4 text-sm font-semibold border-b">Notifikasi Baru</div>
                        <div class="divide-y">
                            <?php if(isset($unreadNotifications)): ?>
                                <?php $__empty_1 = true; $__currentLoopData = $unreadNotifications->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <form method="POST" action="<?php echo e(route('notifications.markAsRead', $notification->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="redirect_url" value="<?php echo e($notification->data['url'] ?? ''); ?>">
                                    <a href="<?php echo e($notification->data['url'] ?? '#'); ?>" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-100 transition">
                                        <i class="bi bi-file-earmark-arrow-up text-primary-blue text-2xl"></i>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800"><?php echo e($notification->data['title'] ?? 'Judul Notifikasi'); ?></p>
                                            <small class="text-xs text-gray-500"><?php echo e($notification->created_at->diffForHumans()); ?></small>
                                        </div>
                                    </a>
                                </form>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="text-center py-4 text-sm text-gray-500">Tidak ada notifikasi baru.</div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="text-center py-4 text-sm text-gray-500">Tidak ada notifikasi baru.</div>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo e(route('notifications.index')); ?>" class="block bg-gray-50 text-center py-2 text-sm font-medium text-primary-blue hover:bg-gray-100">Lihat Semua Notifikasi</a>
                    </div>
                </div>

                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" class="focus:outline-none">
                        <i class="bi bi-person-circle text-4xl text-gray-500 hover:text-primary-blue"></i>
                    </button>
                    <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl z-20" style="display: none;">
                        <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                        <div class="border-t border-gray-100"></div>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" onclick="confirmLogout(event)" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="flex h-screen pt-20">
        <aside 
            class="fixed inset-y-0 left-0 bg-white shadow-md w-72 transform transition-transform duration-300 ease-in-out z-40 md:relative md:translate-x-0 md:w-1/4 lg:w-1/5 max-w-xs xl:w-72 flex-shrink-0"
            :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </aside>

        <div x-show="isSidebarOpen" @click="isSidebarOpen = false" class="fixed inset-0 bg-black/50 z-30 md:hidden" x-cloak></div>

        <main class="flex-1 overflow-y-auto">
                    <?php if(isset($header)): ?>
                    <div class="py-4 pt-12">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                            <header>
                                <?php echo e($header); ?>

                            </header>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php echo e($slot); ?>


                    <div class="py-4">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <footer class="mt-auto pt-6 text-sm text-gray-500">
                        <div class="flex justify-between">
                            <div>
                                <strong>&copy; <?php echo e(date('Y')); ?> SIPERAN</strong>
                            </div>
                            <div>
                                Versi 1.0.0
                            </div>
                        </div>
                        </footer>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        function confirmLogout(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari sesi ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    event.target.closest('form').submit();
                }
            });
        }

        function confirmDelete(form, type) {
            let title = 'Apakah Anda yakin?';
            let text = "Data " + type + " ini akan dihapus secara permanen!";

            if (type === 'usulan') {
                text = "Tindakan ini akan menghapus usulan beserta semua data secara permanen dan tidak dapat diurungkan!";
            }

            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/layouts/app.blade.php ENDPATH**/ ?>