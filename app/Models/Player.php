<?php

namespace App\Models;

use App\Models\Scopes\TenantUserScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['team_id', 'name', 'jersey_number'])]
class Player extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantUserScope('team'));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jersey_number' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * @return BelongsToMany<LineupSlot, $this, LineupSlotPlayer>
     */
    public function lineupSlots(): BelongsToMany
    {
        return $this->belongsToMany(LineupSlot::class, 'lineup_slot_players')
            ->using(LineupSlotPlayer::class)
            ->withPivot('priority_order')
            ->withTimestamps();
    }
}
