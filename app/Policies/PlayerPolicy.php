<?php

namespace App\Policies;

use App\Models\Player;
use App\Models\User;

class PlayerPolicy
{
    public function view(User $user, Player $player): bool
    {
        return $player->team?->user_id === $user->id;
    }

    public function update(User $user, Player $player): bool
    {
        return $player->team?->user_id === $user->id;
    }

    public function delete(User $user, Player $player): bool
    {
        return $player->team?->user_id === $user->id;
    }
}
