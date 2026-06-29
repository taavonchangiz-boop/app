@if ($paginator->hasPages())
    <nav role="navigation" aria-label="صفحه‌بندی" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="text-sm text-slate-400">
            نمایش {{ \App\Support\PersianNumber::convert($paginator->firstItem()) }} تا {{ \App\Support\PersianNumber::convert($paginator->lastItem()) }} از {{ \App\Support\PersianNumber::convert($paginator->total()) }} مورد
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($paginator->onFirstPage())
                <span class="rounded-2xl bg-white/5 px-4 py-2 text-sm text-slate-500">قبلی</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-2xl bg-white/10 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/15">قبلی</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="rounded-2xl bg-white/5 px-4 py-2 text-sm text-slate-500">…</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="rounded-2xl bg-emerald-400 px-4 py-2 text-sm font-black text-slate-950">{{ \App\Support\PersianNumber::convert($page) }}</span>
                        @else
                            <a href="{{ $url }}" class="rounded-2xl bg-white/10 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/15">{{ \App\Support\PersianNumber::convert($page) }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-2xl bg-white/10 px-4 py-2 text-sm font-bold text-white transition hover:bg-white/15">بعدی</a>
            @else
                <span class="rounded-2xl bg-white/5 px-4 py-2 text-sm text-slate-500">بعدی</span>
            @endif
        </div>
    </nav>
@endif
