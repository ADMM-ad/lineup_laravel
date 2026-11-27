<?php

namespace App\Services;

use App\Models\LineupSlot;
use App\Models\Player;
use App\Models\Team;
use App\Repositories\LineupSlotRepository;
use App\Repositories\PlayerRepository;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Facades\DB;

class PlayerService
{
    public function __construct(
        private readonly PlayerRepository $playerRepository,
        private readonly LineupSlotRepository $lineupSlotRepository,
    ) {}

    public function listByTeam(Team $team, int $perPage = 50): CursorPaginator
    {
        return $this->playerRepository->paginateByTeam($team, $perPage);
    }

    public function show(Player $player): Player
    {
        return $this->playerRepository->loadWithPositionSummary($player);
    }

    /**
     * @param  array{name: string, jersey_number: int}  $data
     */
    public function create(Team $team, array $data): Player
    {
        $player = $this->playerRepository->create([
            'team_id' => $team->id,
            'name' => $data['name'],
            'jersey_number' => (int) $data['jersey_number'],
        ]);

        return $this->playerRepository->loadWithPositionSummary($player);
    }

    /**
     * @param  array{name?: string, jersey_number?: int}  $data
     */
    public function update(Player $player, array $data): Player
    {
        $updated = $this->playerRepository->update($player, $data);

        return $this->playerRepository->loadWithPositionSummary($updated);
    }

    public function delete(Player $player): void
    {
        $this->playerRepository->delete($player);
    }

    /**
     * Quick-add a new player to the team's player bank and immediately assign them to a tactical slot.
     *
     * @param  array{name: string, jersey_number: int}  $data
     * @return array{player: Player, slot: LineupSlot}
     */
    public function quickAddToSlot(LineupSlot $slot, array $data): array
    {
        return DB::transaction(function () use ($slot, $data): array {
            $slot->loadMissing('lineup');

            $player = $this->playerRepository->create([
                'team_id' => $slot->lineup->team_id,
                'name' => $data['name'],
                'jersey_number' => (int) $data['jersey_number'],
            ]);

            $nextOrder = $this->lineupSlotRepository->getMaxPriorityOrder($slot) + 1;
            $this->lineupSlotRepository->assignPlayer($slot, $player->id, $nextOrder);

            return [
                'player' => $this->playerRepository->loadWithPositionSummary($player),
                'slot' => $this->lineupSlotRepository->loadWithPlayers($slot->refresh()),
            ];
        }, attempts: 3);
    }
}
