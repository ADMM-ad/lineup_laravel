<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Team\StoreTeamRequest;
use App\Http\Requests\Api\V1\Team\UpdateTeamRequest;
use App\Http\Resources\Api\V1\TeamResource;
use App\Models\Team;
use App\Services\TeamService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TeamController extends Controller
{
    public function __construct(
        private readonly TeamService $teamService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $teams = $this->teamService->listForUser($request->user());

        return ApiResponse::success(TeamResource::collection($teams), 'Teams retrieved successfully.');
    }

    public function store(StoreTeamRequest $request): JsonResponse
    {
        $team = $this->teamService->createForUser($request->user(), $request->validated());

        return ApiResponse::created(TeamResource::make($team), 'Team created successfully.');
    }

    public function show(Team $team): JsonResponse
    {
        Gate::authorize('view', $team);

        return ApiResponse::success(TeamResource::make($team), 'Team retrieved successfully.');
    }

    public function update(UpdateTeamRequest $request, Team $team): JsonResponse
    {
        $updated = $this->teamService->update($team, $request->validated());

        return ApiResponse::success(TeamResource::make($updated), 'Team updated successfully.');
    }

    public function destroy(Team $team): JsonResponse
    {
        Gate::authorize('delete', $team);
        $this->teamService->delete($team);

        return ApiResponse::success(null, 'Team deleted successfully.');
    }
}
