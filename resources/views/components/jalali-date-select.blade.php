@php
    $parts = \App\Support\JalaliDate::parts($value ?? null);
    $currentYear = \App\Support\JalaliDate::currentJalaliYear();
    $prefix = $name;
    $maxDays = \App\Support\JalaliDate::daysInMonth((int) old($prefix.'_year', $parts['year']), (int) old($prefix.'_month', $parts['month']));
@endphp

<div class="grid gap-3 sm:grid-cols-4" data-jalali-picker>
    <label class="block">
        <span class="mb-2 block text-xs font-bold text-slate-300">روز</span>
        <select name="{{ $prefix }}_day" data-jalali-day class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            @for ($day = 1; $day <= $maxDays; $day++)
                <option value="{{ $day }}" @selected((int) old($prefix.'_day', $parts['day']) === $day)>{{ \App\Support\PersianNumber::convert($day) }}</option>
            @endfor
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-xs font-bold text-slate-300">ماه</span>
        <select name="{{ $prefix }}_month" data-jalali-month class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            @foreach (\App\Support\JalaliDate::monthNames() as $month => $monthName)
                <option value="{{ $month }}" @selected((int) old($prefix.'_month', $parts['month']) === $month)>{{ $monthName }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-xs font-bold text-slate-300">سال</span>
        <select name="{{ $prefix }}_year" data-jalali-year class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            @for ($year = $currentYear - 1; $year <= $currentYear + 3; $year++)
                <option value="{{ $year }}" @selected((int) old($prefix.'_year', $parts['year']) === $year)>{{ \App\Support\PersianNumber::convert($year) }}</option>
            @endfor
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-xs font-bold text-slate-300">ساعت</span>
        <input name="{{ $prefix }}_time" value="{{ old($prefix.'_time', \App\Support\PersianNumber::convert($parts['time'])) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
</div>
