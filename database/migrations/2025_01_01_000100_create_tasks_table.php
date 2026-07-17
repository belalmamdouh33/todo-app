<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل الميجريشن.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            // كل مهمة مربوطة بيوزر، ولو اليوزر اتمسح مهامه بتتمسح معاه
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->boolean('is_done')->default(false);
            $table->timestamps();
        });
    }

    /**
     * التراجع عن الميجريشن.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
