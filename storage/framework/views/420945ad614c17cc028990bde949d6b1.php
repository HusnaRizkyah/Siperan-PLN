<div class="h-full flex flex-col bg-primary-blue text-white p-4">
    <div class="text-center py-4">
        <i class="bi bi-person-circle text-6xl"></i>
        
        <h5 class="font-bold mt-2 mb-0"><?php echo e(Auth::user()->nama); ?></h5>
        
        <small class="text-white/70 capitalize">
            <?php echo e(Auth::user()->jabatan->nama_jabatan ?? 'Jabatan Tidak Ditemukan'); ?>

        </small>
    </div>

    <nav class="flex-1 space-y-2 mt-4 overflow-y-auto pr-2">

        
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'Superadmin')): ?>
        <div>
            <span class="text-xs font-semibold uppercase text-white/50 px-3 pt-4 block">Manajemen Data</span> 
            <div x-data="{ open: <?php echo e(request()->routeIs('admin.*') ? 'true' : 'false'); ?> }">
                <button @click="open = !open" 
                        class="w-full flex justify-between items-center text-left p-3 rounded-lg hover:bg-white/10 transition duration-200">
                    <span class="flex items-center gap-4">
                        <i class="bi bi-people text-xl"></i>
                        <span class="font-bold">User</span> 
                    </span>
                    <i class="bi transition-transform duration-300" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'"></i>
                </button>
                <div x-show="open" x-transition class="pl-8 mt-1 relative">
                    
                    <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded <?php echo e(request()->routeIs('admin.users.*') ? 'bg-white' : 'bg-white/20'); ?>"></span>
                    <a href="<?php echo e(route('admin.users.index')); ?>" 
                       class="block p-2 rounded-md text-sm no-underline <?php echo e(request()->routeIs('admin.users.*') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10'); ?>"> 
                        Data User
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Input Usulan|Monitoring Usulan ULP Sendiri|Monitoring Usulan Seluruh ULP')): ?>
        <div>
            <span class="text-xs font-semibold uppercase text-white/50 px-3 pt-4 block">Usulan</span> 
            <div x-data="{ open: <?php echo e(request()->routeIs('usulan.*') ? 'true' : 'false'); ?> }">
                <button @click="open = !open" 
                        class="w-full flex justify-between items-center text-left p-3 rounded-lg hover:bg-white/10 transition duration-200">
                    <span class="flex items-center gap-4">
                        <i class="bi bi-lightbulb text-xl"></i>
                        <span class="font-bold">Usulan</span>
                    </span>
                    <i class="bi transition-transform duration-300" :class="open ? 'bi-chevron-down' : 'bi-chevron-right'"></i>
                </button>
                <div x-show="open" x-transition class="pl-8 mt-1 relative">
                    <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded <?php echo e(request()->routeIs('usulan.create') ? 'bg-white' : 'bg-white/20'); ?>"></span>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Input Usulan')): ?>
                    <a href="<?php echo e(route('usulan.create')); ?>" 
                    class="block p-2 rounded-md text-sm no-underline <?php echo e(request()->routeIs('usulan.create') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10'); ?>">
                        Input Usulan
                    </a>
                    <?php endif; ?>
                    <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded <?php echo e(request()->routeIs('usulan.index', 'usulan.show') ? 'bg-white' : 'bg-white/20'); ?>"></span>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'Monitoring Usulan ULP Sendiri|Monitoring Usulan Seluruh ULP')): ?>
                    <a href="<?php echo e(route('usulan.index')); ?>" 
                       class="block p-2 rounded-md text-sm no-underline <?php echo e(request()->routeIs('usulan.index', 'usulan.show') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10'); ?>">
                        Monitoring Usulan
                    </a>
                    <?php endif; ?>
                </div>

                <?php if(auth()->id() == 9): ?>
                <div class="mt-4">
                <span class="text-xs font-semibold uppercase text-white/50 px-3 block mb-2">
                    PRIORITAS
                </span>
                <div x-data="{ openPrioritas: <?php echo e(request()->routeIs('prioritas.*') ? 'true' : 'false'); ?> }">
                    <button @click="openPrioritas = !openPrioritas"
                        class="w-full flex justify-between items-center text-left p-3 rounded-lg hover:bg-white/10 transition duration-200">
                        <span class="flex items-center gap-4">
                            <i class="bi bi-bar-chart-line text-xl"></i>
                            <span class="font-bold">
                                Prioritas
                            </span>
                        </span>
                        <i class="bi transition-transform duration-300"
                            :class="openPrioritas ? 'bi-chevron-down' : 'bi-chevron-right'">
                        </i>
                    </button>
                    <div x-show="openPrioritas" x-transition class="pl-8 mt-1 relative">
                        <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded bg-white/20"></span>
                        <a href="<?php echo e(route('prioritas.data-usulan')); ?>"
                        class="block p-2 rounded-md text-sm no-underline
                        <?php echo e(request()->routeIs('prioritas.data-usulan') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10'); ?>">
                            Data Usulan
                        </a>
                        <a href="<?php echo e(route('prioritas.data-kriteria')); ?>"
                        class="block p-2 rounded-md text-sm no-underline
                        <?php echo e(request()->routeIs('prioritas.data-kriteria') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10'); ?>">
                            Data Kriteria
                        </a>
                        <a href="<?php echo e(route('prioritas.penilaian-alternatif')); ?>"
                        class="block p-2 rounded-md text-sm no-underline
                        <?php echo e(request()->routeIs('prioritas.penilaian-alternatif') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10'); ?>">
                            Penilaian Alternatif
                        </a>
                        <a href="<?php echo e(route('prioritas.normalisasi')); ?>"
                        class="block p-2 rounded-md text-sm no-underline
                        <?php echo e(request()->routeIs('prioritas.normalisasi') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10'); ?>">
                            Normalisasi
                        </a>
                        <a href="<?php echo e(route('prioritas.hasil-prioritas')); ?>"
                        class="block p-2 rounded-md text-sm no-underline
                        <?php echo e(request()->routeIs('prioritas.hasil-prioritas') ? 'bg-accent-blue font-semibold text-white' : 'text-white/80 hover:bg-white/10'); ?>">
                            Hasil Prioritas
                        </a>
                    </div>
                </div>
            </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if(in_array(auth()->id(), [2,3,6,8,15])): ?>
        <div class="mt-4">
            <span class="text-xs font-semibold uppercase text-white/50 px-3 block mb-2">
                PRIORITAS
            </span>
            <div x-data="{ openPrioritas: true }">
                <button @click="openPrioritas = !openPrioritas"
                    class="w-full flex justify-between items-center text-left p-3 rounded-lg hover:bg-white/10 transition duration-200">
                    <span class="flex items-center gap-4">
                        <i class="bi bi-bar-chart-line text-xl"></i>
                        <span class="font-bold">
                            Prioritas
                        </span>
                    </span>

                    <i class="bi transition-transform duration-300"
                        :class="openPrioritas ? 'bi-chevron-down' : 'bi-chevron-right'">
                    </i>
                </button>
                <div x-show="openPrioritas" x-transition class="pl-8 mt-1 relative">
                <span class="absolute left-4 top-0.5 bottom-0.5 w-0.5 rounded<?php echo e(request()->routeIs('prioritas.*') ? 'bg-white' : 'bg-white/20'); ?>"></span>
                    <a href="<?php echo e(route('prioritas.hasil-prioritas')); ?>"
                        class="block p-2 rounded-md text-sm text-white/80 hover:bg-white/10 no-underline
                        <?php echo e(request()->routeIs('prioritas.hasil-prioritas') ? 'bg-accent-blue font-semibold text-white' : ''); ?>">
                        Hasil Prioritas
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </nav>
    
    <div class="pt-4"> 
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" onclick="confirmLogout(event)" 
                    class="w-full flex items-center gap-4 p-3 rounded-lg hover:bg-white/10 transition duration-200 text-left">
                <i class="bi bi-box-arrow-left text-xl"></i>
                <span class="font-bold">Logout</span>
            </button>
        </form>
    </div>
</div><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>