<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Peran & regu orang di HaloDek (disalin saat sinkron) agar "Beri akses" langsung mengikuti HaloDek. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('halodek_role', 20)->nullable()->after('role');
            $table->string('halodek_team', 50)->nullable()->after('halodek_role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['halodek_role', 'halodek_team']);
        });
    }
};
