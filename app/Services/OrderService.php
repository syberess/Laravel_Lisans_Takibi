<?php
namespace App\Services;
use App\Jobs\SendLicenseEmailJob;
use App\Models\License;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;


class OrderService
{
    public function create(int $userId, int $productId):License{
        return DB::transaction(function() use($userId, $productId){
            $license = License::where('product_id', $productId)->whereNull('user_id')->lockForUpdate()->first();
            if(!$license){
                throw ValidationException::withMessages([
                    'product_id' => ['Bu ürün için stokta uygun lisans bulunmamaktadır.']
                ]);
            }
            $license->update([
                'user_id' => $userId,
            ]);
            SendLicenseEmailJob::dispatch($license);
            return $license->load('product');
        });
    }
}