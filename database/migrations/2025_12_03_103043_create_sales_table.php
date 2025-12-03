<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('sale_price');
            $table->integer('quantity')->default(1);
            $table->string('buyer_name')->nullable();
            $table->string('buyer_whatsapp', 50)->nullable();
            $table->string('sold_by')->nullable(); // admin name (optional)
            $table->date('sold_at'); // used for monthly analytics
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};