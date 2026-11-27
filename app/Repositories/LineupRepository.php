<?php

namespace App\Repositories;

use App\Models\Lineup;
use App\Models\Team;
use Illuminate\Contracts\Pagination\CursorPaginator;

class LineupRepository
{
    public function paginateByTeam(Team $team, int $perPage = 25): CursorPaginator
    {
        return Lineup::query()
            ->where('team_id', $team->id)
            ->with(['slots.players'])
            ->orderBy('id')
            ->cursorPaginate($perPage);
    }

    public function loadWithSlotsAndPlayers(Lineup $lineup): Lineup
    {
        return $lineup->loadMissing(['slots.players']);
    }

    /**
     * @param  array{team_id: int, name: string, base_formation: string}  $attributes
     */
    public function create(array $attributes): Lineup
    {
        return Lineup::query()->create($attributes);
    }

    /**
     * @param  array{name?: string, base_formation?: string}  $attributes
     */
    public function update(Lineup $lineup, array $attributes): Lineup
    {
        $lineup->update($attributes);

        return $lineup->refresh();
    }

    public function delete(Lineup $lineup): void
    {
        $lineup->delete();
    }
}
