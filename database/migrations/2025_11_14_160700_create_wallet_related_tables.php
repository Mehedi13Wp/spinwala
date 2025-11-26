<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Wallet transactions
        if (!Schema::hasTable('wallet_transactions')) {
            Schema::create('wallet_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                      ->constrained()
                      ->cascadeOnDelete();
                $table->bigInteger('coins_change');    // positive or negative
                $table->string('type')->nullable();    // 'spin','bonus','withdraw','referral'
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        // Withdraw requests
        if (!Schema::hasTable('withdraw_requests')) {
            Schema::create('withdraw_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                      ->constrained()
                      ->cascadeOnDelete();

                $table->unsignedBigInteger('coins');   // কত কয়েন উইথড্র হচ্ছে
                $table->decimal('amount', 10, 2);      // কত টাকা (BDT)
                $table->string('method');              // bkash / nagad / rocket
                $table->string('account');             // নম্বর
                $table->string('status')->default('pending'); // pending/approved/paid/rejected
                $table->timestamp('processed_at')->nullable();

                $table->timestamps();
            });
        }

        // Referrals
        if (!Schema::hasTable('referrals')) {
            Schema::create('referrals', function (Blueprint $table) {
                $table->id();

                $table->foreignId('referrer_id')
                      ->constrained('users')
                      ->cascadeOnDelete();

                $table->foreignId('referred_user_id')
                      ->constrained('users')
                      ->cascadeOnDelete();

                $table->unsignedBigInteger('bonus_coins')->default(0);
                $table->timestamps();

                $table->unique(['referrer_id', 'referred_user_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referrals');
        Schema::dropIfExists('withdraw_requests');
        Schema::dropIfExists('wallet_transactions');
    }
};
