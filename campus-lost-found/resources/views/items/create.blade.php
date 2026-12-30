@extends('layouts.app')

@section('title', 'إبلاغ عن عنصر')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">إبلاغ عن عنصر (مفقود أو موجود)</h1>
        <p class="text-sm text-slate-600 mt-1">
            أضف بيانات الغرض والمكان الذي فُقد فيه أو وُجد فيه داخل الحرم الجامعي.
        </p>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
            <p class="font-bold mb-1">يرجى مراجعة الحقول التالية:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('items.store') }}" method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf

        @php $selectedType = old('type', $defaultType); @endphp
        <div>
            <label class="block text-sm font-bold text-slate-800 mb-2">نوع البلاغ *</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="flex items-center gap-2.5 p-3.5 rounded-xl border cursor-pointer {{ $selectedType === 'lost' ? 'border-rose-500 bg-rose-50/60' : 'border-slate-300' }}">
                    <input type="radio" name="type" value="lost" @checked($selectedType === 'lost') class="text-rose-600">
                    <div>
                        <span class="block text-sm font-bold text-slate-900">شيء مفقود</span>
                        <span class="block text-xs text-slate-500">فقدت غرضاً وأبحث عنه</span>
                    </div>
                </label>

                <label class="flex items-center gap-2.5 p-3.5 rounded-xl border cursor-pointer {{ $selectedType === 'found' ? 'border-emerald-500 bg-emerald-50/60' : 'border-slate-300' }}">
                    <input type="radio" name="type" value="found" @checked($selectedType === 'found') class="text-emerald-600">
                    <div>
                        <span class="block text-sm font-bold text-slate-900">شيء وجدته (موجود)</span>
                        <span class="block text-xs text-slate-500">لقيت غرضاً وأريد إرجاعه</span>
                    </div>
                </label>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="title" class="block text-sm font-bold text-slate-800 mb-1">اسم الغرض *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="مثال: دفتر ملاحظات، محفظة، سماعة..." class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-600">
            </div>

            <div>
                <label for="category" class="block text-sm font-bold text-slate-800 mb-1">التصنيف *</label>
                <select id="category" name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-emerald-600">
                    @foreach(['إلكترونيات وحقائب', 'مفاتيح ومتعلقات شخصية', 'بطاقات ووثائق', 'كتب ودفاتر', 'أخرى'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="location" class="block text-sm font-bold text-slate-800 mb-1">المكان داخل الحرم الجامعي *</label>
            <input
                type="text"
                id="location"
                name="location"
                value="{{ old('location') }}"
                placeholder="اكتب المكان بالتفصيل (مثال: مبنى كلية تكنولوجيا المعلومات - الطابق الثاني - قاعة 204)"
                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-600"
            >
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="date_label" class="block text-sm font-bold text-slate-800 mb-1">الوقت أو الفترة</label>
                <input type="text" id="date_label" name="date_label" value="{{ old('date_label') }}" placeholder="مثال: اليوم بعد الظهر" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-600">
            </div>

            <div>
                <label for="reporter_name" class="block text-sm font-bold text-slate-800 mb-1">الاسم *</label>
                <input type="text" id="reporter_name" name="reporter_name" value="{{ old('reporter_name') }}" placeholder="اسمك الكامل" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-600">
            </div>

            <div>
                <label for="contact_info" class="block text-sm font-bold text-slate-800 mb-1">وسيلة التواصل *</label>
                <input type="text" id="contact_info" name="contact_info" value="{{ old('contact_info') }}" placeholder="بريد جامعي أو رقم هاتف" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-600">
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-bold text-slate-800 mb-1">الوصف والتفاصيل *</label>
            <textarea id="description" name="description" rows="4" placeholder="اكتب وصفاً واضحاً (اللون، العلامة، أي علامة مميزة)..." class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:outline-none focus:border-emerald-600">{{ old('description') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('items.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">
                إلغاء
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                نشر البلاغ
            </button>
        </div>
    </form>
</div>
@endsection