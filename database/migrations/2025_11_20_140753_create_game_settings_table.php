<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_settings', function (Blueprint $table) {
            $table->id();

            // প্রতিদিন কতবার স্পিন করা যাবে (default: 10)
            $table->unsignedInteger('spins_per_day')->default(10);

            // প্রতি স্পিনে মিন/ম্যাক্স কয়েন রিওয়ার্ড (default: 10–50)
            $table->unsignedInteger('min_spin_reward')->default(10);
            $table->unsignedInteger('max_spin_reward')->default(50);

            // কয়েন → ডলারে কনভার্সন (default: 1000 coins = $1)
            $table->unsignedInteger('coins_per_dollar')->default(1000);

            // মিনিমাম withdraw কয়েন (default: 50)
            $table->unsignedInteger('min_withdraw_coins')->default(50);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_settings');
    }
};