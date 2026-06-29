<?php $__env->startSection('content'); ?>
    <section class="relative isolate grid min-h-screen place-items-center overflow-hidden px-4 py-8">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,#0ea5e955,transparent_30%),radial-gradient(circle_at_bottom_right,#22c55e44,transparent_32%)]"></div>

        <div class="w-full max-w-md rounded-[2rem] border border-white/10 bg-white/10 p-5 shadow-2xl shadow-black/30 backdrop-blur sm:p-7">
            <div class="mb-7 text-center">
                <div class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-emerald-400 text-2xl font-black text-slate-950">م</div>
                <h1 class="mt-5 text-2xl font-black text-white">ورود به مشتری‌یار</h1>
                <p class="mt-3 text-sm leading-7 text-slate-300">برای ادامه، ایمیل و رمز ورود خود را وارد کنید.</p>
            </div>

            <?php if(session('success')): ?>
                <div class="mb-5 rounded-3xl border border-emerald-300/30 bg-emerald-300/10 p-4 text-sm leading-7 text-emerald-100">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-3xl border border-rose-300/30 bg-rose-300/10 p-4 text-sm leading-7 text-rose-100">
                    <ul class="list-inside list-disc space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e(\App\Support\PersianNumber::convert($error)); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo e(route('login.store')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-200">ایمیل</span>
                    <input name="email" value="<?php echo e(old('email')); ?>" autocomplete="email" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required autofocus>
                </label>

                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-200">رمز ورود</span>
                    <input name="password" type="password" autocomplete="current-password" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
                </label>

                <label class="flex items-center gap-3 rounded-2xl bg-slate-950/50 p-3 text-sm text-slate-300">
                    <input name="remember" type="checkbox" value="1" class="rounded border-white/20 bg-slate-900 text-emerald-400 focus:ring-emerald-300">
                    مرا به خاطر بسپار
                </label>

                <button type="submit" class="w-full rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">
                    ورود
                </button>
            </form>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/ayarproi/moshtariyar/resources/views/auth/login.blade.php ENDPATH**/ ?>