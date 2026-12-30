<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'مفقودات الحرم الجامعي')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <span class="font-extrabold text-lg text-emerald-700 shrink-0 select-none">
                مفقودات الحرم الجامعي
            </span>

            <nav class="hidden md:flex items-center gap-6 text-sm font-semibold">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-emerald-700' : 'text-slate-600 hover:text-emerald-700' }}">
                    الرئيسية
                </a>
                <a href="{{ route('items.index') }}" class="{{ request()->routeIs('items.index') ? 'text-emerald-700' : 'text-slate-600 hover:text-emerald-700' }}">
                    تصفح المفقودات والموجودات
                </a>
                <a href="{{ route('items.create') }}" class="{{ request()->routeIs('items.create') ? 'text-emerald-700' : 'text-slate-600 hover:text-emerald-700' }}">
                    إضافة بلاغ
                </a>
            </nav>

            <div class="flex items-center gap-2 text-sm font-semibold shrink-0">
                <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50">
                    تسجيل الدخول
                </a>
                <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800">
                    إنشاء حساب
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50">
                        خروج
                    </button>
                </form>
            </div>
        </div>

        <div class="md:hidden border-t border-slate-100 px-4 py-2 flex items-center justify-around text-xs font-semibold">
            <a href="{{ route('home') }}" class="py-1 text-slate-700">الرئيسية</a>
            <a href="{{ route('items.index') }}" class="py-1 text-slate-700">المفقودات والموجودات</a>
            <a href="{{ route('login') }}" class="py-1 text-slate-700">تسجيل الدخول</a>
        </div>
    </header>

    <main class="flex-1">
        @if(session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p>مفقودات الحرم الجامعي</p>
            <p>© {{ date('Y') }} جميع الحقوق محفوظة</p>
        </div>
    </footer>
</body>
</html>