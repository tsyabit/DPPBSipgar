<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->decimal('total', 12, 2)->default(0);

            $table->enum('status', [
                'pending',
                'paid',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->string('payment_method')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('phone')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });


        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->onDelete('cascade');

            $table->enum('service_type', [
                'wisata',
                'kamar',
                'tour_guide'
            ]);

            $table->enum('status', [
                'pending',
                'paid',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->unsignedBigInteger('service_id');

            $table->string('service_name');
            $table->decimal('price', 12, 2);

            $table->integer('quantity')->nullable();

            $table->date('start_date')->after('service_id');
            $table->date('end_date')->after('start_date')->nullable();


            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
