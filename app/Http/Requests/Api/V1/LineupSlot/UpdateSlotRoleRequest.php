<?php

namespace App\Http\Requests\Api\V1\LineupSlot;

use App\Enums\PositionCode;
use App\Models\LineupSlot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSlotRoleRequest extends FormRequest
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
            'role_code' => ['required', 'string', Rule::enum(PositionCode::class)],
        ];
    }
}
