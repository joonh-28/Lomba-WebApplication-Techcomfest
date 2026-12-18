<?php

namespace App\Http\Requests\Merchant;

use App\Http\Requests\Concerns\ValidatesImageUploads;
use Illuminate\Foundation\Http\FormRequest;

class MenuItemRequest extends FormRequest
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
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:makanan,minuman,snack,dessert',
            ...$this->imageUploadRules('image', maxKilobytes: 2048),
            'is_available' => 'boolean',
            'is_bestseller' => 'boolean',
        ];
    }

    protected function getRedirectUrl(): string
    {
        $id = $this->route('id');

        return $id
            ? route('merchant.menu.index', ['edit' => $id])
            : route('merchant.menu.index', ['create' => 1]);
    }
}
