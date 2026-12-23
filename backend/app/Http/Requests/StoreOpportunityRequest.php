<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOpportunityRequest extends FormRequest
{
    public function rules(): array
    {
        $companyId = $this->user()->company_id;
        $id = ['bail', 'required', 'integer', 'min:1', 'max_digits:18'];

        return [
            'title' => ['required', 'string', 'max:160'],
            'customer_id' => [...$id, Rule::exists('customers', 'id')->where('company_id', $companyId)],
            'stage_id' => [...$id, Rule::exists('pipeline_stages', 'id')->where('company_id', $companyId)],
            'responsible_id' => [
                ...$id, Rule::exists('users', 'id')->where('company_id', $companyId)->where('is_active', true),
            ],
            'estimated_value' => ['required', 'numeric', 'decimal:0,2', 'between:0,999999999999.99'],
            'description' => ['nullable', 'string', 'max:5000'],
            'source' => ['nullable', 'string', 'max:80'],
            'expected_close_at' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['missing'],
            'closed_at' => ['missing'],
            'closing_value' => ['missing'],
            'loss_reason' => ['missing'],
        ];
    }
}
