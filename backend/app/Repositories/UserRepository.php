<?php

namespace App\Repositories;

use App\Contracts\UserRepositoryInterface;
use App\Models\User;

/**
 * Репозиторий пользователей. findByLdapGuid / findByEmail — для LDAP-синхронизации.
 */
class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct()
    {
        $this->model = new User();
    }

    public function findByLdapGuid(string $ldapGuid): ?User
    {
        return $this->model->newQuery()->where('ldap_guid', $ldapGuid)->first();
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->newQuery()->where('email', $email)->first();
    }

    public function save(User $user): User
    {
        $user->save();

        return $user;
    }
}
