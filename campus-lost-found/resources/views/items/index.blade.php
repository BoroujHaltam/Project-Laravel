@extends('layouts.app')

@section('title', 'تصفح المفقودات والموجودات')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">قائمة المفقودات والموجودات</h1>
            <p class="text-sm text-slate-600 mt-1">الأغراض المفقودة والموجودة داخل الحرم الجامعي.</p>
        </div>
        <a href="{{ route('items.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition">
            + إضافة بلاغ جديد
        </a>
    </div>

    @if(empty($items))
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
            <p class="text-slate-700 font-bold mb-2">لا توجد أغراض معروضة حالياً.</p>
            <a href="{{ route('items.create') }}" class="inline-block mt-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-bold">
                إضافة بلاغ جديد
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($items as $item)
                @include('items.partials.card', ['item' => $item])
            @endforeach
        </div>
    @endif
</div>
@endsection