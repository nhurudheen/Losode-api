<?php

namespace App\Http\Requests;

use App\Helpers\BaseRequest;
use App\Models\Vendor;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateVendorAccountRequest extends BaseRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'business_address' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:100', Rule::unique(Vendor::class, 'email')->withoutTrashed()],
            'phone_number' => ['required', 'string', 'max:20', Rule::unique(Vendor::class, 'phone_number')->withoutTrashed()],
            'business_name' => ['required', 'string', 'max:100', Rule::unique(Vendor::class, 'business_name')->withoutTrashed()],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
        ];
    }

    public function messages():array
    {
        return [
            'email.unique' => 'The email has already been taken. Kindly choose another email.',
            'phone_number.unique' => 'The phone number has already been taken. Kindly choose another phone number.',
            'password.*' => 'Password must be at least 8 characters and include uppercase, lowercase, number, and symbol.',
            'password.confirmed' => 'The password confirmation does not match.',
            'business_name.unique' => 'The business name has already been taken. Kindly choose another business name.',
        ];
    }
}
