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
    Schema::create('products', function (Blueprint $table) {
        $table->id();                                 // ID tự tăng[cite: 1]
        $table->string('name');                       // Name[cite: 1]
        $table->string('sku')->unique();              // SKU (Không được trùng)[cite: 1]
        $table->decimal('price', 15, 2);              // Price[cite: 1]
        $table->integer('quantity')->default(0);      // Quantity[cite: 1]
        $table->text('description')->nullable();      // Description[cite: 1]
        $table->softDeletes();                        // Soft Delete (Bonus)[cite: 1]
        $table->timestamps();                         // Created At, Updated At[cite: 1]

        // Đánh Index cho Name để tối ưu truy vấn 1 triệu sản phẩm[cite: 1]
        $table->index('name');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
