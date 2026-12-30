@extends('layouts.app')

@section('title', $item['title'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-5">
        <a href="{{ route('items.index') }}" class="text-sm font-bold text-emerald-700 hover:underline">
            → العودة إلى قائمة المفقودات والموجودات
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div class="flex items-center gap-2">
                @if($item['type'] === 'lost')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                        بلاغ مفقود
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                        بلاغ موجود
                    </span>
                @endif

                @if($item['status'] === 'resolved')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800">
                        انوجد وتم الاستلام ✓
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        لم يتم تأكيد الاستلام بعد
                    </span>
                @endif
            </div>
            <span class="text-xs text-slate-500">رقم البلاغ: #{{ $item['id'] }}</span>
        </div>

        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 mb-2">{{ $item['title'] }}</h1>
            <p class="text-sm font-semibold text-emerald-700 mb-3">التصنيف: {{ $item['category'] }}</p>
            <p class="text-slate-700 leading-relaxed">{{ $item['description'] }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm">
            <div>
                <span class="block text-xs text-slate-500 font-semibold">المكان داخل الحرم الجامعي</span>
                <span class="font-bold text-slate-900">{{ $item['location'] }}</span>
            </div>
            <div>
                <span class="block text-xs text-slate-500 font-semibold">الوقت / التاريخ</span>
                <span class="font-bold text-slate-900">{{ $item['date_label'] }}</span>
            </div>
            <div>
                <span class="block text-xs text-slate-500 font-semibold">صاحب البلاغ</span>
                <span class="font-bold text-slate-900">{{ $item['reporter_name'] }}</span>
            </div>
            <div>
                <span class="block text-xs text-slate-500 font-semibold">وسيلة التواصل</span>
                <span class="font-bold text-slate-900" dir="ltr">{{ $item['contact_info'] }}</span>
            </div>
        </div>

        {{-- قسم تأكيد الاستلام وكتابة أن العنصر انوجد --}}
        <div class="pt-4 border-t border-slate-200">
            @if($item['status'] === 'resolved')
                <div class="p-4 rounded-xl bg-sky-50 border border-sky-200 text-sky-950">
                    <p class="font-extrabold text-sm mb-1">حالة العنصر: انوجد ✓</p>
                    <p class="text-sm">
                        {{ $item['resolution_note'] ?? 'تم تأكيد أن العنصر انوجد وتم استلامه.' }}
                    </p>
                </div>
            @else
                <h2 class="text-lg font-extrabold text-slate-900 mb-2">تأكيد الاستلام وتسجيل أنه "انوجد"</h2>
                <p class="text-sm text-slate-600 mb-4">
                    بعد استلام الغرض أو العثور عليه، اكتب تفاصيل الاستلام هنا واضغط على زر التأكيد لتسجيل أن العنصر انوجد.
                </p>

                <form action="{{ route('items.markFound', $item['id']) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label for="resolution_note" class="block text-xs font-bold text-slate-700 mb-1">
                            ملاحظة الاستلام / كيف تم إيجاده
                        </label>
                        <input
                            type="text"
                            id="resolution_note"
                            name="resolution_note"
                            placeholder="مثال: انوجد في المكتبة وتم استلامه من قِبل صاحبه..."
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-600"
                        >
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-sky-600 text-white text-sm font-bold hover:bg-sky-700 transition">
                        تأكيد: العنصر انوجد وتم الاستلام
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection