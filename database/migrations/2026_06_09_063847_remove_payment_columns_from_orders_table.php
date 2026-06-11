
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'orders',
            function (Blueprint $table) {

                if (
                    Schema::hasColumn(
                        'orders',
                        'payment_method'
                    )
                ) {
                    $table->dropColumn(
                        'payment_method'
                    );
                }

                if (
                    Schema::hasColumn(
                        'orders',
                        'payment_status'
                    )
                ) {
                    $table->dropColumn(
                        'payment_status'
                    );
                }

                if (
                    Schema::hasColumn(
                        'orders',
                        'payment_id'
                    )
                ) {
                    $table->dropColumn(
                        'payment_id'
                    );
                }
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'orders',
            function (Blueprint $table) {

                if (
                    !Schema::hasColumn(
                        'orders',
                        'payment_method'
                    )
                ) {

                    $table->string(
                        'payment_method'
                    )->nullable();
                }

                if (
                    !Schema::hasColumn(
                        'orders',
                        'payment_status'
                    )
                ) {

                    $table->string(
                        'payment_status'
                    )->nullable();
                }

                if (
                    !Schema::hasColumn(
                        'orders',
                        'payment_id'
                    )
                ) {

                    $table->string(
                        'payment_id'
                    )->nullable();
                }
            }
        );
    }
};

