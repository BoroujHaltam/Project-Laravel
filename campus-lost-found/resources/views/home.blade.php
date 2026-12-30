@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
<section class="bg-gradient-to-b from-emerald-50 to-slate-50 border-b border-slate-200 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-4">
            منصة الحرم الجامعي للمفقودات والموجودات
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-3">
            فقدت شيئاً داخل الجامعة أو وجدت غرضاً لصاحبه؟
        </h1>
        <p class="text-slate-600 text-base max-w-2xl mx-auto mb-8">
            ابحث بسرعة باسم الغرض، أو أضف بلاغاً جديداً، وعند الاستلام يتم تسجيل أن العنصر انوجد.
        </p>

        {{-- شريط البحث باسم الغرض فقط --}}
        <form action="{{ route('items.index') }}" method="GET" class="bg-white p-3 rounded-2xl shadow-sm border border-slate-200 flex flex-col sm:flex-row gap-3 text-right max-w-2xl mx-auto">
            <div class="flex-1">
                <label for="q" class="sr-only">ابحث باسم الغرض</label>
                <input
                    type="text"
                    id="q"
                    name="q"
                    placeholder="ابحث باسم الغرض (مثال: حقيبة، مفاتيح، سماعات)..."
                    class="w-full rounded-xl border-slate-300 border px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-600"
                >
            </div>
            <div class="flex gap-2 sm:w-56">
                <select name="type" class="w-1/2 rounded-xl border-slate-300 border px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-emerald-600">
                    <option value="all">الكل</option>
                    <option value="lost">مفقود</option>
                    <option value="found">موجود</option>
                </select>
                <button type="submit" class="w-1/2 rounded-xl bg-emerald-600 text-white font-bold text-sm px-4 py-2.5 hover:bg-emerald-700 transition">
                    بحث
                </button>
            </div>
        </form>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('items.create', ['type' => 'lost']) }}" class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-bold hover:bg-rose-700 transition">
                الإبلاغ عن شيء مفقود
            </a>
            <a href="{{ route('items.create', ['type' => 'found']) }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                الإبلاغ عن شيء وجدته
            </a>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <p class="text-xs text-slate-500 font-semibold">إجمالي البلاغات</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <p class="text-xs text-rose-600 font-semibold">مفقودات بانتظار العثور</p>
            <p class="text-2xl font-extrabold text-rose-700 mt-1">{{ $lostCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <p class="text-xs text-emerald-600 font-semibold">موجودات بانتظار الاستلام</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $foundCount }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <p class="text-xs text-sky-600 font-semibold">تم إيجادها واستلامها</p>
            <p class="text-2xl font-extrabold text-sky-700 mt-1">{{ $resolvedCount }}</p>
        </div>
    </div>

    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-extrabold text-slate-900">أحدث البلاغات</h2>
        <a href="{{ route('items.index') }}" class="text-sm font-bold text-emerald-700 hover:underline">
            عرض جميع البلاغات ←
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($recentItems as $item)
            @include('items.partials.card', ['item' => $item])
        @endforeach
    </div>
</section>
@endsection