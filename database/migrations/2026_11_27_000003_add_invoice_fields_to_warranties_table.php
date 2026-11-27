<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warranties', function (Blueprint $table): void {
            $table->string('customer_address')->nullable()->after('phone');
            $table->string('license_plate', 40)->nullable()->after('vehicle');
            $table->string('mileage', 40)->nullable()->after('license_plate');
            $table->unsignedInteger('qty')->default(1)->after('brand');
            $table->unsignedBigInteger('unit_price')->default(0)->after('qty');
            $table->unsignedBigInteger('discount')->default(0)->after('unit_price');
            $table->unsignedBigInteger('total_amount')->default(0)->after('discount');
            $table->unsignedTinyInteger('warranty_months')->default(12)->after('total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('warranties', function (Blueprint $table): void {
            $table->dropColumn([
                'customer_address',
                'license_plate',
                'mileage',
                'qty',
                'unit_price',
                'discount',
                'total_amount',
                'warranty_months',
            ]);
        });
    }
};
