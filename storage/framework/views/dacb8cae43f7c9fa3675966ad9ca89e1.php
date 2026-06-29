<?php $__env->startSection('panel'); ?>
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-black text-white">مدیریت مشتریان</h1>
            <p class="mt-2 text-sm text-slate-300">مشتریان را ثبت، جستجو و پیگیری کنید.</p>
        </div>
        <?php if(auth()->user()->hasPermission('customers.create')): ?>
            <a href="<?php echo e(route('crm.customers.create')); ?>" class="rounded-2xl bg-emerald-400 px-5 py-3 text-center font-black text-slate-950 transition hover:bg-emerald-300">افزودن مشتری</a>
        <?php endif; ?>
    </div>

    <form method="get" class="mb-5 rounded-3xl border border-white/10 bg-white/5 p-4">
        <div class="grid gap-3 lg:grid-cols-[1fr_.45fr_.45fr_auto]">
            <input name="search" value="<?php echo e($search); ?>" placeholder="جستجو با نام، شماره، ایمیل یا شرکت" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white placeholder:text-slate-500 focus:border-emerald-300 focus:ring-emerald-300">
            <select name="status" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
                <option value="">همه وضعیت‌ها</option>
                <option value="active" <?php if($status === 'active'): echo 'selected'; endif; ?>>فعال</option>
                <option value="potential" <?php if($status === 'potential'): echo 'selected'; endif; ?>>در حال آشنایی</option>
                <option value="inactive" <?php if($status === 'inactive'): echo 'selected'; endif; ?>>غیرفعال</option>
            </select>
            <select name="importance" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
                <option value="">همه اهمیت‌ها</option>
                <option value="low" <?php if($importance === 'low'): echo 'selected'; endif; ?>>معمولی</option>
                <option value="medium" <?php if($importance === 'medium'): echo 'selected'; endif; ?>>مهم</option>
                <option value="high" <?php if($importance === 'high'): echo 'selected'; endif; ?>>خیلی مهم</option>
            </select>
            <button class="rounded-2xl bg-white/10 px-5 py-3 font-bold text-white transition hover:bg-white/15">جستجو</button>
        </div>
    </form>

    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 shadow-2xl shadow-black/20">
        <div class="hidden grid-cols-[1.2fr_.9fr_.8fr_.8fr_.8fr_.8fr] gap-4 border-b border-white/10 px-5 py-4 text-sm font-black text-slate-300 lg:grid">
            <div>مشتری</div>
            <div>تماس</div>
            <div>مسئول</div>
            <div>اهمیت</div>
            <div>وضعیت</div>
            <div>کارها</div>
        </div>

        <div class="divide-y divide-white/10">
            <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="grid gap-4 px-5 py-4 lg:grid-cols-[1.2fr_.9fr_.8fr_.8fr_.8fr_.8fr] lg:items-center">
                    <div>
                        <a href="<?php echo e(route('crm.customers.show', $customer)); ?>" class="font-black text-white transition hover:text-emerald-200"><?php echo e($customer->full_name); ?></a>
                        <p class="mt-1 text-sm text-slate-400"><?php echo e($customer->company_name ?: 'بدون نام شرکت'); ?></p>
                    </div>
                    <div class="text-sm leading-7 text-slate-300">
                        <p><?php echo e($customer->mobile ? \App\Support\PersianNumber::convert($customer->mobile) : 'بدون شماره همراه'); ?></p>
                        <p class="text-slate-500"><?php echo e($customer->email ?: 'بدون ایمیل'); ?></p>
                    </div>
                    <div class="text-sm text-slate-300"><?php echo e($customer->owner?->name ?: 'بدون مسئول'); ?></div>
                    <div>
                        <span class="rounded-full bg-sky-400/15 px-3 py-1 text-xs font-bold text-sky-200"><?php echo e($customer->importanceLabel()); ?></span>
                    </div>
                    <div>
                        <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-200"><?php echo e($customer->statusLabel()); ?></span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo e(route('crm.customers.show', $customer)); ?>" class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15">نمایش</a>
                        <?php if(auth()->user()->hasPermission('customers.edit')): ?>
                            <a href="<?php echo e(route('crm.customers.edit', $customer)); ?>" class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15">ویرایش</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-10 text-center">
                    <p class="font-black text-white">هنوز مشتری ثبت نشده است.</p>
                    <p class="mt-2 text-sm text-slate-400">برای شروع، نخستین مشتری را اضافه کنید.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-5">
        <?php echo e($customers->links()); ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/ayarproi/moshtariyar/resources/views/crm/customers/index.blade.php ENDPATH**/ ?>