<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Player\QuickAddPlayerRequest;
use App\Http\Requests\Api\V1\Player\StorePlayerRequest;
use App\Http\Requests\Api\V1\Player\UpdatePlayerRequest;
use App\Http\Resources\Api\V1\LineupSlotResource;
use App\Http\Resources\Api\V1\PlayerResource;
use App\Models\LineupSlot;
use App\Models\Player;
use App\Models\Team;
use App\Services\PlayerService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PlayerController extends Controller
{
    public function __construct(
        private readonly PlayerService $playerService,
    ) {}

    public function index(Request $request, Team $team): JsonResponse
    {
        Gate::authorize('view', $team);
        $players = $this->playerService->listByTeam($team, (int) $request->integer('per_page', 50));

        return ApiResponse::success(
            PlayerResource::collection($players->items()),
            'Players retrieved successfully.',
            meta: [
                'cursor' => $players->nextCursor()?->encode(),
                'has_more' => $players->hasMorePages(),
            ],
        );
    }

    public function store(StorePlayerRequest $request, Team $team): JsonResponse
    {
        $player = $this->playerService->create($team, $request->validated());

        return ApiResponse::created(PlayerResource::make($player), 'Player created successfully.');
    }

    public function show(Player $player): JsonResponse
    {
        Gate::authorize('view', $player);
        $loaded = $this->playerService->show($player);

        return ApiResponse::success(PlayerResource::make($loaded), 'Player retrieved successfully.');
    }

    public function update(UpdatePlayerRequest $request, Player $player): JsonResponse
    {
        $updated = $this->playerService->update($player, $request->validated());

        return ApiResponse::success(PlayerResource::make($updated), 'Player updated successfully.');
    }

    public function destroy(Player $player): JsonResponse
    {
        Gate::authorize('delete', $player);
        $this->playerService->delete($player);

        return ApiResponse::success(null, 'Player deleted successfully.');
    }

    public function quickAdd(QuickAddPlayerRequest $request, LineupSlot $slot): JsonResponse
    {
        $result = $this->playerService->quickAddToSlot($slot, $request->validated());

        return ApiResponse::created([
            'player' => PlayerResource::make($result['player'])->resolve($request),
            'slot' => LineupSlotResource::make($result['slot'])->resolve($request),
        ], 'Player quick-added and assigned to slot.');
    }
}
