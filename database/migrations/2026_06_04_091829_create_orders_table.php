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
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('address_id')
                ->constrained()
                ->onDelete('cascade');

            // Admin quick view
            $table->text('product_summary')
                ->nullable();

            $table->string('payment_method');

            $table->decimal(
                'subtotal',
                10,
                2
            )->default(0);

            $table->decimal(
                'shipping',
                10,
                2
            )->default(100);

            $table->decimal(
                'discount',
                10,
                2
            )->default(0);

            $table->decimal(
                'total_amount',
                10,
                2
            );

            $table->enum(
                'status',
                [
                    'pending',
                    'processing',
                    'shipped',
                    'out_for_delivery',
                    'delivered',
                    'cancelled'
                ]
            )->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
