<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class TenantUserScope implements Scope
{
    public function __construct(
        private readonly string $teamRelationPath = '',
    ) {}

    /**
     * Apply the multi-tenant user isolation scope when a user is authenticated.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (! Auth::hasUser()) {
            return;
        }

        $userId = Auth::id();

        if ($this->teamRelationPath === '') {
            $builder->where($model->qualifyColumn('user_id'), $userId);

            return;
        }

        $builder->whereHas($this->teamRelationPath, static function (Builder $query) use ($userId): void {
            $query->where('user_id', $userId);
        });
    }
}
