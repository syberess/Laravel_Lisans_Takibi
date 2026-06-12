<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\LicenseResource;
use App\Models\User;

class UserLicenseController extends Controller
{
    public function index(User $user){
        return LicenseResource::collection($user->licenses()->with('product')->get());
    }
}
