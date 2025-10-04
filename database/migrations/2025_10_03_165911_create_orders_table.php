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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->string('division');
            $table->string('shipment_type');
            $table->string('consignee_name');
            $table->string('consignee_phone');
            $table->string('destination_city');
            $table->string('platform');
            $table->string('consignee_address');
            $table->integer('weight');
            $table->integer('pieces');
            $table->string('product_description');
            $table->decimal('cod_amount', 10, 2);
            $table->decimal('advance_payment', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
