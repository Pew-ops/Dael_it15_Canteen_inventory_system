<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockEntry;
use App\Models\Product;
use App\Models\Supplier;

class StockEntrySeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $suppliers = Supplier::all();
        foreach ($products as $product) {
            foreach ($suppliers->random(2) as $supplier) {
                StockEntry::create([
                    'product_id' => $product->id,
                    'supplier_id' => $supplier->id,
                    'quantity' => rand(10, 100),
                    'delivery_reference' => uniqid('DEL-'),
                ]);
            }
        }
    }
}
