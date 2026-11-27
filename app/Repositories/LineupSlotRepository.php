<?php

namespace App\Repositories;

use App\Models\Lineup;
use App\Models\LineupSlot;
use App\Models\LineupSlotPlayer;
use Illuminate\Support\Collection;

class LineupSlotRepository
{
    /**
     * @param  list<array{lineup_id: int, slot_index: int, role_code: string, pos_x: string, pos_y: string, created_at: mixed, updated_at: mixed}>  $rows
     */
    public function insertMany(array $rows): void
    {
        LineupSlot::query()->insert($rows);
    }

    /**
     * @return Collection<int, LineupSlot>
     */
    public function getByLineup(Lineup $lineup): Collection
    {
        return LineupSlot::query()
            ->where('lineup_id', $lineup->id)
            ->orderBy('slot_index')
            ->get();
    }

    public function loadWithPlayers(LineupSlot $slot): LineupSlot
    {
        return $slot->loadMissing(['players']);
    }

    public function getMaxPriorityOrder(LineupSlot $slot): int
    {
        return (int) (LineupSlotPlayer::query()
            ->where('lineup_slot_id', $slot->id)
            ->max('priority_order') ?? 0);
    }

    public function assignPlayer(LineupSlot $slot, int $playerId, int $priorityOrder): void
    {
        LineupSlotPlayer::query()->updateOrCreate(
            [
                'lineup_slot_id' => $slot->id,
                'player_id' => $playerId,
            ],
            [
                'priority_order' => $priorityOrder,
            ],
        );
    }

    public function removePlayer(LineupSlot $slot, int $playerId): int
    {
        return LineupSlotPlayer::query()
            ->where('lineup_slot_id', $slot->id)
            ->where('player_id', $playerId)
            ->delete();
    }

    /**
     * @return Collection<int, LineupSlotPlayer>
     */
    public function getSlotAssignmentsOrdered(LineupSlot $slot): Collection
    {
        return LineupSlotPlayer::query()
            ->where('lineup_slot_id', $slot->id)
            ->orderBy('priority_order')
            ->lockForUpdate()
            ->get();
    }
}
