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
    Schema::create('wisatas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('name');
        $table->text('description');
        $table->decimal('price', 12, 2);
        $table->string('price_type')->default('per_tiket');
        $table->integer('quota')->default(0);
        $table->string('location');
        $table->string('image')->nullable();
        $table->string('opening_info')->nullable(); // contoh: "08.00 - 17.00"
        $table->string('category')->default('general');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wisatas');
    }
};
