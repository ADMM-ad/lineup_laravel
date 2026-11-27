<?php

namespace App\Policies;

use App\Models\Lineup;
use App\Models\User;

class LineupPolicy
{
    public function view(User $user, Lineup $lineup): bool
    {
        return $lineup->team?->user_id === $user->id;
    }

    public function update(User $user, Lineup $lineup): bool
    {
        return $lineup->team?->user_id === $user->id;
    }

    public function delete(User $user, Lineup $lineup): bool
    {
        return $lineup->team?->user_id === $user->id;
    }
}
