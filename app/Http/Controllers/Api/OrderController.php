<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\LicenseResource;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, OrderService $orderService){
        $license = $orderService-> create(
            $request->integer('user_id'),
            $request->integer('product_id')
        );
        return response()->json([
            'message'=>'Sipariş başarıyla oluşturuldu.',
            'data'=> new LicenseResource($license),
        ], 201);
    }
}
