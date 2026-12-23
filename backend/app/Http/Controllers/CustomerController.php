<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController
{
    public function index(Request $request): LengthAwarePaginator
    {
        return $request->user()->company->customers()->orderBy('id')->paginate(20);
    }

    public function store(CustomerRequest $request): JsonResponse
    {
        $customer = $request->user()->company->customers()->create($request->validated());

        return response()->json($customer->refresh(), 201);
    }

    public function show(Request $request, int $customer): Customer
    {
        return $request->user()->company->customers()->findOrFail($customer);
    }

    public function update(CustomerRequest $request, int $customer): Customer
    {
        $contact = $request->user()->company->customers()->findOrFail($customer);
        abort_if(empty($request->validated()), 422, 'Informe ao menos um campo do contato.');
        $contact->update($request->validated());

        return $contact;
    }
}
