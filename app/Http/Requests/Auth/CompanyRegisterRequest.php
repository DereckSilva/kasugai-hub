<?php

namespace App\Http\Requests\Auth;

use App\Rules\Cnpj;
use App\Rules\StrongPassword;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Cadastro da empresa: nome, CNPJ, e-mail e senha (issue #43).
 */
class CompanyRegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Remove a máscara do CNPJ e padroniza o e-mail antes de validar.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('cnpj'))) {
            $this->merge([
                'cnpj' => strtoupper(preg_replace('/[\s.\/-]/', '', $this->input('cnpj'))),
            ]);
        }

        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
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
            'name' => ['required', 'string', 'max:255'],
            'cnpj' => ['required', 'string', new Cnpj, Rule::unique('companies', 'cnpj')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('companies', 'email')],
            'password' => ['required', 'string', new StrongPassword, 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome da empresa.',
            'name.max' => 'O nome da empresa pode ter no máximo 255 caracteres.',
            'cnpj.required' => 'Informe o CNPJ.',
            'cnpj.unique' => 'Já existe uma empresa cadastrada com este CNPJ.',
            'email.required' => 'Informe o e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.max' => 'O e-mail pode ter no máximo 255 caracteres.',
            'email.unique' => 'Já existe uma empresa cadastrada com este e-mail.',
            'password.required' => 'Informe a senha.',
            'password.confirmed' => 'As senhas não conferem.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome da empresa',
            'cnpj' => 'CNPJ',
            'email' => 'e-mail',
            'password' => 'senha',
        ];
    }
}
