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
        Schema::table('trees', function (Blueprint $table) {
            if (!Schema::hasColumn('trees', 'tree_type')) {
                $table->string('tree_type')->after('project_id')->nullable();
            }
            if (!Schema::hasColumn('trees', 'image')) {
                $table->string('image')->after('lng')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trees', function (Blueprint $table) {
            //
        });
    }
};
