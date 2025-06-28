<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Item;
use Illuminate\Support\Str;

class ProductSkuGenerator extends Command
{
    protected $signature = 'product:sku';
    protected $description = 'Generate SKU for products with missing SKUs';

    public function handle()
    {
        $this->info("🔧 Starting SKU generation...");

        Item::with(['brand', 'category', 'subcategory', 'childcategory'])
            ->where(function ($query) {
                $query->whereNull('sku')->orWhere('sku', '');
            })
            ->chunkById(100, function ($items) {
                foreach ($items as $item) {
                    $sku = $this->generateSKU($item);
                    $item->sku = $sku;
                    $item->saveQuietly();

                    $this->line("✅ SKU: {$sku} set for item ID {$item->id}");
                }
            });

        $this->info("🎉 Done! SKUs generated successfully.");
    }

    protected function generateSKU($item)
    {
        $brandName = optional($item->brand)->name ?? 'NA';
        $catName = optional($item->category)->name ?? 'CAT';
        $subcatName = optional($item->subcategory)->name ?? 'SUB';
        $childcatName = optional($item->childcategory)->name ?? 'CHILD';

        $brandCode = strtoupper(Str::slug(Str::limit($brandName, 3, ''), ''));
        $catCode = strtoupper(Str::slug(Str::limit($catName, 4, ''), ''));
        $subcatCode = strtoupper(Str::slug(Str::limit($subcatName, 4, ''), ''));
        $childcatCode = strtoupper(Str::slug(Str::limit($childcatName, 4, ''), ''));

        $idPart = str_pad($item->id, 6, '0', STR_PAD_LEFT);

        return "{$brandCode}-{$catCode}-{$subcatCode}-{$childcatCode}-{$idPart}";
    }
}
