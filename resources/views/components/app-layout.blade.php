@props(['title' => 'مهامي'])
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — تطبيق المهام</title>

    {{-- خط عربي --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    {{-- شريط علوي --}}
    <nav class="bg-white border-b border-line">
        <div class="mx-auto max-w-2xl px-4 h-16 flex items-center justify-between">
            <a href="{{ route('tasks.index') }}" class="flex items-center gap-2 font-extrabold text-lg">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-brand-500 text-white">✓</span>
                مهامي
            </a>

            <div class="flex items-center gap-3">
                <span class="text-sm text-muted hidden sm:inline">أهلاً، {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="text-sm font-medium text-muted hover:text-danger transition rounded-lg px-3 py-1.5 hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                        تسجيل خروج
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- رسالة نجاح --}}
    @if (session('status'))
        <div class="mx-auto max-w-2xl px-4 mt-4">
            <div class="rounded-lg bg-brand-50 border border-brand-100 text-brand-700 text-sm px-4 py-2.5">
                {{ session('status') }}
            </div>
        </div>
    @endif

    <main class="mx-auto max-w-2xl px-4 py-8">
        {{ $slot }}
    </main>
</body>
</html>
