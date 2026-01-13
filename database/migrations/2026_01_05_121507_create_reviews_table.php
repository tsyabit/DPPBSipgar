<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('order_id')
                ->constrained()
                ->onDelete('cascade');

            // Relasi ke item yang direview
            $table->enum('service_type', ['wisata', 'penginapan', 'kamar', 'tour_guide']);
            $table->unsignedBigInteger('service_id');

            $table->tinyInteger('rating')->unsigned(); // 1–5
            $table->text('comment')->nullable();

            $table->timestamps();

            // Satu review per item per order
            $table->unique(['order_id', 'service_type', 'service_id']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
