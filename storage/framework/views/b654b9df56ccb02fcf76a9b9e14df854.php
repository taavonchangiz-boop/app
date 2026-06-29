<?php $__env->startSection('panel'); ?>
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-black text-white">مدیریت سرنخ‌ها</h1>
            <p class="mt-2 text-sm text-slate-300">افرادی را که هنوز مشتری نشده‌اند، پیگیری کنید.</p>
        </div>
        <?php if(auth()->user()->hasPermission('leads.create')): ?>
            <a href="<?php echo e(route('crm.leads.create')); ?>" class="rounded-2xl bg-emerald-400 px-5 py-3 text-center font-black text-slate-950 transition hover:bg-emerald-300">افزودن سرنخ</a>
        <?php endif; ?>
    </div>

    <form method="get" class="mb-5 rounded-3xl border border-white/10 bg-white/5 p-4">
        <div class="grid gap-3 lg:grid-cols-[1fr_.45fr_auto]">
            <input name="search" value="<?php echo e($search); ?>" placeholder="جستجو با نام، شماره، ایمیل یا شرکت" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white placeholder:text-slate-500 focus:border-emerald-300 focus:ring-emerald-300">
            <select name="status" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
                <option value="">همه وضعیت‌ها</option>
                <option value="new" <?php if($status === 'new'): echo 'selected'; endif; ?>>تازه</option>
                <option value="talking" <?php if($status === 'talking'): echo 'selected'; endif; ?>>در حال گفتگو</option>
                <option value="ready" <?php if($status === 'ready'): echo 'selected'; endif; ?>>آماده خرید</option>
                <option value="won" <?php if($status === 'won'): echo 'selected'; endif; ?>>مشتری شد</option>
                <option value="lost" <?php if($status === 'lost'): echo 'selected'; endif; ?>>بی‌نتیجه</option>
            </select>
            <button class="rounded-2xl bg-white/10 px-5 py-3 font-bold text-white transition hover:bg-white/15">جستجو</button>
        </div>
    </form>

    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 shadow-2xl shadow-black/20">
        <div class="hidden grid-cols-[1.2fr_.9fr_.8fr_.8fr_.8fr_.8fr] gap-4 border-b border-white/10 px-5 py-4 text-sm font-black text-slate-300 lg:grid">
            <div>سرنخ</div>
            <div>تماس</div>
            <div>مسئول</div>
            <div>ارزش</div>
            <div>وضعیت</div>
            <div>کارها</div>
        </div>
        <div class="divide-y divide-white/10">
            <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="grid gap-4 px-5 py-4 lg:grid-cols-[1.2fr_.9fr_.8fr_.8fr_.8fr_.8fr] lg:items-center">
                    <div>
                        <a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="font-black text-white transition hover:text-emerald-200"><?php echo e($lead->full_name); ?></a>
                        <p class="mt-1 text-sm text-slate-400"><?php echo e($lead->company_name ?: 'بدون نام شرکت'); ?></p>
                    </div>
                    <div class="text-sm leading-7 text-slate-300">
                        <p><?php echo e($lead->mobile ? \App\Support\PersianNumber::convert($lead->mobile) : 'بدون شماره همراه'); ?></p>
                        <p class="text-slate-500"><?php echo e($lead->email ?: 'بدون ایمیل'); ?></p>
                    </div>
                    <div class="text-sm text-slate-300"><?php echo e($lead->owner?->name ?: 'بدون مسئول'); ?></div>
                    <div class="text-sm text-slate-300"><?php echo e($lead->estimated_value ? \App\Support\PersianNumber::convert(number_format($lead->estimated_value)).' تومان' : 'ثبت نشده'); ?></div>
                    <div><span class="rounded-full bg-sky-400/15 px-3 py-1 text-xs font-bold text-sky-200"><?php echo e($lead->statusLabel()); ?></span></div>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo e(route('crm.leads.show', $lead)); ?>" class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15">نمایش</a>
                        <?php if(auth()->user()->hasPermission('leads.edit')): ?>
                            <a href="<?php echo e(route('crm.leads.edit', $lead)); ?>" class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15">ویرایش</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="px-5 py-10 text-center">
                    <p class="font-black text-white">هنوز سرنخی ثبت نشده است.</p>
                    <p class="mt-2 text-sm text-slate-400">برای شروع، نخستین سرنخ را اضافه کنید.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-5"><?php echo e($leads->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/ayarproi/moshtariyar/resources/views/crm/leads/index.blade.php ENDPATH**/ ?>