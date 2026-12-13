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
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20);
            $table->string('address');
            $table->string('city', 100);
            $table->string('shipping_zone', 20);
            $table->text('note')->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->string('payment_method', 20)->default('cod');
            $table->string('payment_status', 20)->default('pending');
            $table->string('transaction_id')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('qty');
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });
    }

        public function down(): void
        {
            Schema::dropIfExists('order_items');
            Schema::dropIfExists('orders');
        }
};
