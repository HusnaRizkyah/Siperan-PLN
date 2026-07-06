<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Profil Saya
        </h2>
     <?php $__env->endSlot(); ?>

    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-1">
                <div class="bg-white shadow-sm sm:rounded-lg text-center p-6">
                    <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->name)); ?>&background=0078AA&color=fff&size=128" 
                         alt="Foto Profil" class="rounded-full mb-4 mx-auto">
                    <h3 class="text-xl font-bold text-gray-900"><?php echo e(Auth::user()->name); ?></h3>
                    <p class="text-sm text-gray-500"><?php echo e(Auth::user()->email); ?></p>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                
                <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                
                <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                
                
                <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            
        </div>
    </div>

    <?php if(session('status')): ?>
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="fixed top-5 right-5 z-50">
        <div class="<?php echo e(session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'bg-green-500' : 'bg-red-500'); ?> text-white font-bold rounded-t px-4 py-2">
            <?php echo e(session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'Success' : 'Error'); ?>

        </div>
        <div class="border border-t-0 <?php echo e(session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'border-green-400 bg-green-100' : 'border-red-400 bg-red-100'); ?> rounded-b px-4 py-3 <?php echo e(session('status') === 'profile-updated' || session('status') === 'password-updated' ? 'text-green-700' : 'text-red-700'); ?>">
            <p><?php echo e(session('message')); ?></p>
        </div>
    </div>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp2\htdocs\siperan-pln\resources\views/profile/edit.blade.php ENDPATH**/ ?>