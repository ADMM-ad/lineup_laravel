<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable(['lineup_slot_id', 'player_id', 'priority_order'])]
class LineupSlotPlayer extends Pivot
{
    public $incrementing = true;

    protected $table = 'lineup_slot_players';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'priority_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<LineupSlot, $this>
     */
    public function lineupSlot(): BelongsTo
    {
        return $this->belongsTo(LineupSlot::class);
    }

    /**
     * @return BelongsTo<Player, $this>
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
