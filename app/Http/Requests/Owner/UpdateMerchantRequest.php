<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateMerchantRequest extends FormRequest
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
        $foodcourt = Auth::user()->foodcourt;

        $manager = $foodcourt
            ? $foodcourt->merchants()->with('users')->find($this->route('id'))?->users->sortBy('id')->first()
            : null;

        $emailRule = Rule::unique('users', 'email');

        if ($manager) {
            $emailRule->ignore($manager->id);
        }

        return [
            'user_name' => 'required|string|max:255',
            'user_email' => ['required', 'email', $emailRule],
            'user_password' => [$manager ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }
}
