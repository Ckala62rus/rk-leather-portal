<?php

namespace App\Contracts;

use App\DTOs\LoginCredentialsDTO;
use App\Models\User;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;

/**
 * Интерфейс сервиса LDAP
 */
interface LdapServiceInterface
{
    /**
     * Аутентификация пользователя через LDAP
     *
     * @param LoginCredentialsDTO $credentials
     * @return LdapUser|null
     */
    public function authenticate(LoginCredentialsDTO $credentials): ?LdapUser;

    /**
     * Синхронизировать пользователя из AD
     * 
     * @param LdapUser $ldapUser
     * @return User
     */
    public function syncUser(LdapUser $ldapUser): User;
}
