<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('referrals')) {
            Schema::create('referrals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('referrer_id'); // যে রেফার করেছে
                $table->unsignedBigInteger('referred_id'); // যাকে রেফার করেছে
                $table->timestamps();

                $table->index('referrer_id');
                $table->index('referred_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
    }
};
