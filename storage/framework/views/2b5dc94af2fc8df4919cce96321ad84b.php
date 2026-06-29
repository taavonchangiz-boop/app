<?php
    $parts = \App\Support\JalaliDate::parts($value ?? null);
    $currentYear = \App\Support\JalaliDate::currentJalaliYear();
    $prefix = $name;
    $maxDays = \App\Support\JalaliDate::daysInMonth((int) old($prefix.'_year', $parts['year']), (int) old($prefix.'_month', $parts['month']));
?>

<div class="grid gap-3 sm:grid-cols-4" data-jalali-picker>
    <label class="block">
        <span class="mb-2 block text-xs font-bold text-slate-300">روز</span>
        <select name="<?php echo e($prefix); ?>_day" data-jalali-day class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            <?php for($day = 1; $day <= $maxDays; $day++): ?>
                <option value="<?php echo e($day); ?>" <?php if((int) old($prefix.'_day', $parts['day']) === $day): echo 'selected'; endif; ?>><?php echo e(\App\Support\PersianNumber::convert($day)); ?></option>
            <?php endfor; ?>
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-xs font-bold text-slate-300">ماه</span>
        <select name="<?php echo e($prefix); ?>_month" data-jalali-month class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            <?php $__currentLoopData = \App\Support\JalaliDate::monthNames(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $monthName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($month); ?>" <?php if((int) old($prefix.'_month', $parts['month']) === $month): echo 'selected'; endif; ?>><?php echo e($monthName); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-xs font-bold text-slate-300">سال</span>
        <select name="<?php echo e($prefix); ?>_year" data-jalali-year class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            <?php for($year = $currentYear - 1; $year <= $currentYear + 3; $year++): ?>
                <option value="<?php echo e($year); ?>" <?php if((int) old($prefix.'_year', $parts['year']) === $year): echo 'selected'; endif; ?>><?php echo e(\App\Support\PersianNumber::convert($year)); ?></option>
            <?php endfor; ?>
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-xs font-bold text-slate-300">ساعت</span>
        <input name="<?php echo e($prefix); ?>_time" value="<?php echo e(old($prefix.'_time', \App\Support\PersianNumber::convert($parts['time']))); ?>" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
</div>
<?php /**PATH /home/ayarproi/moshtariyar/resources/views/components/jalali-date-select.blade.php ENDPATH**/ ?>