<?php

namespace App\Http\Requests\Auth;

use App\Rules\Cnpj;
use App\Rules\StrongPassword;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Login da empresa: CNPJ e senha (issue #45).
 */
class CompanyLoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Remove a máscara do CNPJ antes de validar.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('cnpj'))) {
            $this->merge([
                'cnpj' => strtoupper(preg_replace('/[\s.\/-]/', '', $this->input('cnpj'))),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'cnpj' => ['required', 'string', new Cnpj],
            'password' => ['required', 'string', new StrongPassword],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cnpj.required' => 'Informe o CNPJ.',
            'password.required' => 'Informe a senha.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'cnpj' => 'CNPJ',
            'password' => 'senha',
        ];
    }
}
