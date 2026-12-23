<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        $code = fake()->unique()->numerify('######');

        return [
            'company_id' => Company::factory(),
            'name' => "Usuário fictício {$code}",
            'email' => "usuario-{$code}@example.test",
            'password_hash' => Str::random(40),
            'role' => UserRole::Operator,
        ];
    }
}
