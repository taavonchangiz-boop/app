@extends('installer.layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-black text-white">بررسی آماده بودن هاست</h1>
        <p class="mt-3 leading-8 text-slate-300">در این مرحله بررسی می‌کنیم که هاست شما برای اجرای مشتری‌یار آماده باشد.</p>
    </div>

    <div class="space-y-3">
        @foreach ($requirements as $requirement)
            <div class="flex flex-col gap-3 rounded-3xl border border-white/10 bg-slate-950/50 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-black text-white">{{ $requirement['title'] }}</p>
                    <p class="mt-1 text-sm leading-7 text-slate-400">{{ $requirement['hint'] }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="rounded-2xl bg-white/5 px-3 py-2 text-sm text-slate-300">{{ $requirement['current'] }}</span>
                    @if ($requirement['status'])
                        <span class="rounded-2xl bg-emerald-400 px-3 py-2 text-sm font-black text-slate-950">آماده</span>
                    @else
                        <span class="rounded-2xl bg-rose-400 px-3 py-2 text-sm font-black text-slate-950">نیاز به اصلاح</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <form method="post" action="{{ route('installer.requirements.confirm') }}" class="mt-6 flex justify-end">
        @csrf
        <button type="submit" class="rounded-2xl px-5 py-3 font-black transition {{ $passed ? 'bg-emerald-400 text-slate-950 hover:bg-emerald-300' : 'cursor-not-allowed bg-slate-700 text-slate-400' }}" {{ $passed ? '' : 'disabled' }}>
            ادامه نصب
        </button>
    </form>
@endsection
