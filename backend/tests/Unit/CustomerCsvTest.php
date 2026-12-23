<?php

namespace Tests\Unit;

use App\Services\CustomerCsv;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Testing\TestCase;

class CustomerCsvTest extends TestCase
{
    public function test_normaliza_nome_e_email(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'clientes.csv',
            "name,type,email\n Cliente Teste ,person, CLIENTE@EXAMPLE.TEST "
        );

        $rows = (new CustomerCsv())->read($file);

        $this->assertSame('Cliente Teste', $rows[2]['name']);
        $this->assertSame('cliente@example.test', $rows[2]['email']);
    }

    public function test_rejeita_cabecalho_incorreto(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'clientes.csv',
            "nome,tipo,email\nCliente,person,cliente@example.test"
        );

        $this->expectException(ValidationException::class);

        (new CustomerCsv())->read($file);
    }

    public function test_rejeita_registro_sem_nome(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'clientes.csv',
            "name,type,email\n,person,cliente@example.test"
        );

        try {
            (new CustomerCsv())->read($file);
            $this->fail('O registro sem nome deveria ser rejeitado.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('rows.2.name', $e->errors());
        }
    }

    public function test_rejeita_emails_duplicados(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'clientes.csv',
            "name,type,email\nCliente A,person,cliente@example.test\nCliente B,person,cliente@example.test"
        );

        try {
            (new CustomerCsv())->read($file);
            $this->fail('Os e-mails duplicados deveriam ser rejeitados.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('rows.3.email', $e->errors());
        }
    }
}
