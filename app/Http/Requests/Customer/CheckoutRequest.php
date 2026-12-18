<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'foodcourt_id' => 'required|exists:foodcourts,id',
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|string|max:50',
            'phone_number' => 'required|string|max:20',
            'cart' => 'required|json',
        ];
    }
}
