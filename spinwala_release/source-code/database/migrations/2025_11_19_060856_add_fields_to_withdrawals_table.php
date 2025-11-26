<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('withdrawals', function (Blueprint $table) {
            // user_id কলাম (যে ইউজার উইথড্র করলো)
            $table->unsignedBigInteger('user_id')->after('id');

            // amount: কয়টা coin withdraw করবে
            $table->integer('amount')->after('user_id');

            // method: যেমন BKASH, USDT, PAYPAL
            $table->string('method', 50)->after('amount');

            // wallet / account info
            $table->string('wallet_address', 191)->after('method');

            // status: pending / approved / rejected
            $table->string('status', 20)->default('pending')->after('wallet_address');
        });
    }

    public function down(): void
    {
        Schema::table('withdrawals', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'amount', 'method', 'wallet_address', 'status']);
        });
    }
};
