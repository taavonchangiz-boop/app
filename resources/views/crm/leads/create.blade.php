@extends('layouts.panel')

@section('panel')
    <div class="mb-5">
        <h1 class="text-2xl font-black text-white">افزودن سرنخ</h1>
        <p class="mt-2 text-sm text-slate-300">اطلاعات فرد یا شرکتی را که هنوز مشتری نشده است ثبت کنید.</p>
    </div>

    <form method="post" action="{{ route('crm.leads.store') }}" class="space-y-5 rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/20">
        @csrf
        @include('crm.leads.form')
        <div class="flex justify-end gap-3">
            <a href="{{ route('crm.leads.index') }}" class="rounded-2xl bg-white/10 px-5 py-3 font-bold text-white transition hover:bg-white/15">بازگشت</a>
            <button class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">ذخیره سرنخ</button>
        </div>
    </form>
@endsection
