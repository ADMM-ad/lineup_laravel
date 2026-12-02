<?php

namespace App\Http\Resources\Api\V1;

use App\Models\LineupSlot;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Player */
class PlayerResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'team_id' => $this->team_id,
            'name' => $this->name,
            'jersey_number' => $this->jersey_number,
            'positions_summary' => $this->whenLoaded('lineupSlots', function () {
                return $this->lineupSlots
                    ->sortBy(fn (LineupSlot $slot) => $slot->pivot?->priority_order ?? PHP_INT_MAX)
                    ->unique(fn (LineupSlot $slot) => $slot->role_code->value)
                    ->values()
                    ->map(fn (LineupSlot $slot) => [
                        'role_code' => $slot->role_code->value,
                        'priority_order' => $slot->pivot?->priority_order,
                        'zone' => $slot->role_code->zone(),
                        'colors' => $slot->role_code->colors(),
                    ]);
            }),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
