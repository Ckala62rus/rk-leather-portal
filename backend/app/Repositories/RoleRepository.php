<?php

namespace App\Repositories;

use App\Contracts\RoleRepositoryInterface;
use App\Models\Role;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function __construct()
    {
        $this->model = new Role();
    }

    public function findBySlug(string $slug): ?Role
    {
        return $this->model->newQuery()->where('slug', $slug)->first();
    }
}
