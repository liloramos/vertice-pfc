<?php

namespace Database\Seeders;

use App\Enums\CustomerType;
use App\Enums\UserRole;
use App\Models\Company;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal() || DB::getDatabaseName() !== 'vertice_pfc_local') {
            throw new RuntimeException('Carga disponível apenas no banco local do PFC.');
        }

        if (Company::query()->exists()) {
            $this->command->info('Já existem empresas. A carga inicial foi ignorada.');

            return;
        }

        DB::transaction(function () {
            foreach (['alfa', 'beta'] as $code) {
                $this->seedCompany($code);
            }
        });
    }

    private function seedCompany(string $code): void
    {
        $company = Company::factory()->create(['name' => 'Empresa fictícia '.ucfirst($code)]);

        foreach (UserRole::cases() as $role) {
            User::factory()->for($company)->create([
                'role' => $role,
                'email' => "{$role->value}.{$code}@example.test",
            ]);
        }

        $operator = $company->users()->where('role', UserRole::Operator)->sole();
        $contact = Customer::factory()->for($company)->for($operator, 'responsible')->create();
        Customer::factory()->for($company)->create([
            'name' => 'Organização fictícia '.ucfirst($code),
            'type' => CustomerType::Company,
        ]);

        foreach (['Novo contato', 'Qualificação', 'Proposta', 'Negociação'] as $index => $name) {
            $company->pipelineStages()->create(['position' => $index + 1, 'name' => $name]);
        }

        $company->opportunities()->create([
            'title' => 'Proposta fictícia '.ucfirst($code),
            'customer_id' => $contact->id,
            'responsible_id' => $operator->id,
            'stage_id' => $company->pipelineStages()->where('position', 1)->sole()->id,
            'estimated_value' => 1200,
        ]);
    }
}
