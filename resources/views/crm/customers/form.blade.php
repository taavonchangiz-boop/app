<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">نام</span>
        <input name="first_name" value="{{ old('first_name', $customer?->first_name) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">نام خانوادگی</span>
        <input name="last_name" value="{{ old('last_name', $customer?->last_name) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">شماره همراه</span>
        <input name="mobile" value="{{ old('mobile', $customer?->mobile) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">شماره ثابت</span>
        <input name="phone" value="{{ old('phone', $customer?->phone) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">ایمیل</span>
        <input name="email" value="{{ old('email', $customer?->email) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">شرکت</span>
        <input name="company_name" value="{{ old('company_name', $customer?->company_name) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">سمت شغلی</span>
        <input name="job_title" value="{{ old('job_title', $customer?->job_title) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">مسئول مشتری</span>
        <select name="owner_id" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            <option value="">بدون مسئول</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('owner_id', $customer?->owner_id) === (string) $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">وضعیت</span>
        <select name="status" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            <option value="active" @selected(old('status', $customer?->status ?? 'active') === 'active')>فعال</option>
            <option value="potential" @selected(old('status', $customer?->status) === 'potential')>در حال آشنایی</option>
            <option value="inactive" @selected(old('status', $customer?->status) === 'inactive')>غیرفعال</option>
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">اهمیت</span>
        <select name="importance" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            <option value="low" @selected(old('importance', $customer?->importance) === 'low')>معمولی</option>
            <option value="medium" @selected(old('importance', $customer?->importance ?? 'medium') === 'medium')>مهم</option>
            <option value="high" @selected(old('importance', $customer?->importance) === 'high')>خیلی مهم</option>
        </select>
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">استان</span>
        <input name="province" value="{{ old('province', $customer?->province) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">شهر</span>
        <input name="city" value="{{ old('city', $customer?->city) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block md:col-span-2">
        <span class="mb-2 block text-sm font-bold text-slate-200">منبع آشنایی</span>
        <input name="source" value="{{ old('source', $customer?->source) }}" placeholder="مثلاً معرفی، سایت، نمایشگاه یا تماس مستقیم" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white placeholder:text-slate-500 focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block md:col-span-2">
        <span class="mb-2 block text-sm font-bold text-slate-200">نشانی</span>
        <textarea name="address" rows="3" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">{{ old('address', $customer?->address) }}</textarea>
    </label>
    <label class="block md:col-span-2">
        <span class="mb-2 block text-sm font-bold text-slate-200">توضیحات</span>
        <textarea name="description" rows="5" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">{{ old('description', $customer?->description) }}</textarea>
    </label>
</div>
