<?php

namespace App\Services;

use App\Enums\FormationTemplate;
use App\Enums\PositionCode;
use App\Models\Lineup;
use App\Models\Team;
use App\Repositories\LineupRepository;
use App\Repositories\LineupSlotRepository;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Support\Facades\DB;

class LineupService
{
    public function __construct(
        private readonly LineupRepository $lineupRepository,
        private readonly LineupSlotRepository $lineupSlotRepository,
    ) {}

    public function listByTeam(Team $team, int $perPage = 25): CursorPaginator
    {
        return $this->lineupRepository->paginateByTeam($team, $perPage);
    }

    public function show(Lineup $lineup): Lineup
    {
        return $this->lineupRepository->loadWithSlotsAndPlayers($lineup);
    }

    /**
     * Create a new lineup from a formation template, generating exactly 11 initial slots atomically.
     *
     * @param  array{name: string, base_formation: string}  $data
     */
    public function createFromTemplate(Team $team, array $data): Lineup
    {
        $template = FormationTemplate::from($data['base_formation']);

        return DB::transaction(function () use ($team, $data, $template): Lineup {
            $lineup = $this->lineupRepository->create([
                'team_id' => $team->id,
                'name' => $data['name'],
                'base_formation' => $template->value,
            ]);

            $now = now();
            $slots = array_map(
                static fn (array $slot): array => [
                    'lineup_id' => $lineup->id,
                    'slot_index' => $slot['slot_index'],
                    'role_code' => $slot['position_code']->value,
                    'pos_x' => $slot['x'],
                    'pos_y' => $slot['y'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                $template->initialSlots(),
            );

            $this->lineupSlotRepository->insertMany($slots);

            return $this->lineupRepository->loadWithSlotsAndPlayers($lineup);
        }, attempts: 3);
    }

    /**
     * @param  array{name?: string}  $data
     */
    public function update(Lineup $lineup, array $data): Lineup
    {
        $updated = $this->lineupRepository->update($lineup, $data);

        return $this->lineupRepository->loadWithSlotsAndPlayers($updated);
    }

    public function delete(Lineup $lineup): void
    {
        $this->lineupRepository->delete($lineup);
    }

    /**
     * Atomically update normalized coordinates (and optional role_code) for slots in a lineup.
     * GK coordinates remain locked in the penalty area per PRD F2.
     *
     * @param  list<array{id: int, pos_x: float|string, pos_y: float|string, role_code?: string}>  $slotsPayload
     */
    public function batchUpdateSlots(Lineup $lineup, array $slotsPayload): Lineup
    {
        return DB::transaction(function () use ($lineup, $slotsPayload): Lineup {
            $existingSlots = $this->lineupSlotRepository->getByLineup($lineup)->keyBy('id');

            foreach ($slotsPayload as $item) {
                $slot = $existingSlots->get((int) $item['id']);

                if ($slot === null) {
                    continue;
                }

                $targetPosition = isset($item['role_code'])
                    ? PositionCode::from($item['role_code'])
                    : $slot->role_code;

                $attributes = ['role_code' => $targetPosition->value];

                if ($targetPosition !== PositionCode::GK && $slot->role_code !== PositionCode::GK) {
                    $attributes['pos_x'] = number_format((float) $item['pos_x'], 4, '.', '');
                    $attributes['pos_y'] = number_format((float) $item['pos_y'], 4, '.', '');
                }

                $slot->update($attributes);
            }

            return $this->lineupRepository->loadWithSlotsAndPlayers($lineup->refresh());
        }, attempts: 3);
    }
}
