<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\LineupSlot */
class LineupSlotResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lineup_id' => $this->lineup_id,
            'slot_index' => $this->slot_index,
            'role_code' => $this->role_code->value,
            'zone' => $this->role_code->zone(),
            'colors' => $this->role_code->colors(),
            'pos_x' => (string) $this->pos_x,
            'pos_y' => (string) $this->pos_y,
            'players' => SlotPlayerResource::collection($this->whenLoaded('players')),
        ];
    }
}
