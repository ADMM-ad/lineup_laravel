<?php

namespace App\Models;

use App\Enums\FormationTemplate;
use App\Models\Scopes\TenantUserScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['team_id', 'name', 'base_formation'])]
class Lineup extends Model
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
            'base_formation' => FormationTemplate::class,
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
     * @return HasMany<LineupSlot, $this>
     */
    public function slots(): HasMany
    {
        return $this->hasMany(LineupSlot::class)->orderBy('slot_index');
    }
}
