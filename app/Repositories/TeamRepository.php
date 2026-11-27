<?php

namespace App\Repositories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Collection;

class TeamRepository
{
    /**
     * @return Collection<int, Team>
     */
    public function getAllForUser(int $userId): Collection
    {
        return Team::query()
            ->where('user_id', $userId)
            ->orderBy('id')
            ->get();
    }

    /**
     * @param  array{user_id: int, name: string}  $attributes
     */
    public function create(array $attributes): Team
    {
        return Team::query()->create($attributes);
    }

    /**
     * @param  array{name: string}  $attributes
     */
    public function update(Team $team, array $attributes): Team
    {
        $team->update($attributes);

        return $team->refresh();
    }

    public function delete(Team $team): void
    {
        $team->delete();
    }
}
