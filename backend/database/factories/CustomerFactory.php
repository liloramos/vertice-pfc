<?php

namespace Database\Factories;

use App\Enums\CustomerType;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        $code = fake()->unique()->numerify('######');

        return [
            'company_id' => Company::factory(),
            'name' => "Contato fictício {$code}",
            'type' => CustomerType::Person,
            'email' => "contato-{$code}@example.test",
            'source' => 'Demonstração',
        ];
    }
}
