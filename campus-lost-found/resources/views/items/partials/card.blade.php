<article class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between shadow-sm hover:border-emerald-300 transition">
    <div>
        <div class="flex items-center justify-between gap-2 mb-3">
            @if($item['type'] === 'lost')
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                    مفقود
                </span>
            @else
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                    موجود
                </span>
            @endif

            @if($item['status'] === 'resolved')
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800">
                    انوجد ✓
                </span>
            @else
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                    بانتظار المتابعة
                </span>
            @endif
        </div>

        <h3 class="text-lg font-extrabold text-slate-900 mb-1.5">{{ $item['title'] }}</h3>
        <p class="text-xs font-semibold text-emerald-700 mb-2">{{ $item['category'] }}</p>
        <p class="text-sm text-slate-600 line-clamp-2 mb-4">{{ $item['description'] }}</p>
    </div>

    <div class="pt-3 border-t border-slate-100 space-y-2 text-xs text-slate-600">
        <div class="flex items-start gap-1.5">
            <span class="font-bold text-slate-800 shrink-0">المكان:</span>
            <span>{{ $item['location'] }}</span>
        </div>
        <div class="flex items-center justify-between pt-1">
            <span class="text-slate-400">{{ $item['date_label'] }}</span>
            <a href="{{ route('items.show', $item['id']) }}" class="font-bold text-emerald-700 hover:underline">
                التفاصيل والاستلام ←
            </a>
        </div>
    </div>
</article>