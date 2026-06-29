@extends('installer.layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-black text-white">اتصال پایگاه داده</h1>
        <p class="mt-3 leading-8 text-slate-300">اطلاعات پایگاه داده‌ای را که در هاست ساخته‌اید وارد کنید.</p>
    </div>

    <form method="post" action="{{ route('installer.database.store') }}" class="space-y-5">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-200">نشانی پایگاه داده</span>
                <input name="host" value="{{ old('host', $data['host'] ?? '127.0.0.1') }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-200">درگاه اتصال</span>
                <input name="port" value="{{ \App\Support\PersianNumber::convert(old('port', $data['port'] ?? '3306')) }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-200">نام پایگاه داده</span>
                <input name="database" value="{{ old('database', $data['database'] ?? '') }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
            </label>
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-slate-200">نام کاربری پایگاه داده</span>
                <input name="username" value="{{ old('username', $data['username'] ?? '') }}" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300" required>
            </label>
            <label class="block sm:col-span-2">
                <span class="mb-2 block text-sm font-bold text-slate-200">رمز پایگاه داده</span>
                <input name="password" type="password" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
            </label>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">بررسی و ادامه</button>
        </div>
    </form>
@endsection
