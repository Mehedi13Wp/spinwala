<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deposits', function (Blueprint $table) {

            // amount
            if (!Schema::hasColumn('deposits', 'amount')) {
                $table->integer('amount')->default(0)->after('id');
            }

            // user_id
            if (!Schema::hasColumn('deposits', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('amount');
            }

            // method
            if (!Schema::hasColumn('deposits', 'method')) {
                $table->string('method', 50)->nullable()->after('user_id');
            }

            // trx_id
            if (!Schema::hasColumn('deposits', 'trx_id')) {
                $table->string('trx_id')->nullable()->after('method');
            }

            // wallet_address
            if (!Schema::hasColumn('deposits', 'wallet_address')) {
                $table->string('wallet_address')->nullable()->after('trx_id');
            }

            // network
            if (!Schema::hasColumn('deposits', 'network')) {
                $table->string('network', 50)->nullable()->after('wallet_address');
            }

            // payer_email
            if (!Schema::hasColumn('deposits', 'payer_email')) {
                $table->string('payer_email')->nullable()->after('network');
            }

            // status
            if (!Schema::hasColumn('deposits', 'status')) {
                $table->string('status', 20)->default('pending')->after('payer_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            // চাইলে future এ drop করতে পারবে
            if (Schema::hasColumn('deposits', 'amount'))         $table->dropColumn('amount');
            if (Schema::hasColumn('deposits', 'user_id'))        $table->dropColumn('user_id');
            if (Schema::hasColumn('deposits', 'method'))         $table->dropColumn('method');
            if (Schema::hasColumn('deposits', 'trx_id'))         $table->dropColumn('trx_id');
            if (Schema::hasColumn('deposits', 'wallet_address')) $table->dropColumn('wallet_address');
            if (Schema::hasColumn('deposits', 'network'))        $table->dropColumn('network');
            if (Schema::hasColumn('deposits', 'payer_email'))    $table->dropColumn('payer_email');
            if (Schema::hasColumn('deposits', 'status'))         $table->dropColumn('status');
        });
    }
};
