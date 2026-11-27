<?php

namespace App\Http\Requests\Api\V1\LineupSlot;

use App\Models\LineupSlot;
use Illuminate\Foundation\Http\FormRequest;

class AssignSlotPlayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var LineupSlot|null $slot */
        $slot = $this->route('slot');

        return $slot !== null && $this->user()?->can('update', $slot) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'player_id' => ['required', 'integer', 'exists:players,id'],
        ];
    }
}
