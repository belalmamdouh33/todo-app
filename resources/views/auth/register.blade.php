<x-guest-layout title="حساب جديد" subtitle="ابدأ بتنظيم مهامك 🚀">
    <h2 class="text-lg font-bold mb-1">إنشاء حساب</h2>
    <p class="text-sm text-muted mb-6">دقيقة واحدة وتبقى جاهز.</p>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-100 text-danger text-sm px-4 py-2.5">
            <ul class="space-y-1 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- الاسم --}}
        <div>
            <label for="name" class="block text-sm font-medium mb-1.5">الاسم</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                autocomplete="name"
                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                placeholder="اسمك">
        </div>

        {{-- البريد --}}
        <div>
            <label for="email" class="block text-sm font-medium mb-1.5">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                autocomplete="username"
                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                placeholder="name@example.com">
        </div>

        {{-- كلمة المرور --}}
        <div>
            <label for="password" class="block text-sm font-medium mb-1.5">كلمة المرور</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                placeholder="8 حروف على الأقل">
        </div>

        {{-- تأكيد كلمة المرور --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1.5">تأكيد كلمة المرور</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                autocomplete="new-password"
                class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                placeholder="••••••••">
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-bold py-2.5 text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
            إنشاء الحساب
        </button>
    </form>

    <p class="text-sm text-muted text-center mt-6">
        عندك حساب بالفعل؟
        <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700">سجّل دخول</a>
    </p>
</x-guest-layout>
