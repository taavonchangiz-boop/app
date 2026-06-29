<?php $__env->startSection('panel'); ?>
    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm text-slate-300">کل مشتریان</p>
            <p class="mt-3 text-3xl font-black text-white"><?php echo e(\App\Support\PersianNumber::convert($customersCount)); ?></p>
            <p class="mt-2 text-sm text-slate-400">تعداد مشتریان ثبت‌شده</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm text-slate-300">مشتریان فعال</p>
            <p class="mt-3 text-3xl font-black text-white"><?php echo e(\App\Support\PersianNumber::convert($activeCustomersCount)); ?></p>
            <p class="mt-2 text-sm text-slate-400">مشتریان در وضعیت فعال</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm text-slate-300">کل سرنخ‌ها</p>
            <p class="mt-3 text-3xl font-black text-white"><?php echo e(\App\Support\PersianNumber::convert($leadsCount)); ?></p>
            <p class="mt-2 text-sm text-slate-400">فرصت‌های تازه برای گفتگو</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm text-slate-300">سرنخ‌های باز</p>
            <p class="mt-3 text-3xl font-black text-white"><?php echo e(\App\Support\PersianNumber::convert($openLeadsCount)); ?></p>
            <p class="mt-2 text-sm text-slate-400">هنوز به نتیجه نرسیده‌اند</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm text-slate-300">کارهای باز</p>
            <p class="mt-3 text-3xl font-black text-white"><?php echo e(\App\Support\PersianNumber::convert($openTasksCount)); ?></p>
            <p class="mt-2 text-sm text-slate-400">کارهایی که باید انجام شوند</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
            <p class="text-sm text-slate-300">پیگیری‌های باز</p>
            <p class="mt-3 text-3xl font-black text-white"><?php echo e(\App\Support\PersianNumber::convert($openFollowUpsCount)); ?></p>
            <p class="mt-2 text-sm text-slate-400">گفتگوهایی که باید دنبال شوند</p>
        </div>
    </div>

    <div class="mt-5 rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-black/20">
        <h1 class="text-2xl font-black text-white">مدیریت مشتریان، سرنخ‌ها، کارها و پیگیری‌ها آماده است</h1>
        <p class="mt-4 max-w-3xl leading-8 text-slate-300">
            اکنون می‌توانید مشتریان، سرنخ‌ها، کارها و پیگیری‌های روزانه را مدیریت کنید.
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/ayarproi/moshtariyar/resources/views/dashboard/index.blade.php ENDPATH**/ ?>