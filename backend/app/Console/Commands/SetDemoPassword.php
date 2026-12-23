<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SetDemoPassword extends Command
{
    protected $signature = 'demo:password {email}';

    protected $description = 'Define uma senha local para uma conta fictícia de Alfa ou Beta';

    public function handle(): int
    {
        if (! app()->isLocal() || DB::getDatabaseName() !== 'vertice_pfc_local'
            || DB::connection()->getConfig('host') !== '127.0.0.1' || ! $this->input->isInteractive()) {
            $this->error('Use um terminal interativo no banco local do PFC.');

            return self::FAILURE;
        }

        $email = $this->argument('email');
        if (! preg_match('/^(admin|manager|operator)\.(alfa|beta)@example\.test$/D', $email, $matches)) {
            $this->error('Informe o e-mail de uma das seis contas fictícias.');

            return self::FAILURE;
        }

        [, $role, $company] = $matches;
        $password = $this->secret('Nova senha local (12 a 72 bytes)', false);
        if (! is_string($password) || strlen(trim($password)) < 12 || strlen($password) > 72
            || $password !== $this->secret('Confirme a senha', false)) {
            $this->error('Senha fora dos limites ou confirmação diferente.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($email, $role, $company, $password) {
            $user = User::where('email', $email)->where('role', $role)
                ->whereRelation('company', 'name', 'Empresa fictícia '.ucfirst($company))
                ->lockForUpdate()->sole();

            $user->password_hash = $password;
            $user->save();
            $user->tokens()->delete();
        });

        $this->info('Senha alterada. Os tokens anteriores da conta foram revogados.');

        return self::SUCCESS;
    }
}
