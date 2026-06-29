<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">نام</span>
        <input name="name" value="{{ old('name', $user?->name) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">ایمیل</span>
        <input name="email" value="{{ old('email', $user?->email) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">شماره همراه</span>
        <input name="mobile" value="{{ old('mobile', $user?->mobile) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">وضعیت</span>
        <select name="status" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" {{ $user?->is_primary_admin ? 'disabled' : '' }}>
            <option value="active" @selected(old('status', $user?->status ?? 'active') === 'active')>فعال</option>
            <option value="inactive" @selected(old('status', $user?->status) === 'inactive')>غیرفعال</option>
        </select>
        @if ($user?->is_primary_admin)
            <input type="hidden" name="status" value="active">
        @endif
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">رمز ورود</span>
        <input name="password" type="password" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" {{ $user ? '' : 'required' }}>
        @if ($user)
            <span class="mt-2 block text-xs text-slate-400">اگر نمی‌خواهید رمز تغییر کند، این بخش را خالی بگذارید.</span>
        @endif
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">تکرار رمز ورود</span>
        <input name="password_confirmation" type="password" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" {{ $user ? '' : 'required' }}>
    </label>
</div>

<div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
    <h2 class="font-black text-white">نقش‌های کاربر</h2>
    @if ($user?->is_primary_admin)
        <p class="mt-3 text-sm leading-7 text-amber-200">مدیر اصلی همیشه دسترسی کامل دارد و نقش‌های او قابل تغییر نیست.</p>
    @else
        <div class="mt-4 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($roles as $role)
                <label class="flex items-start gap-3 rounded-2xl bg-white/5 p-4 text-sm text-slate-200">
                    <input name="roles[]" type="checkbox" value="{{ $role->id }}" class="mt-1 rounded border-white/20 bg-slate-900 text-emerald-400 focus:ring-emerald-300" @checked(in_array($role->id, old('roles', $selectedRoles), true))>
                    <span>
                        <span class="block font-bold text-white">{{ $role->display_name }}</span>
                        <span class="mt-1 block text-xs leading-6 text-slate-400">{{ $role->description ?: 'بدون توضیح' }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    @endif
</div>
