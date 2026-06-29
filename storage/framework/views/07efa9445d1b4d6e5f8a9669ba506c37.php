<?php if($paginator->hasPages()): ?>
    <nav role="navigation" aria-label="صفحه‌بندی" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="text-sm text-slate-400">
            نمایش <?php echo e(\App\Support\PersianNumber::convert($paginator->firstItem())); ?> تا <?php echo e(\App\Support\PersianNumber::convert($paginator->lastItem())); ?> از <?php echo e(\App\Support\PersianNumber::convert($paginator->total())); ?> مورد
        </div>
        <div class="flex flex-wrap gap-2">
            <?php if($paginator->onFirstPage()): ?>
                <span class="rounded-2xl bg-white/5 px-4 py-2 text-sm text-slate-500">قبلی</span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="rounded-2xl bg-white/10 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/15">قبلی</a>
            <?php endif; ?>

            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span class="rounded-2xl bg-white/5 px-4 py-2 text-sm text-slate-500">…</span>
                <?php endif; ?>

                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span class="rounded-2xl bg-emerald-400 px-4 py-2 text-sm font-black text-slate-950"><?php echo e(\App\Support\PersianNumber::convert($page)); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>" class="rounded-2xl bg-white/10 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/15"><?php echo e(\App\Support\PersianNumber::convert($page)); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="rounded-2xl bg-white/10 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/15">بعدی</a>
            <?php else: ?>
                <span class="rounded-2xl bg-white/5 px-4 py-2 text-sm text-slate-500">بعدی</span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH /home/ayarproi/moshtariyar/resources/views/vendor/pagination/tailwind.blade.php ENDPATH**/ ?>