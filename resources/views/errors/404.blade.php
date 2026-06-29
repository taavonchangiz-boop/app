@extends('layouts.app')

@section('content')
    <section class="grid min-h-screen place-items-center px-4 py-8">
        <div class="w-full max-w-lg rounded-[2rem] border border-white/10 bg-white/10 p-7 text-center shadow-2xl shadow-black/30 backdrop-blur">
            <div class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-amber-400 text-2xl font-black text-slate-950">؟</div>
            <h1 class="mt-6 text-2xl font-black text-white">صفحه پیدا نشد</h1>
            <p class="mt-4 leading-8 text-slate-300">نشانی واردشده پیدا نشد یا ممکن است این بخش جابه‌جا شده باشد.</p>
            <a href="{{ route('home') }}" class="mt-6 inline-flex rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">بازگشت</a>
        </div>
    </section>
@endsection
