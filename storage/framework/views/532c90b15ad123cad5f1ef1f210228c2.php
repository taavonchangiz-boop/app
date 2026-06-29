<?php $__env->startSection('panel'); ?>
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-black text-white">مدیریت کاربران</h1>
            <p class="mt-2 text-sm text-slate-300">کاربران برنامه و نقش‌های آن‌ها را مدیریت کنید.</p>
        </div>
        <?php if(auth()->user()->hasPermission('users.create')): ?>
            <a href="<?php echo e(route('security.users.create')); ?>" class="rounded-2xl bg-emerald-400 px-5 py-3 text-center font-black text-slate-950 transition hover:bg-emerald-300">افزودن کاربر</a>
        <?php endif; ?>
    </div>

    <form method="get" class="mb-5 rounded-3xl border border-white/10 bg-white/5 p-4">
        <div class="flex flex-col gap-3 sm:flex-row">
            <input name="search" value="<?php echo e($search); ?>" placeholder="جستجو با نام، ایمیل یا شماره همراه" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white placeholder:text-slate-500 focus:border-emerald-300 focus:ring-emerald-300">
            <button class="rounded-2xl bg-white/10 px-5 py-3 font-bold text-white transition hover:bg-white/15">جستجو</button>
        </div>
    </form>

    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 shadow-2xl shadow-black/20">
        <div class="hidden grid-cols-[1.2fr_1.2fr_.9fr_.8fr_.8fr] gap-4 border-b border-white/10 px-5 py-4 text-sm font-black text-slate-300 lg:grid">
            <div>کاربر</div>
            <div>ایمیل</div>
            <div>نقش‌ها</div>
            <div>وضعیت</div>
            <div>کارها</div>
        </div>

        <div class="divide-y divide-white/10">
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="grid gap-4 px-5 py-4 lg:grid-cols-[1.2fr_1.2fr_.9fr_.8fr_.8fr] lg:items-center">
                    <div>
                        <p class="font-black text-white"><?php echo e($user->name); ?></p>
                        <p class="mt-1 text-sm text-slate-400"><?php echo e($user->mobile ? \App\Support\PersianNumber::convert($user->mobile) : 'بدون شماره همراه'); ?></p>
                    </div>
                    <div class="text-sm text-slate-300"><?php echo e($user->email); ?></div>
                    <div class="flex flex-wrap gap-2">
                        <?php $__empty_2 = true; $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                            <span class="rounded-full bg-sky-400/15 px-3 py-1 text-xs font-bold text-sky-200"><?php echo e($role->display_name); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                            <span class="text-sm text-slate-500">بدون نقش</span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if($user->status === 'active'): ?>
                            <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-200">فعال</span>
                        <?php else: ?>
                            <span class="rounded-full bg-rose-400/15 px-3 py-1 text-xs font-bold text-rose-200">غیرفعال</span>
                        <?php endif; ?>
                        <?php if($user->is_primary_admin): ?>
                            <span class="mt-2 inline-flex rounded-full bg-amber-400/15 px-3 py-1 text-xs font-bold text-amber-200">مدیر اصلی</span>
                        <?php endif; ?>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <?php if(auth()->user()->hasPermission('users.edit')): ?>
                            <a href="<?php echo e(route('security.users.edit', $user)); ?>" class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15">ویرایش</a>
                            <form method="post" action="<?php echo e(route('security.users.status', $user)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('patch'); ?>
                                <button class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15" <?php echo e($user->is_primary_admin ? 'disabled' : ''); ?>><?php echo e($user->status === 'active' ? 'غیرفعال' : 'فعال'); ?></button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-10 text-center text-slate-400">کاربری پیدا نشد.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-5">
        <?php echo e($users->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/ayarproi/moshtariyar/resources/views/security/users/index.blade.php ENDPATH**/ ?>