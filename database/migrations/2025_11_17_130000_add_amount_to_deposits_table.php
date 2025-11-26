<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            // যদি আগে থেকে না থাকে, তাহলে amount কলাম যোগ করব
            if (!Schema::hasColumn('deposits', 'amount')) {
                $table->integer('amount')
                    ->after('id')
                    ->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            if (Schema::hasColumn('deposits', 'amount')) {
                $table->dropColumn('amount');
            }
        });
    }
};
