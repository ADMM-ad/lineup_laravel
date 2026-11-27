<?php

namespace App\Http\Requests\Api\V1\Lineup;

use App\Models\Lineup;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLineupRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Lineup|null $lineup */
        $lineup = $this->route('lineup');

        return $lineup !== null && $this->user()?->can('update', $lineup) === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
