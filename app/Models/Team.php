<?php

namespace App\Models;

use App\Models\Scopes\TenantUserScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'name'])]
class Team extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantUserScope());
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    /**
     * @return HasMany<Lineup, $this>
     */
    public function lineups(): HasMany
    {
        return $this->hasMany(Lineup::class);
    }
}
