<?php

namespace App\Http\Requests\Api\V1\Lineup;

use App\Enums\FormationTemplate;
use App\Models\Team;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLineupRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Team|null $team */
        $team = $this->route('team');

        return $team !== null && $this->user()?->can('update', $team) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'base_formation' => ['required', 'string', Rule::enum(FormationTemplate::class)],
        ];
    }
}
