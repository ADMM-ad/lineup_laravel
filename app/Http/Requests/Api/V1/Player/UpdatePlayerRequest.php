<?php

namespace App\Http\Requests\Api\V1\Player;

use App\Models\Player;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Player|null $player */
        $player = $this->route('player');

        return $player !== null && $this->user()?->can('update', $player) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Player $player */
        $player = $this->route('player');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'jersey_number' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
                'max:99',
                Rule::unique('players', 'jersey_number')
                    ->where('team_id', $player->team_id)
                    ->ignore($player->id),
            ],
        ];
    }
}
