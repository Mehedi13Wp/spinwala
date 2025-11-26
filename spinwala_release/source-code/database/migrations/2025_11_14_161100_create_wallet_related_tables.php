<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Wallet Transactions Table
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // spin, bonus, referral, withdraw, admin
            $table->bigInteger('amount'); // positive or negative
            $table->bigInteger('balance_after');
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // Withdraw Requests Table
        Schema::create('withdraw_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->bigInteger('amount');
            $table->string('method')->default('bkash');
            $table->string('account')->nullable();
            $table->string('status')->default('pending'); // pending / approved / rejected
            $table->text('admin_note')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        // Referral Table
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            $table->foreignId('referrer_id')->constrained('users')->onDelete('cascade');
            $table->bigInteger('bonus_amount')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
        Schema::dropIfExists('withdraw_requests');
        Schema::dropIfExists('wallet_transactions');
    }
};