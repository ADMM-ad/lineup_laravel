<?php

namespace App\Services;

use App\Enums\PositionCode;
use App\Models\LineupSlot;
use App\Models\Player;
use App\Repositories\LineupSlotRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LineupSlotService
{
    public function __construct(
        private readonly LineupSlotRepository $lineupSlotRepository,
    ) {}

    public function updateRole(LineupSlot $slot, PositionCode $roleCode): LineupSlot
    {
        $slot->update(['role_code' => $roleCode->value]);

        return $this->lineupSlotRepository->loadWithPlayers($slot->refresh());
    }

    /**
     * Assign a player to a tactical slot at the next available priority_order.
     *
     * @throws ValidationException
     */
    public function assignPlayer(LineupSlot $slot, Player $player): LineupSlot
    {
        $slot->loadMissing('lineup');

        if ($player->team_id !== $slot->lineup->team_id) {
            throw ValidationException::withMessages([
                'player_id' => ['The selected player does not belong to this lineup team.'],
            ]);
        }

        return DB::transaction(function () use ($slot, $player): LineupSlot {
            $assignments = $this->lineupSlotRepository->getSlotAssignmentsOrdered($slot);

            if (! $assignments->contains('player_id', $player->id)) {
                $nextOrder = ($assignments->max('priority_order') ?? 0) + 1;
                $this->lineupSlotRepository->assignPlayer($slot, $player->id, $nextOrder);
            }

            return $this->lineupSlotRepository->loadWithPlayers($slot->refresh());
        }, attempts: 3);
    }

    /**
     * Remove a player from a slot and compact remaining priority_order values sequentially (1..N).
     */
    public function removePlayer(LineupSlot $slot, Player $player): LineupSlot
    {
        return DB::transaction(function () use ($slot, $player): LineupSlot {
            $this->lineupSlotRepository->removePlayer($slot, $player->id);

            $remaining = $this->lineupSlotRepository->getSlotAssignmentsOrdered($slot);
            $order = 1;

            foreach ($remaining as $assignment) {
                if ($assignment->priority_order !== $order) {
                    $assignment->update(['priority_order' => $order]);
                }
                $order++;
            }

            return $this->lineupSlotRepository->loadWithPlayers($slot->refresh());
        }, attempts: 3);
    }

    /**
     * Atomically reorder priority_order for all players assigned to a slot.
     *
     * @param  list<int>  $orderedPlayerIds
     *
     * @throws ValidationException
     */
    public function reorderPlayers(LineupSlot $slot, array $orderedPlayerIds): LineupSlot
    {
        return DB::transaction(function () use ($slot, $orderedPlayerIds): LineupSlot {
            $assignments = $this->lineupSlotRepository->getSlotAssignmentsOrdered($slot);
            $existingPlayerIds = $assignments->pluck('player_id')->map(fn ($id) => (int) $id)->sort()->values()->all();
            $requestedIds = collect($orderedPlayerIds)->map(fn ($id) => (int) $id)->unique()->sort()->values()->all();

            if ($existingPlayerIds !== $requestedIds || count($orderedPlayerIds) !== count($existingPlayerIds)) {
                throw ValidationException::withMessages([
                    'player_ids' => ['The player_ids list must match the exact set of players currently assigned to this slot.'],
                ]);
            }

            $assignmentsByPlayer = $assignments->keyBy('player_id');

            foreach (array_values($orderedPlayerIds) as $index => $playerId) {
                $assignment = $assignmentsByPlayer->get((int) $playerId);
                $newOrder = $index + 1;

                if ($assignment !== null && $assignment->priority_order !== $newOrder) {
                    $assignment->update(['priority_order' => $newOrder]);
                }
            }

            return $this->lineupSlotRepository->loadWithPlayers($slot->refresh());
        }, attempts: 3);
    }
}
