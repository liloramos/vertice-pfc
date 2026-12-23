<?php

namespace App\Http\Requests;

use App\Enums\CustomerType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'name' => [...$presence, 'string', 'max:160'],
            'type' => [...$presence, 'string', Rule::enum(CustomerType::class)],
            'email' => ['nullable', 'string', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[\d ()-]*\d[\d ()-]*$/'],
            'document' => ['nullable', 'string', 'max:20'],
            'source' => ['nullable', 'string', 'max:80'],
            'classification' => ['nullable', 'string', 'max:80'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'responsible_id' => [
                'bail', 'nullable', 'integer', 'min:1', 'max_digits:18',
                Rule::exists('users', 'id')->where('company_id', $this->user()->company_id)
                    ->where('is_active', true),
            ],
        ];
    }
}
