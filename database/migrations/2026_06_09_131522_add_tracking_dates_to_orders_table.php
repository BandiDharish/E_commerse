<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run Migration
     */
    public function up(): void
    {
        Schema::table(
            'orders',
            function (
                Blueprint $table
            ) {

                $table->timestamp(
                    'expected_delivery_date'
                )->nullable();

                $table->timestamp(
                    'delivered_at'
                )->nullable();

                $table->timestamp(
                    'cancelled_at'
                )->nullable();
            }
        );
    }

    /**
     * Rollback
     */
    public function down(): void
    {
        Schema::table(
            'orders',
            function (
                Blueprint $table
            ) {

                $table->dropColumn([

                    'expected_delivery_date',

                    'delivered_at',

                    'cancelled_at'
                ]);
            }
        );
    }
};
