<?php

namespace App\Http\Requests\Superadmin;

use App\Http\Requests\Concerns\ValidatesImageUploads;
use Illuminate\Foundation\Http\FormRequest;

class StoreFoodcourtRequest extends FormRequest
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
            'location' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            ...$this->imageUploadRules('banner_image'),
            'open_time' => 'nullable|date_format:H:i',
            'close_time' => 'nullable|date_format:H:i',
            'total_tables' => 'nullable|integer|min:0|max:100000',
            'is_active' => 'nullable|boolean',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|unique:users,email',
            'owner_password' => 'required|string|min:8',
        ];
    }
}
