<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\PositionCode;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LineupSlot\AssignSlotPlayerRequest;
use App\Http\Requests\Api\V1\LineupSlot\ReorderSlotPlayersRequest;
use App\Http\Requests\Api\V1\LineupSlot\UpdateSlotRoleRequest;
use App\Http\Resources\Api\V1\LineupSlotResource;
use App\Models\LineupSlot;
use App\Models\Player;
use App\Services\LineupSlotService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class LineupSlotController extends Controller
{
    public function __construct(
        private readonly LineupSlotService $lineupSlotService,
    ) {}

    public function updateRole(UpdateSlotRoleRequest $request, LineupSlot $slot): JsonResponse
    {
        $updated = $this->lineupSlotService->updateRole(
            $slot,
            PositionCode::from($request->validated('role_code')),
        );

        return ApiResponse::success(LineupSlotResource::make($updated), 'Slot role updated successfully.');
    }

    public function assignPlayer(AssignSlotPlayerRequest $request, LineupSlot $slot): JsonResponse
    {
        $player = Player::query()->findOrFail($request->validated('player_id'));
        $updated = $this->lineupSlotService->assignPlayer($slot, $player);

        return ApiResponse::success(LineupSlotResource::make($updated), 'Player assigned to slot successfully.');
    }

    public function removePlayer(LineupSlot $slot, Player $player): JsonResponse
    {
        Gate::authorize('update', $slot);
        $updated = $this->lineupSlotService->removePlayer($slot, $player);

        return ApiResponse::success(LineupSlotResource::make($updated), 'Player removed from slot successfully.');
    }

    public function reorderPlayers(ReorderSlotPlayersRequest $request, LineupSlot $slot): JsonResponse
    {
        $updated = $this->lineupSlotService->reorderPlayers($slot, $request->validated('player_ids'));

        return ApiResponse::success(LineupSlotResource::make($updated), 'Slot player priorities reordered successfully.');
    }
}
