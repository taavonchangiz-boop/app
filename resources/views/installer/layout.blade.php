<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $pageTitle ?? 'نصب مشتری‌یار' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="min-h-screen px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">
            <header class="mb-6 rounded-3xl border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/20 backdrop-blur">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-400 text-xl font-black text-slate-950">م</div>
                        <div>
                            <p class="text-xl font-black">نصب مشتری‌یار</p>
                            <p class="mt-1 text-sm text-slate-300">راه‌اندازی ساده و مرحله‌به‌مرحله</p>
                        </div>
                    </div>
                    <div class="rounded-2xl bg-slate-900 px-4 py-3 text-sm text-slate-300">
                        مرحله {{ ['','۱','۲','۳','۴','۵','۶'][$step ?? 1] ?? '۱' }} از ۶
                    </div>
                </div>
                <div class="mt-5 grid gap-2 sm:grid-cols-6">
                    @foreach ([1 => 'بررسی', 2 => 'پایگاه داده', 3 => 'برنامه', 4 => 'مدیر', 5 => 'راه‌اندازی', 6 => 'پایان'] as $number => $label)
                        <div class="rounded-2xl px-3 py-3 text-center text-xs font-bold {{ ($step ?? 1) >= $number ? 'bg-emerald-400 text-slate-950' : 'bg-white/5 text-slate-400' }}">
                            {{ $label }}
                        </div>
                    @endforeach
                </div>
            </header>

            @if (session('success'))
                <div class="mb-5 rounded-3xl border border-emerald-300/30 bg-emerald-300/10 p-4 text-sm leading-7 text-emerald-100">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-3xl border border-rose-300/30 bg-rose-300/10 p-4 text-sm leading-7 text-rose-100">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-3xl border border-rose-300/30 bg-rose-300/10 p-4 text-sm leading-7 text-rose-100">
                    <p class="font-black">لطفاً این موردها را بررسی کنید:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ \App\Support\PersianNumber::convert($error) }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/20 backdrop-blur sm:p-7">
                @yield('content')
            </section>
        </div>
    </main>
</body>
</html>
