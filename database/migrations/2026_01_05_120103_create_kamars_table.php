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
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penginapan_id')
                ->constrained('penginapans')
                ->onDelete('cascade');

            $table->string('name'); // contoh: Deluxe Room
            $table->string('type')->default('regular');

            $table->decimal('price_per_night', 12, 2);
            $table->integer('capacity');
            $table->integer('stock'); // JUMLAH KAMAR

            $table->text('facilities')->nullable();
            $table->string('image')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};
