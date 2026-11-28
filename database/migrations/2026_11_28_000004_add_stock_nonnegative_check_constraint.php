<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $negativeCount = DB::table('products')->where('stock', '<', 0)->count();
        if ($negativeCount > 0) {
            logger()->warning("Skipping chk_stock_nonnegative: {$negativeCount} product(s) have negative stock.");

            return;
        }

        DB::statement('ALTER TABLE products ADD CONSTRAINT chk_stock_nonnegative CHECK (stock >= 0)');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE products DROP CONSTRAINT IF EXISTS chk_stock_nonnegative');
    }
};
