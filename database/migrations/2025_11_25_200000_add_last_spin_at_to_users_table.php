<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // আগেই থাকলে আবার add করবে না
            if (!Schema::hasColumn('users', 'last_spin_at')) {
                $table->dateTime('last_spin_at')->nullable()->after('spins_today');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'last_spin_at')) {
                $table->dropColumn('last_spin_at');
            }
        });
    }
};
