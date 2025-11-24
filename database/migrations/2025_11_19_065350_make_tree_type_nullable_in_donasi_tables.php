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
        Schema::table('donasi_disetujui', function (Blueprint $table) {
            $table->string('tree_type')->nullable()->change();
        });

        Schema::table('donasi_ditolak', function (Blueprint $table) {
            $table->string('tree_type')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donasi_disetujui', function (Blueprint $table) {
            $table->string('tree_type')->nullable(false)->change();
        });

        Schema::table('donasi_ditolak', function (Blueprint $table) {
            $table->string('tree_type')->nullable(false)->change();
        });
    }
};
