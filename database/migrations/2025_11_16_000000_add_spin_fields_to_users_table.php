<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'points')) {
                $table->integer('points')->default(0);
            }

            if (!Schema::hasColumn('users', 'spins_today')) {
                $table->integer('spins_today')->default(0);
            }

            if (!Schema::hasColumn('users', 'spins_left')) {
                $table->integer('spins_left')->default(10);
            }

            if (!Schema::hasColumn('users', 'last_spin_date')) {
                $table->date('last_spin_date')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'points')) {
                $table->dropColumn('points');
            }

            if (Schema::hasColumn('users', 'spins_today')) {
                $table->dropColumn('spins_today');
            }

            if (Schema::hasColumn('users', 'spins_left')) {
                $table->dropColumn('spins_left');
            }

            if (Schema::hasColumn('users', 'last_spin_date')) {
                $table->dropColumn('last_spin_date');
            }
        });
    }
};
