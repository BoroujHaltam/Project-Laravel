@extends('layouts.app')

@section('title', 'نسيت كلمة المرور')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-2">نسيت كلمة المرور</h1>
        <p class="text-sm text-slate-600 mb-6">واجهة استعادة كلمة المرور (غير مفعّلة حالياً).</p>

        <form action="#" method="GET" class="space-y-4">
            <div>
                <label for="email" class="block text-sm font-bold text-slate-800 mb-1">البريد الإلكتروني الجامعي</label>
                <input type="email" id="email" name="email" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <button type="button" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold">
                إرسال رابط الاستعادة
            </button>

            <div class="text-center pt-2">
                <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:underline">
                    العودة لتسجيل الدخول
                </a>
            </div>
        </form>
    </div>
</div>
@endsection