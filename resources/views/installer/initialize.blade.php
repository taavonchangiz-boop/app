@extends('installer.layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-black text-white">آماده‌سازی نهایی</h1>
        <p class="mt-3 leading-8 text-slate-300">اکنون برنامه تنظیمات را ذخیره می‌کند، کلید امنیتی می‌سازد و ساختار پایگاه داده را آماده می‌کند.</p>
    </div>

    <div class="rounded-3xl border border-white/10 bg-slate-950/50 p-5 text-sm leading-8 text-slate-300">
        پیش از ادامه مطمئن شوید اطلاعات واردشده درست است. پس از پایان نصب، نصب‌کننده قفل می‌شود.
    </div>

    <form method="post" action="{{ route('installer.initialize.run') }}" class="mt-6 flex justify-end">
        @csrf
        <button type="submit" class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">شروع آماده‌سازی</button>
    </form>
@endsection
