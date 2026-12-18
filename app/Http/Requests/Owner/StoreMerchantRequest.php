<?php

namespace App\Http\Requests\Owner;

use App\Http\Requests\Concerns\ValidatesImageUploads;
use Illuminate\Foundation\Http\FormRequest;

class StoreMerchantRequest extends FormRequest
{
    use ValidatesImageUploads;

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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => $this->imageRule(maxKilobytes: 2048),
            'is_active' => 'nullable|boolean',
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|unique:users,email',
            'user_password' => 'required|string|min:8',
        ];
    }
}
