<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            // যদি আগে থেকে না থাকে তাহলে add করব
            if (!Schema::hasColumn('deposits', 'user_id')) {
                $table->unsignedBigInteger('user_id')
                    ->after('id')
                    ->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('deposits', function (Blueprint $table) {
            if (Schema::hasColumn('deposits', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
};
