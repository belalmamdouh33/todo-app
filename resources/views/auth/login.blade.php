<x-guest-layout title="تسجيل الدخول" subtitle="أهلاً بعودتك 👋">
    <h2 class="text-lg font-bold mb-1">تسجيل الدخول</h2>
    <p class="text-sm text-muted mb-6">أدخل بياناتك للوصول إلى مهامك.</p>

    {{-- أخطاء عامة --}}
    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-100 text-danger text-sm px-4 py-2.5">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- البريد --}}
        <div>
            <label for="email" class="block text-sm font-medium mb-1.5">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                autocomplete="username"
                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                placeholder="name@example.com">
        </div>

        {{-- كلمة المرور --}}
        <div>
            <label for="password" class="block text-sm font-medium mb-1.5">كلمة المرور</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                placeholder="••••••••">
        </div>

        {{-- تذكرني --}}
        <label class="flex items-center gap-2 text-sm text-muted cursor-pointer select-none">
            <input type="checkbox" name="remember" class="rounded border-line text-brand-500 focus:ring-brand-500">
            تذكّرني
        </label>

        <button type="submit"
            class="w-full rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-bold py-2.5 text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
            دخول
        </button>
    </form>

    <p class="text-sm text-muted text-center mt-6">
        معندكش حساب؟
        <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:text-brand-700">أنشئ حساب</a>
    </p>
</x-guest-layout>
