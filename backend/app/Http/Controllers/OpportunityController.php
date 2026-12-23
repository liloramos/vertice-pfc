<?php

namespace App\Http\Controllers;

use App\Enums\OpportunityStatus;
use App\Http\Requests\StoreOpportunityRequest;
use App\Models\Company;
use App\Models\Opportunity;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OpportunityController
{
    public function stages(Request $request): Collection
    {
        return $request->user()->company->pipelineStages()->orderBy('position')->get();
    }

    public function index(Request $request): LengthAwarePaginator
    {
        return $request->user()->company->opportunities()->orderBy('id')->paginate(20);
    }

    public function show(Request $request, int $opportunity): Opportunity
    {
        return $request->user()->company->opportunities()
            ->with(['movements' => fn ($query) => $query->orderBy('id')])
            ->findOrFail($opportunity);
    }

    public function store(StoreOpportunityRequest $request): JsonResponse
    {
        $opportunity = $request->user()->company->opportunities()->create($request->validated());

        return response()->json($opportunity->refresh(), 201);
    }

    public function move(Request $request, int $opportunity): Opportunity
    {
        $user = $request->user();
        $request->validate([
            'stage_id' => [
                'bail', 'required', 'integer', 'min:1', 'max_digits:18',
                Rule::exists('pipeline_stages', 'id')->where('company_id', $user->company_id),
            ],
        ]);
        $destination = $request->integer('stage_id');

        return DB::transaction(function () use ($user, $opportunity, $destination) {
            $deal = $this->lockOpenOpportunity($user->company, $opportunity);
            abort_if($deal->stage_id === $destination, 409, 'A oportunidade já está nesta etapa.');

            $user->company->opportunityMovements()->create([
                'opportunity_id' => $deal->id,
                'from_stage_id' => $deal->stage_id,
                'to_stage_id' => $destination,
                'user_id' => $user->id,
                'moved_at' => now(),
            ]);

            $deal->stage_id = $destination;
            $deal->save();

            return $deal;
        });
    }

    public function close(Request $request, int $opportunity): Opportunity
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:won,lost'],
            'closing_value' => [
                'required_if:status,won', 'missing_unless:status,won',
                'numeric', 'decimal:0,2', 'between:0,999999999999.99',
            ],
            'loss_reason' => ['required_if:status,lost', 'missing_unless:status,lost', 'string', 'max:2000'],
        ]);

        return DB::transaction(function () use ($request, $opportunity, $data) {
            $deal = $this->lockOpenOpportunity($request->user()->company, $opportunity);
            $deal->status = OpportunityStatus::from($data['status']);
            $deal->closed_at = now();
            $deal->closing_value = $data['closing_value'] ?? null;
            $deal->loss_reason = $data['loss_reason'] ?? null;
            $deal->save();

            return $deal;
        });
    }

    private function lockOpenOpportunity(Company $company, int $id): Opportunity
    {
        $deal = $company->opportunities()->lockForUpdate()->findOrFail($id);
        abort_unless($deal->status === OpportunityStatus::Open, 409, 'Oportunidade já encerrada.');

        return $deal;
    }
}
