<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Product;
#[Signature('app:report-stock')]
#[Description('Command description')]
class ReportStock extends Command
{
    /**
     * Execute the console command.
     */
    public function handle():int
    {
        $products = Product::withCount([
            'licenses as available_stock'=> function($query){
                $query->whereNull('user_id');

            }
        ])
        ->having('available_stock','<',5)
        ->get();
        if($products->isEmpty()){
            $this->info('Stokta 5 adetten az lisansı olan ürün bulunmamaktadır.');
            return self::SUCCESS;
        }

        $this->table(
            ['ID','Ürün','Mevcut Stok'],
            $products->map(function($product){
                return[
                    $product->id,
                    $product->name,
                    $product->available_stock,
                ];
            })
        );
        return self::SUCCESS;
    }
}
