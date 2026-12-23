<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PipelineStage extends Model
{
    public $timestamps = false;

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class, 'stage_id');
    }

    public function outgoingMovements(): HasMany
    {
        return $this->hasMany(OpportunityMovement::class, 'from_stage_id');
    }

    public function incomingMovements(): HasMany
    {
        return $this->hasMany(OpportunityMovement::class, 'to_stage_id');
    }
}
