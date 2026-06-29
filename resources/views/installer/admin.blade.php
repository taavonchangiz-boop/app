@extends('installer.layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-black text-white">ساخت مدیر اصلی</h1>
        <p class="mt-3 leading-8 text-slate-300">این حساب، دسترسی کامل اولیه به برنامه خواهد داشت.</p>
    </div>

    <form method="post" action="{{ route('installer.admin.store') }}" class="space-y-5">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-200">نام مدیر</span>
                <input name="name" value="{{ old('name', $data['name'] ?? '') }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-200">ایمیل مدیر</span>
                <input name="email" value="{{ old('email', $data['email'] ?? '') }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
            </label>
            <label class="block sm:col-span-2">
                <span class="mb-2 block text-sm font-bold text-slate-200">شماره همراه</span>
                <input name="mobile" value="{{ old('mobile', $data['mobile'] ?? '') }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-200">رمز ورود</span>
                <input name="password" type="password" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-200">تکرار رمز ورود</span>
                <input name="password_confirmation" type="password" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
            </label>
        </div>
        <div class="rounded-3xl border border-amber-300/30 bg-amber-300/10 p-4 text-sm leading-7 text-amber-100">
            رمز ورود باید دست‌کم هشت نویسه داشته باشد و بهتر است از ترکیب حرف، عدد و نشانه استفاده شود.
        </div>
        <div class="flex justify-end">
            <button type="submit" class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">ذخیره و ادامه</button>
        </div>
    </form>
@endsection
