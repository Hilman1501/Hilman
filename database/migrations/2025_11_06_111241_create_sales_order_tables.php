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
        // Table 1: SO + Customer + Item
        Schema::create('sales_order_customers', function (Blueprint $table) {
            $table->id();
            $table->string('so_number')->unique(); // SO Number (Primary Key)
            $table->string('customer_name'); // Nama Customer
            $table->string('item_name')->nullable(); // Nama Barang
            $table->timestamps();
            
            // Index untuk performa
            $table->index('so_number');
        });

        // Table 2: SO + No DO
        Schema::create('sales_order_delivery_orders', function (Blueprint $table) {
            $table->id();
            $table->string('so_number'); // SO Number (Foreign Key)
            $table->string('no_do'); // Delivery Order Number
            $table->timestamps();
            
            // Index untuk performa
            $table->index('so_number');
            $table->index('no_do');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_order_delivery_orders');
        Schema::dropIfExists('sales_order_customers');
    }
};