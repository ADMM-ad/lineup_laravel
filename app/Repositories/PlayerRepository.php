<?php

namespace App\Repositories;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Contracts\Pagination\CursorPaginator;

class PlayerRepository
{
    public function paginateByTeam(Team $team, int $perPage = 50): CursorPaginator
    {
        return Player::query()
            ->where('team_id', $team->id)
            ->with(['lineupSlots:id,lineup_id,role_code'])
            ->orderBy('jersey_number')
            ->orderBy('id')
            ->cursorPaginate($perPage);
    }

    public function loadWithPositionSummary(Player $player): Player
    {
        return $player->loadMissing(['lineupSlots:id,lineup_id,role_code']);
    }

    /**
     * @param  array{team_id: int, name: string, jersey_number: int}  $attributes
     */
    public function create(array $attributes): Player
    {
        return Player::query()->create($attributes);
    }

    /**
     * @param  array{name?: string, jersey_number?: int}  $attributes
     */
    public function update(Player $player, array $attributes): Player
    {
        $player->update($attributes);

        return $player->refresh();
    }

    public function delete(Player $player): void
    {
        $player->delete();
    }
}
