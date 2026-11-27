<?php

namespace App\Http\Requests\Api\V1\Player;

use App\Models\LineupSlot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuickAddPlayerRequest extends FormRequest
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
        /** @var LineupSlot $slot */
        $slot = $this->route('slot');
        $slot->loadMissing('lineup');

        return [
            'name' => ['required', 'string', 'max:255'],
            'jersey_number' => [
                'required',
                'integer',
                'min:1',
                'max:99',
                Rule::unique('players', 'jersey_number')->where('team_id', $slot->lineup->team_id),
            ],
        ];
    }
}
