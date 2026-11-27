<?php

namespace App\Http\Requests\Api\V1\Lineup;

use App\Enums\PositionCode;
use App\Models\Lineup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BatchUpdateSlotsRequest extends FormRequest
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
            'slots' => ['required', 'array', 'min:1', 'max:11'],
            'slots.*.id' => ['required', 'integer', 'distinct'],
            'slots.*.pos_x' => ['required', 'numeric', 'min:0', 'max:1'],
            'slots.*.pos_y' => ['required', 'numeric', 'min:0', 'max:1'],
            'slots.*.role_code' => ['sometimes', 'string', Rule::enum(PositionCode::class)],
        ];
    }
}
