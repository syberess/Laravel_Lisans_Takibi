<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\License;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
        ];
    }

    public function after(): array{
        return[
            function(Validator $validator){
                if($this->product_id){
                    $hasStock = License::where('product_id', $this->product_id)
                        ->whereNull('user_id')
                        ->exists();
                    if(!$hasStock){
                        $validator->errors()->add('product_id', 'Bu ürün için stokta uygun lisans bulunmamaktadır.');
                    }
                }
            }
        ];
    }
}
