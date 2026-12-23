<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpportunityMovement extends Model
{
    public $timestamps = false;

    protected $fillable = ['from_stage_id', 'to_stage_id', 'user_id', 'moved_at', 'opportunity_id'];

    protected function casts(): array
    {
        return [
            'moved_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function fromStage(): BelongsTo
    {
        return $this->belongsTo(PipelineStage::class);
    }

    public function toStage(): BelongsTo
    {
        return $this->belongsTo(PipelineStage::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
