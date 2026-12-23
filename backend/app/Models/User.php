<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory;

    public const UPDATED_AT = null;

    protected $authPasswordName = 'password_hash';

    protected $rememberTokenName = null;

    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'preferences' => 'array',
        ];
    }

    public function canAccessCrm(): bool
    {
        return $this->is_active && $this->company?->status === 'active'
            && in_array($this->role, [UserRole::Admin, UserRole::Manager, UserRole::Operator], true);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function assignedCustomers(): HasMany
    {
        return $this->hasMany(Customer::class, 'responsible_id');
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class);
    }

    public function assignedConversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'assigned_user_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_user_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function assignedOpportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class, 'responsible_id');
    }

    public function opportunityMovements(): HasMany
    {
        return $this->hasMany(OpportunityMovement::class);
    }

    public function imports(): HasMany
    {
        return $this->hasMany(Import::class);
    }

    public function analyses(): HasMany
    {
        return $this->hasMany(Analysis::class);
    }

    public function reviewedInsights(): HasMany
    {
        return $this->hasMany(Insight::class, 'reviewed_by_user_id');
    }
}
