<?php

namespace App\Contracts;

use App\Models\User;

/**
 * Репозиторий пользователей (LDAP-синхронизация, роли).
 */
interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /** Поиск по GUID из AD (для синхронизации при входе). */
    public function findByLdapGuid(string $ldapGuid): ?User;

    /** Поиск по email (обновление ldap_guid при повторном входе). */
    public function findByEmail(string $email): ?User;

    public function save(User $user): User;
}
