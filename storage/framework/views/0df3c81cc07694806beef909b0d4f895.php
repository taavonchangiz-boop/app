<?php $__env->startSection('content'); ?>
    <div class="min-h-screen bg-slate-950 text-slate-100" x-data="{ sidebarOpen: false }">
        <div class="fixed inset-y-0 right-0 z-50 w-80 translate-x-full border-l border-white/10 bg-slate-950/95 shadow-2xl shadow-black/40 backdrop-blur transition lg:translate-x-0" :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'">
            <aside class="flex h-full flex-col">
                <div class="flex items-center justify-between border-b border-white/10 p-5">
                    <div class="flex items-center gap-3">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-400 text-xl font-black text-slate-950">م</div>
                        <div>
                            <p class="text-xl font-black text-white">مشتری‌یار</p>
                            <p class="mt-1 text-xs text-slate-400">سامانه همراه کسب‌وکار</p>
                        </div>
                    </div>
                    <button type="button" class="rounded-2xl bg-white/10 px-3 py-2 text-sm font-bold text-white lg:hidden" @click="sidebarOpen = false">بستن</button>
                </div>

                <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-5">
                    <div>
                        <p class="mb-3 px-3 text-xs font-black text-emerald-200">پیشخوان</p>
                        <div class="space-y-2">
                            <?php if(auth()->user()->hasPermission('dashboard.view')): ?>
                                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-bold transition <?php echo e(request()->routeIs('dashboard') ? 'bg-emerald-400 text-slate-950' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white'); ?>">
                                    <span>داشبورد</span>
                                    <span>خانه</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <p class="mb-3 px-3 text-xs font-black text-emerald-200">ارتباط با مشتری</p>
                        <div class="space-y-2">
                            <?php if(auth()->user()->hasPermission('customers.view')): ?>
                                <a href="<?php echo e(route('crm.customers.index')); ?>" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-bold transition <?php echo e(request()->routeIs('crm.customers.*') ? 'bg-emerald-400 text-slate-950' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white'); ?>">
                                    <span>مشتریان</span>
                                    <span>پرونده‌ها</span>
                                </a>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('leads.view')): ?>
                                <a href="<?php echo e(route('crm.leads.index')); ?>" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-bold transition <?php echo e(request()->routeIs('crm.leads.*') ? 'bg-emerald-400 text-slate-950' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white'); ?>">
                                    <span>سرنخ‌ها</span>
                                    <span>گفتگوها</span>
                                </a>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('followups.view')): ?>
                                <a href="<?php echo e(route('work.followups.index')); ?>" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-bold transition <?php echo e(request()->routeIs('work.followups.*') ? 'bg-emerald-400 text-slate-950' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white'); ?>">
                                    <span>پیگیری‌ها</span>
                                    <span>یادآوری</span>
                                </a>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('tasks.view')): ?>
                                <a href="<?php echo e(route('work.tasks.index')); ?>" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-bold transition <?php echo e(request()->routeIs('work.tasks.*') ? 'bg-emerald-400 text-slate-950' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white'); ?>">
                                    <span>کارها</span>
                                    <span>امروز</span>
                                </a>
                            <?php endif; ?>
                            <div class="rounded-2xl px-4 py-3 text-sm font-bold text-slate-600">یادداشت‌ها</div>
                        </div>
                    </div>

                    <div>
                        <p class="mb-3 px-3 text-xs font-black text-emerald-200">فروش و محتوا</p>
                        <div class="space-y-2">
                            <div class="rounded-2xl px-4 py-3 text-sm font-bold text-slate-600">محصولات</div>
                            <div class="rounded-2xl px-4 py-3 text-sm font-bold text-slate-600">نوشته‌ها</div>
                            <div class="rounded-2xl px-4 py-3 text-sm font-bold text-slate-600">فروشگاه</div>
                        </div>
                    </div>

                    <div>
                        <p class="mb-3 px-3 text-xs font-black text-emerald-200">گزارش‌ها</p>
                        <div class="space-y-2">
                            <div class="rounded-2xl px-4 py-3 text-sm font-bold text-slate-600">گزارش مشتریان</div>
                            <div class="rounded-2xl px-4 py-3 text-sm font-bold text-slate-600">کارکرد کاربران</div>
                        </div>
                    </div>

                    <div>
                        <p class="mb-3 px-3 text-xs font-black text-emerald-200">مدیریت</p>
                        <div class="space-y-2">
                            <?php if(auth()->user()->hasPermission('users.view')): ?>
                                <a href="<?php echo e(route('security.users.index')); ?>" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-bold transition <?php echo e(request()->routeIs('security.users.*') ? 'bg-emerald-400 text-slate-950' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white'); ?>">
                                    <span>کاربران</span>
                                    <span>افراد</span>
                                </a>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('roles.view')): ?>
                                <a href="<?php echo e(route('security.roles.index')); ?>" class="flex items-center justify-between rounded-2xl px-4 py-3 text-sm font-bold transition <?php echo e(request()->routeIs('security.roles.*') ? 'bg-emerald-400 text-slate-950' : 'bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white'); ?>">
                                    <span>نقش‌ها</span>
                                    <span>دسترسی</span>
                                </a>
                            <?php endif; ?>
                            <div class="rounded-2xl px-4 py-3 text-sm font-bold text-slate-600">تنظیمات</div>
                        </div>
                    </div>
                </nav>

                <div class="border-t border-white/10 p-4">
                    <div class="rounded-3xl bg-white/5 p-4">
                        <p class="font-black text-white"><?php echo e(auth()->user()->name); ?></p>
                        <p class="mt-1 text-xs text-slate-400"><?php echo e(auth()->user()->email); ?></p>
                        <form method="post" action="<?php echo e(route('logout')); ?>" class="mt-4">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full rounded-2xl border border-white/10 px-4 py-3 text-sm font-bold text-slate-200 transition hover:border-rose-300 hover:text-rose-200">خروج</button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>

        <div class="lg:pr-80">
            <header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/85 px-4 py-4 backdrop-blur sm:px-6 lg:px-8">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-emerald-200" data-persian-clock>در حال آماده‌سازی زمان...</p>
                            <h1 class="mt-2 text-2xl font-black text-white"><?php echo e($pageTitle ?? 'داشبورد'); ?></h1>
                        </div>
                        <button type="button" class="rounded-2xl bg-emerald-400 px-4 py-3 text-sm font-black text-slate-950 lg:hidden" @click="sidebarOpen = true">منو</button>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if(auth()->user()->hasPermission('tasks.manage')): ?>
                            <a href="<?php echo e(route('work.tasks.create')); ?>" class="rounded-2xl bg-white/10 px-4 py-3 text-sm font-black text-white transition hover:bg-white/15">افزودن کار</a>
                        <?php endif; ?>
                        <?php if(auth()->user()->hasPermission('leads.create')): ?>
                            <a href="<?php echo e(route('crm.leads.create')); ?>" class="rounded-2xl bg-white/10 px-4 py-3 text-sm font-black text-white transition hover:bg-white/15">افزودن سرنخ</a>
                        <?php endif; ?>
                        <?php if(auth()->user()->hasPermission('customers.create')): ?>
                            <a href="<?php echo e(route('crm.customers.create')); ?>" class="rounded-2xl bg-emerald-400 px-4 py-3 text-sm font-black text-slate-950 transition hover:bg-emerald-300">افزودن مشتری</a>
                        <?php endif; ?>
                        <div class="rounded-2xl bg-white/5 px-4 py-3 text-sm font-bold text-slate-300"><?php echo e(auth()->user()->name); ?></div>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    <?php if(session('success')): ?>
                        <div class="mb-5 rounded-3xl border border-emerald-300/30 bg-emerald-300/10 p-4 text-sm leading-7 text-emerald-100">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="mb-5 rounded-3xl border border-rose-300/30 bg-rose-300/10 p-4 text-sm leading-7 text-rose-100">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div class="mb-5 rounded-3xl border border-rose-300/30 bg-rose-300/10 p-4 text-sm leading-7 text-rose-100">
                            <p class="font-black">لطفاً این موردها را بررسی کنید:</p>
                            <ul class="mt-2 list-inside list-disc space-y-1">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e(\App\Support\PersianNumber::convert($error)); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php echo $__env->yieldContent('panel'); ?>
                </div>
            </main>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/ayarproi/moshtariyar/resources/views/layouts/panel.blade.php ENDPATH**/ ?>