<?php

namespace App\Models;

use App\Enums\PositionCode;
use App\Models\Scopes\TenantUserScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['lineup_id', 'slot_index', 'role_code', 'pos_x', 'pos_y'])]
class LineupSlot extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantUserScope('lineup.team'));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'slot_index' => 'integer',
            'role_code' => PositionCode::class,
            'pos_x' => 'decimal:4',
            'pos_y' => 'decimal:4',
        ];
    }

    /**
     * @return BelongsTo<Lineup, $this>
     */
    public function lineup(): BelongsTo
    {
        return $this->belongsTo(Lineup::class);
    }

    /**
     * @return BelongsToMany<Player, $this, LineupSlotPlayer>
     */
    public function players(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'lineup_slot_players')
            ->using(LineupSlotPlayer::class)
            ->withPivot('priority_order')
            ->withTimestamps()
            ->orderByPivot('priority_order');
    }
}
