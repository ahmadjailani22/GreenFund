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
        if (!Schema::hasTable('tree_images')) {
            Schema::create('tree_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tree_id')->constrained('trees')->onDelete('cascade');
                $table->longText('image_data');
                $table->string('image_type')->default('jpeg');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tree_images');
    }
};
