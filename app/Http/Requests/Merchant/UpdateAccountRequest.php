<?php

namespace App\Http\Requests\Merchant;

use App\Http\Requests\Concerns\ValidatesImageUploads;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateAccountRequest extends FormRequest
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
            'email' => 'required|email|max:255|unique:users,email,'.Auth::id(),
            'merchant_name' => 'nullable|string|max:255',
            'merchant_description' => 'nullable|string',
            'merchant_logo' => $this->imageRule(maxKilobytes: 2048),
            'logo_original' => $this->imageRule(maxKilobytes: 2048),
            ...$this->imageCropRules('logo_crop'),
            'logo_position' => ['nullable', 'regex:/^\d{1,3}% \d{1,3}%$/'],
            'logo_zoom' => ['nullable', 'integer', 'between:100,300'],
            'logo_offset' => ['nullable', 'regex:/^-?\d{1,3}% -?\d{1,3}%$/'],
        ];
    }
}
