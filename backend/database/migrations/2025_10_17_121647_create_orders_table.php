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
            $table->string('source')->default('shopify');
            $table->string('shopify_order_id')->unique();
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();
            $table->json('items');
            $table->decimal('total_price', 12, 2)->default(0);
            $table->string('currency', 8)->nullable();
            $table->string('payment_method')->nullable();
            $table->json('shipping_address')->nullable();
            $table->enum('status', ['new','confirmed','packed','out-for-delivery','delivered','cancelled','returned'])->default('new');
            $table->string('shopify_tags')->nullable();
            $table->timestamp('ordered_at')->nullable();
            $table->timestamps();
            $table->index(['status']);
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
