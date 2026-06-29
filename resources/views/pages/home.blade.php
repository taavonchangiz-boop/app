@extends('layouts.app')

@section('content')
    <section class="relative isolate overflow-hidden px-5 py-8 sm:px-8 lg:px-12">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,#0ea5e955,transparent_30%),radial-gradient(circle_at_bottom_right,#22c55e44,transparent_32%)]"></div>
        <div class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-7xl flex-col justify-center gap-8">
            <header class="flex items-center justify-between gap-4 rounded-3xl border border-white/10 bg-white/5 px-5 py-4 shadow-2xl shadow-black/20 backdrop-blur">
                <div class="flex items-center gap-3">
                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-400 text-xl font-black text-slate-950">م</div>
                    <div>
                        <p class="text-lg font-black">مشتری‌یار</p>
                        <p class="text-sm text-slate-300">ساخته شده توسط هومن وب</p>
                    </div>
                </div>
                <a href="https://hoomanweb.ir" class="hidden rounded-2xl border border-white/10 px-4 py-2 text-sm text-slate-200 transition hover:border-emerald-300 hover:text-emerald-200 sm:inline-flex">وب‌سایت هومن وب</a>
            </header>

            <div class="grid items-center gap-8 lg:grid-cols-[1.05fr_.95fr]">
                <div class="space-y-7">
                    <div class="inline-flex rounded-full border border-emerald-300/30 bg-emerald-300/10 px-4 py-2 text-sm font-bold text-emerald-200">
                        نسخه پایه در حال آماده‌سازی است
                    </div>
                    <div class="space-y-5">
                        <h1 class="max-w-4xl text-4xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">
                            مدیریت مشتریان، پیگیری‌ها و کارهای روزانه در یک جای ساده و فارسی
                        </h1>
                        <p class="max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                            مشتری‌یار برای کسب‌وکارهایی ساخته می‌شود که می‌خواهند ارتباط با مشتریان را منظم، سریع، امن و قابل پیگیری کنند.
                        </p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                            <p class="text-3xl font-black text-emerald-300">۱۰۰٪</p>
                            <p class="mt-2 text-sm text-slate-300">فارسی و راست‌چین</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                            <p class="text-3xl font-black text-sky-300">۰۱</p>
                            <p class="mt-2 text-sm text-slate-300">شروع زیرساخت پایه</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                            <p class="text-3xl font-black text-amber-300">همیشه</p>
                            <p class="mt-2 text-sm text-slate-300">آماده برای رشد آینده</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-white/10 bg-white/10 p-4 shadow-2xl shadow-black/30 backdrop-blur">
                    <div class="rounded-[1.5rem] bg-slate-950/70 p-5">
                        <div class="mb-5 flex items-center justify-between">
                            <div>
                                <p class="font-black text-white">نمای کلی امروز</p>
                                <p class="mt-1 text-sm text-slate-400">نمونه ظاهر اولیه</p>
                            </div>
                            <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-200">آماده طراحی</span>
                        </div>
                        <div class="space-y-3">
                            <div class="rounded-2xl bg-white/5 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sm text-slate-300">پیگیری‌های امروز</span>
                                    <span class="font-black text-white">۱۲</span>
                                </div>
                                <div class="mt-3 h-2 rounded-full bg-slate-800">
                                    <div class="h-2 w-2/3 rounded-full bg-emerald-400"></div>
                                </div>
                            </div>
                            <div class="rounded-2xl bg-white/5 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sm text-slate-300">مشتریان تازه</span>
                                    <span class="font-black text-white">۸</span>
                                </div>
                                <div class="mt-3 h-2 rounded-full bg-slate-800">
                                    <div class="h-2 w-1/2 rounded-full bg-sky-400"></div>
                                </div>
                            </div>
                            <div class="rounded-2xl bg-white/5 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sm text-slate-300">کارهای عقب‌افتاده</span>
                                    <span class="font-black text-white">۳</span>
                                </div>
                                <div class="mt-3 h-2 rounded-full bg-slate-800">
                                    <div class="h-2 w-1/4 rounded-full bg-amber-400"></div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 rounded-2xl border border-dashed border-white/15 p-4 text-sm leading-7 text-slate-300">
                            این صفحه فقط نمای آغازین زیرساخت است. بخش‌های اصلی پس از تأیید مرحله پایه به‌ترتیب ساخته می‌شوند.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
