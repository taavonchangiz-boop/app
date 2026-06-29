@extends('layouts.panel')
@section('panel')
<h1 class="mb-5 text-2xl font-black text-white">ویرایش پیگیری</h1><form method="post" action="{{ route('work.followups.update',$followUp) }}" class="space-y-5 rounded-[2rem] border border-white/10 bg-white/5 p-5">@csrf @method('put') @include('work.followups.form')<div class="flex justify-end gap-3"><a href="{{ route('work.followups.index') }}" class="rounded-2xl bg-white/10 px-5 py-3 font-bold text-white">بازگشت</a><button class="rounded-2xl bg-emerald-400 px-5 py-3 font-black text-slate-950">ذخیره</button></div></form>
@endsection
