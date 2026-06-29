<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">نام</span>
        <input name="first_name" value="{{ old('first_name', $lead?->first_name) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">نام خانوادگی</span>
        <input name="last_name" value="{{ old('last_name', $lead?->last_name) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">شماره همراه</span>
        <input name="mobile" value="{{ old('mobile', $lead?->mobile) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">شماره ثابت</span>
        <input name="phone" value="{{ old('phone', $lead?->phone) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">ایمیل</span>
        <input name="email" value="{{ old('email', $lead?->email) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">شرکت</span>
        <input name="company_name" value="{{ old('company_name', $lead?->company_name) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">مسئول سرنخ</span>
        <select name="owner_id" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            <option value="">بدون مسئول</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('owner_id', $lead?->owner_id) === (string) $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">وضعیت</span>
        <select name="status" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            <option value="new" @selected(old('status', $lead?->status ?? 'new') === 'new')>تازه</option>
            <option value="talking" @selected(old('status', $lead?->status) === 'talking')>در حال گفتگو</option>
            <option value="ready" @selected(old('status', $lead?->status) === 'ready')>آماده خرید</option>
            <option value="won" @selected(old('status', $lead?->status) === 'won')>مشتری شد</option>
            <option value="lost" @selected(old('status', $lead?->status) === 'lost')>بی‌نتیجه</option>
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">ارزش تقریبی</span>
        <input name="estimated_value" value="{{ old('estimated_value', $lead?->estimated_value) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">راه آشنایی</span>
        <input name="source" value="{{ old('source', $lead?->source) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block md:col-span-2">
        <span class="mb-2 block text-sm font-bold text-slate-200">دلیل بی‌نتیجه بودن</span>
        <textarea name="lost_reason" rows="3" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">{{ old('lost_reason', $lead?->lost_reason) }}</textarea>
    </label>
    <label class="block md:col-span-2">
        <span class="mb-2 block text-sm font-bold text-slate-200">توضیحات</span>
        <textarea name="description" rows="5" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">{{ old('description', $lead?->description) }}</textarea>
    </label>
</div>
