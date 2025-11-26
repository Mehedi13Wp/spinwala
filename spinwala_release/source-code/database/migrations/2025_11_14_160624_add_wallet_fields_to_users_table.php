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
        Schema::table('users', function (Blueprint $table) {
            // Wallet fields
            $table->unsignedBigInteger('coins')->default(0)->after('password');
            $table->unsignedInteger('spins_today')->default(0)->after('coins');
            $table->date('last_spin_date')->nullable()->after('spins_today');

            // Referral fields
            $table->string('referral_code')->nullable()->unique()->after('last_spin_date');
            $table->foreignId('referred_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // reverse order for safety
            if (Schema::hasColumn('users', 'referred_by')) {
                $table->dropConstrainedForeignId('referred_by');
            }
            if (Schema::hasColumn('users', 'referral_code')) {
                $table->dropColumn('referral_code');
            }
            if (Schema::hasColumn('users', 'last_spin_date')) {
                $table->dropColumn('last_spin_date');
            }
            if (Schema::hasColumn('users', 'spins_today')) {
                $table->dropColumn('spins_today');
            }
            if (Schema::hasColumn('users', 'coins')) {
                $table->dropColumn('coins');
            }
        });
    }
};
