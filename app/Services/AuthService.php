<?php

namespace App\Services;

use App\Enums\UserPlan;
use App\Models\Team;
use App\Models\User;
use App\Repositories\TeamRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private readonly TeamRepository $teamRepository,
    ) {}

    /**
     * Register a new user and automatically provision 1 default Team atomically.
     *
     * @param  array{name: string, email: string, password: string, team_name?: string, device_name?: string}  $data
     * @return array{user: User, team: Team, token: string}
     */
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'plan' => UserPlan::FREE->value,
            ]);

            $team = $this->teamRepository->create([
                'user_id' => $user->id,
                'name' => $data['team_name'] ?? "{$user->name}'s Team",
            ]);

            $token = $user->createToken($data['device_name'] ?? 'api-token')->plainTextToken;

            return [
                'user' => $user,
                'team' => $team,
                'token' => $token,
            ];
        }, attempts: 3);
    }

    /**
     * Authenticate user and issue a Sanctum personal access token.
     *
     * @param  array{email: string, password: string, device_name?: string}  $data
     * @return array{user: User, token: string}
     *
     * @throws ValidationException
     */
    public function login(array $data): array
    {
        $user = User::query()->where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken($data['device_name'] ?? 'api-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }
}
