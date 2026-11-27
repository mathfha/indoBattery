<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('sku', 64)->nullable()->unique();
            $table->string('name');
            $table->string('brand');
            $table->string('category')->default('Aki mobil');
            $table->unsignedBigInteger('selling_price')->default(0);
            $table->unsignedTinyInteger('default_warranty_months')->default(12);
            $table->integer('stock')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
