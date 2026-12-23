<?php

namespace App\Http\Controllers;

use App\Services\CustomerCsv;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerImportController
{
    public function preview(Request $request, CustomerCsv $csv): JsonResponse
    {
        $request->validate(['file' => ['required', 'file', 'extensions:csv', 'max:1024']]);
        $file = $request->file('file');
        $user = $request->user();
        $rows = $csv->read($file);
        $csv->checkDuplicates($user->company, $rows);

        $import = DB::transaction(function () use ($user, $file, $rows) {
            $import = $user->company->imports()->create([
                'user_id' => $user->id,
                'file_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                'target_type' => 'customers',
                'field_mapping' => array_combine(CustomerCsv::COLUMNS, CustomerCsv::COLUMNS),
                'status' => 'ready',
            ]);

            foreach ($rows as $number => $row) {
                $user->company->importRecords()->create([
                    'import_id' => $import->id,
                    'row_number' => $number,
                    'normalized_data' => $row,
                    'status' => 'valid',
                ]);
            }

            return $import;
        });

        return response()->json(['import_id' => $import->id, 'count' => count($rows), 'rows' => $rows], 201);
    }

    public function confirm(Request $request, int $import, CustomerCsv $csv): array
    {
        $user = $request->user();

        return DB::transaction(function () use ($user, $import, $csv) {
            // Serializa confirmações da mesma empresa antes de rever as duplicidades.
            $company = $user->company()->lockForUpdate()->firstOrFail();
            $batch = $company->imports()->where('user_id', $user->id)
                ->where('target_type', 'customers')->lockForUpdate()->findOrFail($import);
            abort_unless($batch->status === 'ready', 409, 'Prévia indisponível para confirmação.');

            $records = $batch->importRecords()->orderBy('row_number')->get();
            $csv->checkDuplicates($company, $records->pluck('normalized_data', 'row_number')->all());

            foreach ($records as $record) {
                $contact = $company->customers()->create($record->normalized_data + [
                    'source' => 'CSV',
                    'responsible_id' => $user->id,
                ]);
                $record->customer_id = $contact->id;
                $record->status = 'imported';
                $record->save();
            }

            $batch->status = 'completed';
            $batch->finished_at = now();
            $batch->save();

            return ['import_id' => $batch->id, 'imported' => $records->count()];
        });
    }
}
