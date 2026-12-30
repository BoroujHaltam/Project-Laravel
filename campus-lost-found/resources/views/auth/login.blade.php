@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-2">تسجيل الدخول</h1>
        <p class="text-sm text-slate-600 mb-6">واجهة تسجيل الدخول (غير مفعّلة حالياً).</p>

        <form action="#" method="GET" class="space-y-4">
            <div>
                <label for="email" class="block text-sm font-bold text-slate-800 mb-1">البريد الإلكتروني الجامعي</label>
                <input type="email" id="email" name="email" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-800 mb-1">كلمة المرور</label>
                <input type="password" id="password" name="password" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div class="flex items-center justify-between text-xs">
                <a href="{{ route('password.request') }}" class="font-bold text-emerald-700 hover:underline">
                    نسيت كلمة المرور؟
                </a>
                <a href="{{ route('register') }}" class="font-bold text-slate-600 hover:underline">
                    إنشاء حساب جديد
                </a>
            </div>

            <button type="button" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold">
                تسجيل الدخول
            </button>
        </form>
    </div>
</div>
@endsection