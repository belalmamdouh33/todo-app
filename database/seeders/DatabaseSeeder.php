<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * زرع الداتابيز ببيانات تجريبية.
     */
    public function run(): void
    {
        // يوزر تجريبي تقدر تسجل بيه على طول
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'مستخدم تجريبي',
                'password' => Hash::make('password'),
            ]
        );

        // شوية مهام جاهزة
        $samples = [
            ['title' => 'أذاكر لارافيل ساعة', 'is_done' => true],
            ['title' => 'أخلّص تصميم صفحة اللوجين', 'is_done' => false],
            ['title' => 'أراجع الكود قبل ما أرفعه', 'is_done' => false],
        ];

        foreach ($samples as $sample) {
            $user->tasks()->firstOrCreate(['title' => $sample['title']], $sample);
        }
    }
}
