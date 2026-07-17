@props(['subtitle' => null, 'title' => 'الدخول'])
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — تطبيق المهام</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md">
        {{-- شعار --}}
        <div class="flex flex-col items-center mb-8">
            <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white text-2xl font-extrabold shadow-lg shadow-brand-500/25">✓</span>
            <h1 class="mt-4 text-2xl font-extrabold">تطبيق المهام</h1>
            <p class="text-sm text-muted mt-1">{{ $subtitle ?? 'نظّم يومك في مكان واحد' }}</p>
        </div>

        {{-- الكارت --}}
        <div class="bg-white rounded-2xl border border-line shadow-sm p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
