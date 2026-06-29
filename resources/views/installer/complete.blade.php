@extends('installer.layout')

@section('content')
    <div class="text-center">
        <div class="mx-auto grid h-20 w-20 place-items-center rounded-3xl bg-emerald-400 text-4xl font-black text-slate-950">✓</div>
        <h1 class="mt-6 text-3xl font-black text-white">نصب کامل شد</h1>
        <p class="mx-auto mt-4 max-w-2xl leading-8 text-slate-300">مشتری‌یار با موفقیت آماده شد. از این پس نصب‌کننده قفل است و برنامه از صفحه اصلی در دسترس خواهد بود.</p>
        <div class="mt-7">
            <a href="{{ route('home') }}" class="inline-flex rounded-2xl bg-emerald-400 px-6 py-3 font-black text-slate-950 transition hover:bg-emerald-300">ورود به برنامه</a>
        </div>
    </div>
@endsection
