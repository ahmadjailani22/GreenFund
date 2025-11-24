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
        if (!Schema::hasTable('trees')) {
            Schema::create('trees', function (Blueprint $table) {
                $table->id();
                $table->foreignId('donation_id')->constrained('donasis')->onDelete('cascade');
                $table->string('tree_type');
                $table->decimal('lat', 10, 8);
                $table->decimal('lng', 11, 8);
                $table->string('image')->nullable();
                $table->enum('status', ['planted', 'approved'])->default('planted');
                $table->string('planted_by');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trees');
    }
};
