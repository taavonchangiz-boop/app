<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">نام نقش</span>
        <input name="display_name" value="{{ old('display_name', $role?->display_name) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
    </label>
    <label class="block">
        <span class="mb-2 block text-sm font-bold text-slate-200">وضعیت</span>
        <select name="is_active" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" {{ $role?->is_system ? 'disabled' : '' }}>
            <option value="1" @selected(old('is_active', $role?->is_active ? '1' : '0') === '1')>فعال</option>
            <option value="0" @selected(old('is_active', $role?->is_active ? '1' : '0') === '0')>غیرفعال</option>
        </select>
        @if ($role?->is_system)
            <input type="hidden" name="is_active" value="1">
        @endif
    </label>
    <label class="block md:col-span-2">
        <span class="mb-2 block text-sm font-bold text-slate-200">توضیح</span>
        <textarea name="description" rows="3" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">{{ old('description', $role?->description) }}</textarea>
    </label>
</div>

<div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5">
    <h2 class="font-black text-white">دسترسی‌های نقش</h2>
    @if ($role?->is_system)
        <p class="mt-3 text-sm leading-7 text-amber-200">این نقش سیستمی است و همیشه دسترسی کامل دارد.</p>
    @else
        <div class="mt-5 space-y-5">
            @foreach ($permissions as $group => $items)
                <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                    <h3 class="font-black text-emerald-200">{{ $group }}</h3>
                    <div class="mt-4 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($items as $permission)
                            <label class="flex items-start gap-3 rounded-2xl bg-slate-950/60 p-4 text-sm text-slate-200">
                                <input name="permissions[]" type="checkbox" value="{{ $permission->id }}" class="mt-1 rounded border-white/20 bg-slate-900 text-emerald-400 focus:ring-emerald-300" @checked(in_array((string) $permission->id, array_map('strval', old('permissions', $selectedPermissions)), true))>
                                <span>
                                    <span class="block font-bold text-white">{{ $permission->display_name }}</span>
                                    <span class="mt-1 block text-xs leading-6 text-slate-400">{{ $permission->description }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
