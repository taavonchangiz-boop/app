@extends('layouts.panel')

@section('panel')
    <div class="mb-5">
        <h1 class="text-2xl font-black text-white">ویرایش نقش</h1>
        <p class="mt-2 text-sm text-slate-300">نام نقش، وضعیت و دسترسی‌های آن را مدیریت کنید.</p>
    </div>

    <form method="post" action="{{ route('security.roles.update', $role) }}" class="space-y-5 rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-2xl shadow-black/20">
        @csrf
        @method('put')
        @include('security.roles.form', ['role' => $role, 'selectedPermissions' => $selectedPermissions])
        <div class="flex justify-end gap-3">
            <a href="{{ route('security.roles.index') }}" class="rounded-2xl bg-white/10 px-5 py-3 font-bold text-white transition hover:bg-white/15">بازگشت</a>
            <button class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950 transition hover:bg-emerald-300">ذخیره تغییرات</button>
        </div>
    </form>
@endsection
