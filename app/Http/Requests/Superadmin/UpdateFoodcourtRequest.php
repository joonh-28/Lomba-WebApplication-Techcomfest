<?php

namespace App\Http\Requests\Superadmin;

use App\Http\Requests\Concerns\ValidatesImageUploads;
use App\Models\Foodcourt;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFoodcourtRequest extends FormRequest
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
        $foodcourt = Foodcourt::with(['owners', 'merchants.users'])->findOrFail($this->route('id'));

        if ($this->input('form_context') === 'edit') {
            $owner = $foodcourt->owners->sortBy('id')->first();
            $ownerEmailRule = Rule::unique('users', 'email');

            if ($owner) {
                $ownerEmailRule->ignore($owner->id);
            }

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
                'owner_email' => ['required', 'email', $ownerEmailRule],
                'owner_password' => $owner ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'],
            ];
        }

        $rules = [];

        foreach ($foodcourt->owners as $owner) {
            $rules["owners.{$owner->id}.email"] = ['required', 'email', 'distinct', Rule::unique('users', 'email')->ignore($owner->id)];
            $rules["owners.{$owner->id}.password"] = ['nullable', 'string', 'min:8'];
        }

        foreach ($foodcourt->merchants->flatMap(fn ($merchant) => $merchant->users) as $user) {
            $rules["merchant_users.{$user->id}.email"] = ['required', 'email', 'distinct', Rule::unique('users', 'email')->ignore($user->id)];
            $rules["merchant_users.{$user->id}.password"] = ['nullable', 'string', 'min:8'];
        }

        return $rules;
    }
}
