<?php

namespace App\Contracts;

use App\Models\Role;

/**
 * Репозиторий ролей (laravel-administrator, laravel-user).
 */
interface RoleRepositoryInterface extends BaseRepositoryInterface
{
    public function findBySlug(string $slug): ?Role;
}
