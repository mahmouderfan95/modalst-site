<?php

namespace App\Http\Requests\Front\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name'      => 'required|string|max:255',
            'email'          => 'required|string|email|max:255|unique:users',
            'password'       => 'required|string|min:8',
            'phone_code_id'           => 'required|exists:country_phone_codes,id',
            'phone'          => 'required|string|max:20|unique:users,mobile',
            'date_of_birth'  => 'nullable|date',
            'gender'         => 'nullable|in:men,woman,both',
            'country_id'     => 'nullable|exists:countries,id',
            'currency_id'     => 'nullable|exists:currencies,id',
        ];
    }
}
