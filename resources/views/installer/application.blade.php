@extends('installer.layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-black text-white">تنظیمات برنامه</h1>
        <p class="mt-3 leading-8 text-slate-300">نام و نشانی اصلی برنامه را وارد کنید.</p>
    </div>

    <form method="post" action="{{ route('installer.application.store') }}" class="space-y-5">
        @csrf
        <label class="block">
            <span class="mb-2 block text-sm font-bold text-slate-200">نام برنامه</span>
            <input name="name" value="{{ old('name', $data['name'] ?? 'مشتری‌یار') }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
        </label>
        <label class="block">
            <span class="mb-2 block text-sm font-bold text-slate-200">نشانی برنامه</span>
            <input name="url" value="{{ old('url', $data['url'] ?? url('/')) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
        </label>
        <div class="flex justify-end">
            <button type="submit" class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">ذخیره و ادامه</button>
        </div>
    </form>
@endsection
