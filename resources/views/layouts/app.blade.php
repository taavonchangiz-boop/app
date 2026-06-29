<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="مشتری‌یار، سامانه فارسی مدیریت مشتریان، پیگیری‌ها، کارها و ارتباطات کسب‌وکارها">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $pageTitle ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <main class="min-h-screen">
        {{ $slot ?? '' }}
        @yield('content')
    </main>
</body>
</html>
