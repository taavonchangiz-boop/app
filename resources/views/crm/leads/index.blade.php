@extends('layouts.panel')

@section('panel')
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-black text-white">مدیریت سرنخ‌ها</h1>
            <p class="mt-2 text-sm text-slate-300">افرادی را که هنوز مشتری نشده‌اند، پیگیری کنید.</p>
        </div>
        @if (auth()->user()->hasPermission('leads.create'))
            <a href="{{ route('crm.leads.create') }}" class="rounded-2xl bg-emerald-400 px-5 py-3 text-center font-black text-slate-950 transition hover:bg-emerald-300">افزودن سرنخ</a>
        @endif
    </div>

    <form method="get" class="mb-5 rounded-3xl border border-white/10 bg-white/5 p-4">
        <div class="grid gap-3 lg:grid-cols-[1fr_.45fr_auto]">
            <input name="search" value="{{ $search }}" placeholder="جستجو با نام، شماره، ایمیل یا شرکت" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white placeholder:text-slate-500 focus:border-emerald-300 focus:ring-emerald-300">
            <select name="status" class="w-full rounded-2xl border-white/10 bg-slate-950/70 text-white focus:border-emerald-300 focus:ring-emerald-300">
                <option value="">همه وضعیت‌ها</option>
                <option value="new" @selected($status === 'new')>تازه</option>
                <option value="talking" @selected($status === 'talking')>در حال گفتگو</option>
                <option value="ready" @selected($status === 'ready')>آماده خرید</option>
                <option value="won" @selected($status === 'won')>مشتری شد</option>
                <option value="lost" @selected($status === 'lost')>بی‌نتیجه</option>
            </select>
            <button class="rounded-2xl bg-white/10 px-5 py-3 font-bold text-white transition hover:bg-white/15">جستجو</button>
        </div>
    </form>

    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 shadow-2xl shadow-black/20">
        <div class="hidden grid-cols-[1.2fr_.9fr_.8fr_.8fr_.8fr_.8fr] gap-4 border-b border-white/10 px-5 py-4 text-sm font-black text-slate-300 lg:grid">
            <div>سرنخ</div>
            <div>تماس</div>
            <div>مسئول</div>
            <div>ارزش</div>
            <div>وضعیت</div>
            <div>کارها</div>
        </div>
        <div class="divide-y divide-white/10">
            @forelse ($leads as $lead)
                <div class="grid gap-4 px-5 py-4 lg:grid-cols-[1.2fr_.9fr_.8fr_.8fr_.8fr_.8fr] lg:items-center">
                    <div>
                        <a href="{{ route('crm.leads.show', $lead) }}" class="font-black text-white transition hover:text-emerald-200">{{ $lead->full_name }}</a>
                        <p class="mt-1 text-sm text-slate-400">{{ $lead->company_name ?: 'بدون نام شرکت' }}</p>
                    </div>
                    <div class="text-sm leading-7 text-slate-300">
                        <p>{{ $lead->mobile ? \App\Support\PersianNumber::convert($lead->mobile) : 'بدون شماره همراه' }}</p>
                        <p class="text-slate-500">{{ $lead->email ?: 'بدون ایمیل' }}</p>
                    </div>
                    <div class="text-sm text-slate-300">{{ $lead->owner?->name ?: 'بدون مسئول' }}</div>
                    <div class="text-sm text-slate-300">{{ $lead->estimated_value ? \App\Support\PersianNumber::convert(number_format($lead->estimated_value)).' تومان' : 'ثبت نشده' }}</div>
                    <div><span class="rounded-full bg-sky-400/15 px-3 py-1 text-xs font-bold text-sky-200">{{ $lead->statusLabel() }}</span></div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('crm.leads.show', $lead) }}" class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15">نمایش</a>
                        @if (auth()->user()->hasPermission('leads.edit'))
                            <a href="{{ route('crm.leads.edit', $lead) }}" class="rounded-xl bg-white/10 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/15">ویرایش</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <p class="font-black text-white">هنوز سرنخی ثبت نشده است.</p>
                    <p class="mt-2 text-sm text-slate-400">برای شروع، نخستین سرنخ را اضافه کنید.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-5">{{ $leads->links() }}</div>
@endsection
