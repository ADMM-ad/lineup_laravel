<?php

namespace App\Services;

use App\Models\Team;
use App\Models\User;
use App\Repositories\TeamRepository;
use Illuminate\Database\Eloquent\Collection;

class TeamService
{
    public function __construct(
        private readonly TeamRepository $teamRepository,
    ) {}

    /**
     * @return Collection<int, Team>
     */
    public function listForUser(User $user): Collection
    {
        return $this->teamRepository->getAllForUser($user->id);
    }

    /**
     * @param  array{name: string}  $data
     */
    public function createForUser(User $user, array $data): Team
    {
        return $this->teamRepository->create([
            'user_id' => $user->id,
            'name' => $data['name'],
        ]);
    }

    /**
     * @param  array{name: string}  $data
     */
    public function update(Team $team, array $data): Team
    {
        return $this->teamRepository->update($team, [
            'name' => $data['name'],
        ]);
    }

    public function delete(Team $team): void
    {
        $this->teamRepository->delete($team);
    }
}
