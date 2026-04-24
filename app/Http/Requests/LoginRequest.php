<?php

namespace App\Http\Requests;

use App\Helpers\BaseRequest;
use App\Models\Vendor;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class LoginRequest extends BaseRequest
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
            'email' => ['required', 'email', 'max:100', Rule::exists(Vendor::class, 'email')->withoutTrashed()],
            'password' => ['required', 'string'],
        ];
    }

    public function messages():array
    {
        return [
            'email.exists' => 'Invalid email or password.',
        ];
    }
}
