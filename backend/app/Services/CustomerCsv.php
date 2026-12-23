<?php

namespace App\Services;

use App\Enums\CustomerType;
use App\Models\Company;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CustomerCsv
{
    public const COLUMNS = ['name', 'type', 'email'];

    public function read(UploadedFile $file): array
    {
        $stream = $file->openFile();
        if ($stream->fread(3) !== "\xEF\xBB\xBF") {
            $stream->rewind();
        }

        if ($stream->fgetcsv(',', '"', '') !== self::COLUMNS) {
            throw ValidationException::withMessages(['file' => 'Use o cabeçalho name,type,email.']);
        }

        $rows = [];
        $number = 1;
        while (($fields = $stream->fgetcsv(',', '"', '')) !== false) {
            $number++;
            if ($fields === [null]) {
                continue;
            }

            if (count($rows) >= 100) {
                throw ValidationException::withMessages(['file' => 'Envie até 100 contatos por arquivo.']);
            }

            $text = implode('', $fields);
            if (count($fields) !== 3 || ! mb_check_encoding($text, 'UTF-8') || str_contains($text, "\0")) {
                throw ValidationException::withMessages(["rows.$number" => 'Use três campos em UTF-8.']);
            }

            $rows[$number] = array_combine(self::COLUMNS, array_map('trim', $fields));
            $rows[$number]['email'] = strtolower($rows[$number]['email']);
        }

        Validator::make(['rows' => $rows], [
            'rows' => ['required', 'array'],
            'rows.*.name' => ['required', 'string', 'max:160'],
            'rows.*.type' => ['required', Rule::enum(CustomerType::class)],
            'rows.*.email' => ['required', 'ascii', 'email', 'max:254', 'distinct'],
        ])->validate();

        return $rows;
    }

    public function checkDuplicates(Company $company, array $rows): void
    {
        $existing = $company->customers()
            ->whereIn(DB::raw('lower(email)'), array_column($rows, 'email'))
            ->pluck('email')->map(fn ($email) => strtolower($email))->all();

        $errors = [];
        foreach ($rows as $number => $row) {
            if (in_array($row['email'], $existing, true)) {
                $errors["rows.$number.email"] = 'Este e-mail já existe nos contatos da empresa.';
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }
}
