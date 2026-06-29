<?php $__env->startSection('panel'); ?>
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-black text-white">مدیریت نقش‌ها</h1>
            <p class="mt-2 text-sm text-slate-300">برای هر نقش، دسترسی‌های دقیق و جداگانه مشخص کنید.</p>
        </div>
        <?php if(auth()->user()->hasPermission('roles.manage')): ?>
            <a href="<?php echo e(route('security.roles.create')); ?>" class="rounded-2xl bg-emerald-400 px-5 py-3 text-center font-black text-slate-950 transition hover:bg-emerald-300">افزودن نقش</a>
        <?php endif; ?>
    </div>

    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 shadow-2xl shadow-black/20">
        <div class="hidden grid-cols-[1.2fr_.9fr_.9fr_.8fr_.8fr] gap-4 border-b border-white/10 px-5 py-4 text-sm font-black text-slate-300 lg:grid">
            <div>نقش</div>
            <div>کاربران</div>
            <div>دسترسی‌ها</div>
            <div>وضعیت</div>
            <div>کارها</div>
        </div>

        <div class="divide-y divide-white/10">
            <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="grid gap-4 px-5 py-4 lg:grid-cols-[1.2fr_.9fr_.9fr_.8fr_.8fr] lg:items-center">
                    <div>
                        <p class="font-black text-white"><?php echo e($role->display_name); ?></p>
                        <p class="mt-1 text-sm leading-7 text-slate-400"><?php echo e($role->description ?: 'بدون توضیح'); ?></p>
                        <?php if($role->is_system): ?>
                            <span class="mt-2 inline-flex rounded-full bg-amber-400/15 px-3 py-1 text-xs font-bold text-amber-200">نقش سیستمی</span>
                        <?php endif; ?>
                    </div>
                    <div class="text-sm text-slate-300"><?php echo e(\App\Support\PersianNumber::convert($role->users_count)); ?> کاربر</div>
                    <div class="text-sm text-slate-300"><?php echo e(\App\Support\PersianNumber::convert($role->permissions_count)); ?> دسترسی</div>
                    <div>
                        <?php if($role->is_active): ?>
                            <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-200">فعال</span>
                        <?php else: ?>
                            <span class="rounded-full bg-rose-400/15 px-3 py-1 text-xs font-bold text-rose-200">غیرفعال</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <?php if(auth()->user()->hasPermission('roles.manage')): ?>
                            <a href="<?php echo e(route('security.roles.edit', $role)); ?>" class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15">ویرایش</a>
                            <form method="post" action="<?php echo e(route('security.roles.status', $role)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('patch'); ?>
                                <button class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15" <?php echo e($role->is_system ? 'disabled' : ''); ?>><?php echo e($role->is_active ? 'غیرفعال' : 'فعال'); ?></button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-10 text-center text-slate-400">نقشی پیدا نشد.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-5">
        <?php echo e($roles->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/ayarproi/moshtariyar/resources/views/security/roles/index.blade.php ENDPATH**/ ?>