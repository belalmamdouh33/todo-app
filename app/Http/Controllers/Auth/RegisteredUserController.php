<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * عرض صفحة تسجيل حساب جديد.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * حفظ يوزر جديد في الداتابيز.
     */
    public function store(Request $request): RedirectResponse
    {
        // التحقق من البيانات
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // إنشاء اليوزر (الباسورد بيتعمله hash أوتوماتيك من الموديل)
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        event(new Registered($user));

        // تسجيل دخول تلقائي بعد التسجيل
        Auth::login($user);

        return redirect()->route('tasks.index');
    }
}
