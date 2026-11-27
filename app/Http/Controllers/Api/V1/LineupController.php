<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Lineup\BatchUpdateSlotsRequest;
use App\Http\Requests\Api\V1\Lineup\StoreLineupRequest;
use App\Http\Requests\Api\V1\Lineup\UpdateLineupRequest;
use App\Http\Resources\Api\V1\LineupResource;
use App\Models\Lineup;
use App\Models\Team;
use App\Services\LineupService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LineupController extends Controller
{
    public function __construct(
        private readonly LineupService $lineupService,
    ) {}

    public function index(Request $request, Team $team): JsonResponse
    {
        Gate::authorize('view', $team);
        $lineups = $this->lineupService->listByTeam($team, (int) $request->integer('per_page', 25));

        return ApiResponse::success(
            LineupResource::collection($lineups->items()),
            'Lineups retrieved successfully.',
            meta: [
                'cursor' => $lineups->nextCursor()?->encode(),
                'has_more' => $lineups->hasMorePages(),
            ],
        );
    }

    public function store(StoreLineupRequest $request, Team $team): JsonResponse
    {
        $lineup = $this->lineupService->createFromTemplate($team, $request->validated());

        return ApiResponse::created(LineupResource::make($lineup), 'Lineup created successfully.');
    }

    public function show(Lineup $lineup): JsonResponse
    {
        Gate::authorize('view', $lineup);
        $loaded = $this->lineupService->show($lineup);

        return ApiResponse::success(LineupResource::make($loaded), 'Lineup retrieved successfully.');
    }

    public function update(UpdateLineupRequest $request, Lineup $lineup): JsonResponse
    {
        $updated = $this->lineupService->update($lineup, $request->validated());

        return ApiResponse::success(LineupResource::make($updated), 'Lineup updated successfully.');
    }

    public function destroy(Lineup $lineup): JsonResponse
    {
        Gate::authorize('delete', $lineup);
        $this->lineupService->delete($lineup);

        return ApiResponse::success(null, 'Lineup deleted successfully.');
    }

    public function batchUpdateSlots(BatchUpdateSlotsRequest $request, Lineup $lineup): JsonResponse
    {
        $updated = $this->lineupService->batchUpdateSlots($lineup, $request->validated('slots'));

        return ApiResponse::success(LineupResource::make($updated), 'Lineup slots updated successfully.');
    }
}
