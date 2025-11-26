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
        Schema::create('deposit_requests', function (Blueprint $table) {
            $table->id();

            // কোন user deposit করলো
            $table->unsignedBigInteger('user_id');

            // কয়েন হিসেবে deposit amount (SpinWala কয়েন)
            $table->bigInteger('amount')->default(0);

            // method: usdt, paypal, bkash, nagad, binance_pay ইত্যাদি
            $table->string('method', 50);

            // trx id / transaction id (optional)
            $table->string('trx_id', 190)->nullable();

            // status: pending / approved / rejected
            $table->string('status', 30)->default('approved');

            // extra note
            $table->text('notes')->nullable();

            $table->timestamps();

            // FK index
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deposit_requests');
    }
};
