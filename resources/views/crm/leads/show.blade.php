@extends('layouts.panel')

@section('panel')
    <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-black text-white">{{ $lead->full_name }}</h1>
            <p class="mt-2 text-sm text-slate-300">پرونده سرنخ</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('crm.leads.index') }}" class="rounded-2xl bg-white/10 px-5 py-3 font-bold text-white transition hover:bg-white/15">بازگشت</a>
            @if (auth()->user()->hasPermission('leads.edit') && ! $lead->converted_customer_id)
                <form method="post" action="{{ route('crm.leads.make-customer', $lead) }}" onsubmit="return confirm('آیا این سرنخ به مشتری افزوده شود؟')">
                    @csrf
                    <button class="rounded-2xl bg-sky-400 px-5 py-3 font-black text-slate-950 transition hover:bg-sky-300">مشتری شد</button>
                </form>
            @endif
            @if (auth()->user()->hasPermission('leads.edit'))
                <a href="{{ route('crm.leads.edit', $lead) }}" class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">ویرایش</a>
            @endif
            @if (auth()->user()->hasPermission('leads.delete'))
                <form method="post" action="{{ route('crm.leads.destroy', $lead) }}" onsubmit="return confirm('آیا از حذف این سرنخ مطمئن هستید؟')">
                    @csrf
                    @method('delete')
                    <button class="rounded-2xl bg-rose-400 px-5 py-3 font-black text-slate-950 transition hover:bg-rose-300">حذف</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid gap-5 lg:grid-cols-[.9fr_1.1fr]">
        <div class="space-y-5">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/20">
                <h2 class="font-black text-white">اطلاعات اصلی</h2>
                <dl class="mt-5 space-y-4 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-400">شماره همراه</dt><dd class="text-white">{{ $lead->mobile ? \App\Support\PersianNumber::convert($lead->mobile) : 'ثبت نشده' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-400">شماره ثابت</dt><dd class="text-white">{{ $lead->phone ? \App\Support\PersianNumber::convert($lead->phone) : 'ثبت نشده' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-400">ایمیل</dt><dd class="text-white">{{ $lead->email ?: 'ثبت نشده' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-400">شرکت</dt><dd class="text-white">{{ $lead->company_name ?: 'ثبت نشده' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-400">ارزش تقریبی</dt><dd class="text-white">{{ $lead->estimated_value ? \App\Support\PersianNumber::convert(number_format($lead->estimated_value)).' تومان' : 'ثبت نشده' }}</dd></div>
                </dl>
            </div>

            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/20">
                <h2 class="font-black text-white">وضعیت</h2>
                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="rounded-full bg-sky-400/15 px-3 py-1 text-xs font-bold text-sky-200">{{ $lead->statusLabel() }}</span>
                    <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-bold text-slate-200">{{ $lead->owner?->name ?: 'بدون مسئول' }}</span>
                    @if ($lead->customer)
                        <a href="{{ route('crm.customers.show', $lead->customer) }}" class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-bold text-emerald-200">دیدن مشتری</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/20">
                <h2 class="font-black text-white">یادداشت سرنخ</h2>
                <div class="mt-5 space-y-4 text-sm leading-8 text-slate-300">
                    <p><span class="font-bold text-slate-100">راه آشنایی:</span> {{ $lead->source ?: 'ثبت نشده' }}</p>
                    <p><span class="font-bold text-slate-100">دلیل بی‌نتیجه بودن:</span> {{ $lead->lost_reason ?: 'ثبت نشده' }}</p>
                    <p><span class="font-bold text-slate-100">توضیحات:</span> {{ $lead->description ?: 'ثبت نشده' }}</p>
                </div>
            </div>

            <div class="rounded-[2rem] border border-dashed border-white/15 bg-white/5 p-5">
                <h2 class="font-black text-white">پیگیری‌های سرنخ</h2>
                <p class="mt-3 text-sm leading-7 text-slate-400">در مرحله‌های بعد، پیگیری‌ها و گفت‌وگوهای این سرنخ اینجا نمایش داده می‌شود.</p>
            </div>
        </div>
    </div>
@endsection
