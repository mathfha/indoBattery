<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranties', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('normalized_code')->unique();
            $table->string('customer_name');
            $table->string('phone')->nullable();
            $table->string('vehicle')->nullable();
            $table->string('product_name');
            $table->string('brand');
            $table->date('purchase_date');
            $table->date('expiry_date')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranties');
    }
};
