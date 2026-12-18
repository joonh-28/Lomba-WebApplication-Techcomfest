<?php

namespace App\Http\Requests\Superadmin;

use App\Http\Requests\Concerns\ValidatesImageUploads;
use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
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
            ...$this->imageUploadRules('image', required: true),
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'link_url' => 'nullable|url:http,https|max:2048',
            'show_button' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];
    }
}
