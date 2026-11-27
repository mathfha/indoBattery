<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Warranty;
use Illuminate\Database\Seeder;

class DemoAdminDataSeeder extends Seeder
{
    public function run(): void
    {
        $brandPricing = [
            'GS Astra' => [720000, 950000],
            'Yuasa' => [260000, 350000],
            'Delkor' => [1150000, 1480000],
            'Amaron' => [890000, 1180000],
            'Varta' => [1350000, 1750000],
            'Furukawa' => [780000, 1020000],
            'Solite' => [820000, 1080000],
            'G-Force' => [650000, 860000],
            'Massiv XP' => [610000, 810000],
            'Faster' => [210000, 290000],
        ];

        foreach ($brandPricing as $name => [$cost, $sell]) {
            Brand::query()->updateOrCreate(
                ['name' => $name],
                [
                    'default_cost_price' => $cost,
                    'default_selling_price' => $sell,
                    'is_active' => true,
                ]
            );
        }

        $productsData = [
            ['sku' => 'GS-NS60', 'name' => 'GS Astra NS60 12V 45Ah', 'brand' => 'GS Astra', 'category' => 'Aki mobil', 'cost' => 720000, 'sell' => 950000, 'months' => 12, 'stock' => 8],
            ['sku' => 'YU-GTZ7S', 'name' => 'Yuasa GTZ7S 12V 6Ah', 'brand' => 'Yuasa', 'category' => 'Aki motor', 'cost' => 260000, 'sell' => 350000, 'months' => 6, 'stock' => 12],
            ['sku' => 'DK-DIN66', 'name' => 'Delkor DIN66 AGM 12V 66Ah', 'brand' => 'Delkor', 'category' => 'Aki mobil', 'cost' => 1150000, 'sell' => 1480000, 'months' => 12, 'stock' => 4],
            ['sku' => 'AM-NS60L', 'name' => 'Amaron Hi-Life NS60L', 'brand' => 'Amaron', 'category' => 'Aki mobil', 'cost' => 890000, 'sell' => 1180000, 'months' => 12, 'stock' => 6],
            ['sku' => 'VT-LN4', 'name' => 'Varta Silver AGM LN4 80Ah', 'brand' => 'Varta', 'category' => 'Aki mobil', 'cost' => 1350000, 'sell' => 1750000, 'months' => 12, 'stock' => 2],
            ['sku' => 'FB-55D23L', 'name' => 'Furukawa 55D23L 12V 60Ah', 'brand' => 'Furukawa', 'category' => 'Aki mobil', 'cost' => 780000, 'sell' => 1020000, 'months' => 12, 'stock' => 5],
            ['sku' => 'SL-80D26L', 'name' => 'Solite CMF 80D26L 70Ah', 'brand' => 'Solite', 'category' => 'Aki mobil', 'cost' => 820000, 'sell' => 1080000, 'months' => 12, 'stock' => 3],
            ['sku' => 'GF-N120', 'name' => 'G-Force N120 Truk & Genset', 'brand' => 'G-Force', 'category' => 'Aki industri', 'cost' => 1450000, 'sell' => 1850000, 'months' => 6, 'stock' => 2],
            ['sku' => 'MX-NS40ZL', 'name' => 'Massiv XP NS40ZL 35Ah', 'brand' => 'Massiv XP', 'category' => 'Aki mobil', 'cost' => 610000, 'sell' => 810000, 'months' => 12, 'stock' => 7],
            ['sku' => 'FS-GTZ5S', 'name' => 'Faster MF GTZ5S 12V 5Ah', 'brand' => 'Faster', 'category' => 'Aki motor', 'cost' => 210000, 'sell' => 290000, 'months' => 3, 'stock' => 15],
        ];

        $products = [];
        foreach ($productsData as $item) {
            $products[$item['sku']] = Product::query()->firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'name' => $item['name'],
                    'brand' => $item['brand'],
                    'category' => $item['category'],
                    'cost_price' => $item['cost'],
                    'selling_price' => $item['sell'],
                    'default_warranty_months' => $item['months'],
                    'stock' => $item['stock'],
                    'is_active' => true,
                ]
            );
        }

        $movementSeeds = [
            ['sku' => 'GS-NS60', 'type' => StockMovement::TYPE_IN, 'qty' => 5, 'notes' => 'Stok masuk distributor GS', 'days_ago' => 6],
            ['sku' => 'YU-GTZ7S', 'type' => StockMovement::TYPE_IN, 'qty' => 6, 'notes' => 'Stok masuk aki motor Yuasa', 'days_ago' => 5],
            ['sku' => 'DK-DIN66', 'type' => StockMovement::TYPE_IN, 'qty' => 3, 'notes' => 'Restock Delkor AGM', 'days_ago' => 5],
            ['sku' => 'AM-NS60L', 'type' => StockMovement::TYPE_IN, 'qty' => 4, 'notes' => 'Stok masuk Amaron', 'days_ago' => 4],
            ['sku' => 'VT-LN4', 'type' => StockMovement::TYPE_IN, 'qty' => 2, 'notes' => 'Restock Varta Eropa', 'days_ago' => 4],
            ['sku' => 'FB-55D23L', 'type' => StockMovement::TYPE_IN, 'qty' => 4, 'notes' => 'Stok masuk Furukawa', 'days_ago' => 3],
            ['sku' => 'SL-80D26L', 'type' => StockMovement::TYPE_IN, 'qty' => 3, 'notes' => 'Stok masuk Solite', 'days_ago' => 2],
            ['sku' => 'GF-N120', 'type' => StockMovement::TYPE_IN, 'qty' => 2, 'notes' => 'Stok masuk aki niaga G-Force', 'days_ago' => 2],
            ['sku' => 'MX-NS40ZL', 'type' => StockMovement::TYPE_IN, 'qty' => 5, 'notes' => 'Stok masuk Massiv XP', 'days_ago' => 1],
            ['sku' => 'FS-GTZ5S', 'type' => StockMovement::TYPE_IN, 'qty' => 8, 'notes' => 'Stok masuk Faster motor', 'days_ago' => 1],
        ];

        foreach ($movementSeeds as $m) {
            $product = $products[$m['sku']];
            StockMovement::query()->firstOrCreate(
                [
                    'product_id' => $product->id,
                    'notes' => $m['notes'],
                ],
                [
                    'type' => $m['type'],
                    'qty' => $m['qty'],
                    'moved_at' => now()->subDays($m['days_ago']),
                ]
            );
        }

        $invoices = [
            ['code' => 'IB-DM01-1001', 'sku' => 'GS-NS60', 'name' => 'Hendra Wijaya', 'phone' => '081251001001', 'addr' => 'Jl. Ahmad Yani KM 5, Banjarmasin', 'plate' => 'DA 1421 PA', 'km' => '48.200', 'vehicle' => 'Toyota Avanza', 'qty' => 1, 'discount' => 120000, 'days_ago' => 6, 'expired' => false],
            ['code' => 'IB-DM02-1002', 'sku' => 'YU-GTZ7S', 'name' => 'Rizky Pratama', 'phone' => '081251001002', 'addr' => 'Banjar Indah Permai, Pemurus Dalam', 'plate' => 'DA 3319 BH', 'km' => '18.500', 'vehicle' => 'Honda PCX 160', 'qty' => 1, 'discount' => 30000, 'days_ago' => 5, 'expired' => false],
            ['code' => 'IB-DM03-1003', 'sku' => 'DK-DIN66', 'name' => 'Fajar Nugroho', 'phone' => '081251001003', 'addr' => 'Jl. Pramuka Komp. Rahayu', 'plate' => 'DA 1908 TC', 'km' => '62.000', 'vehicle' => 'Mazda CX-5', 'qty' => 1, 'discount' => 150000, 'days_ago' => 4, 'expired' => false],
            ['code' => 'IB-DM04-1004', 'sku' => 'AM-NS60L', 'name' => 'Dewi Lestari', 'phone' => '081251001004', 'addr' => 'Jl. Kayu Tangi II, Banjarmasin Utara', 'plate' => 'DA 1188 KL', 'km' => '34.700', 'vehicle' => 'Honda Brio', 'qty' => 1, 'discount' => 100000, 'days_ago' => 3, 'expired' => false],
            ['code' => 'IB-DM05-1005', 'sku' => 'VT-LN4', 'name' => 'Arman Hakim', 'phone' => '081251001005', 'addr' => 'Jl. Gatot Subroto No. 18', 'plate' => 'DA 77 AG', 'km' => '29.400', 'vehicle' => 'BMW X1', 'qty' => 1, 'discount' => 200000, 'days_ago' => 2, 'expired' => false],
            ['code' => 'IB-DM06-1006', 'sku' => 'FB-55D23L', 'name' => 'Siti Rahmah', 'phone' => '081251001006', 'addr' => 'Jl. Sultan Adam, Surgi Mufti', 'plate' => 'DA 1650 VB', 'km' => '55.100', 'vehicle' => 'Toyota Innova', 'qty' => 1, 'discount' => 120000, 'days_ago' => 2, 'expired' => false],
            ['code' => 'IB-DM07-1007', 'sku' => 'SL-80D26L', 'name' => 'Bambang Susilo', 'phone' => '081251001007', 'addr' => 'Jl. Veteran KM 4,5', 'plate' => 'DA 8820 ZM', 'km' => '81.300', 'vehicle' => 'Mitsubishi Pajero', 'qty' => 1, 'discount' => 150000, 'days_ago' => 1, 'expired' => false],
            ['code' => 'IB-DM08-1008', 'sku' => 'GF-N120', 'name' => 'CV Borneo Logistik', 'phone' => '081251001008', 'addr' => 'Jl. Gubernur Soebardjo', 'plate' => 'DA 9044 TR', 'km' => '112.000', 'vehicle' => 'Hino Dutro', 'qty' => 2, 'discount' => 300000, 'days_ago' => 1, 'expired' => false],
            ['code' => 'IB-DM09-1009', 'sku' => 'MX-NS40ZL', 'name' => 'Agus Salim', 'phone' => '081251001009', 'addr' => 'Jl. Kelayan A, Banjarmasin Selatan', 'plate' => 'DA 1204 QW', 'km' => '74.500', 'vehicle' => 'Daihatsu Sigra', 'qty' => 1, 'discount' => 100000, 'days_ago' => 400, 'expired' => true],
            ['code' => 'IB-DM10-1010', 'sku' => 'FS-GTZ5S', 'name' => 'Nadia Putri', 'phone' => '081251001010', 'addr' => 'Jl. Sungai Andai', 'plate' => 'DA 5412 MN', 'km' => '21.800', 'vehicle' => 'Yamaha NMAX', 'qty' => 1, 'discount' => 25000, 'days_ago' => 0, 'expired' => false],
        ];

        foreach ($invoices as $inv) {
            $product = $products[$inv['sku']];
            $purchaseDate = today()->subDays($inv['days_ago']);
            $expiryDate = $inv['expired']
                ? today()->subDays(15)
                : $purchaseDate->copy()->addMonths($product->default_warranty_months);

            Warranty::query()->firstOrCreate(
                ['code' => $inv['code']],
                [
                    'customer_name' => $inv['name'],
                    'phone' => $inv['phone'],
                    'customer_address' => $inv['addr'],
                    'vehicle' => $inv['vehicle'],
                    'license_plate' => $inv['plate'],
                    'mileage' => $inv['km'],
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'brand' => $product->brand,
                    'qty' => $inv['qty'],
                    'cost_price' => $product->cost_price,
                    'unit_price' => $product->selling_price,
                    'discount' => $inv['discount'],
                    'warranty_months' => $product->default_warranty_months,
                    'purchase_date' => $purchaseDate,
                    'expiry_date' => $expiryDate,
                    'notes' => 'Cek alternator normal, tukar tambah aki lama.',
                ]
            );
        }
    }
}
