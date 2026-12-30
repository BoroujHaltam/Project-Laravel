@extends('layouts.app')

@section('title', 'إنشاء حساب')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-2">إنشاء حساب</h1>
        <p class="text-sm text-slate-600 mb-6">واجهة إنشاء حساب جديد (غير مفعّلة حالياً).</p>

        <form action="#" method="GET" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-bold text-slate-800 mb-1">الاسم الكامل</label>
                <input type="text" id="name" name="name" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="student_id" class="block text-sm font-bold text-slate-800 mb-1">الرقم الجامعي</label>
                <input type="text" id="student_id" name="student_id" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="email" class="block text-sm font-bold text-slate-800 mb-1">البريد الإلكتروني الجامعي</label>
                <input type="email" id="email" name="email" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-800 mb-1">كلمة المرور</label>
                <input type="password" id="password" name="password" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-slate-800 mb-1">تأكيد كلمة المرور</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <button type="button" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold">
                إنشاء حساب
            </button>
        </form>
    </div>
</div>
@endsection