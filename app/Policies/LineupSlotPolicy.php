<?php

namespace App\Policies;

use App\Models\LineupSlot;
use App\Models\User;

class LineupSlotPolicy
{
    public function update(User $user, LineupSlot $slot): bool
    {
        return $slot->lineup?->team?->user_id === $user->id;
    }
}
