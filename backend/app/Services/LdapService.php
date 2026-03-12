<?php

namespace App\Services;

use App\Contracts\LdapServiceInterface;
use App\Contracts\RoleRepositoryInterface;
use App\Contracts\UserRepositoryInterface;
use App\DTOs\LoginCredentialsDTO;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use LdapRecord\Connection;
use LdapRecord\Container;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;

/**
 * Сервис для работы с Active Directory через LDAP
 * 
 * Обеспечивает авторизацию пользователей через AD
 * и синхронизацию ролей из групп AD
 */
class LdapService implements LdapServiceInterface
{
    private Connection $connection;

    /**
     * LdapService constructor.
     * 
     * Инициализирует подключение к LDAP
     */
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly RoleRepositoryInterface $roleRepository
    )
    {
        $options = [];
        if (defined('LDAP_OPT_X_TLS_REQUIRE_CERT') && defined('LDAP_OPT_X_TLS_NEVER')) {
            $options[LDAP_OPT_X_TLS_REQUIRE_CERT] = LDAP_OPT_X_TLS_NEVER;
        }

        $useSsl = filter_var(config('ldap.connections.default.use_ssl', env('LDAP_SSL', false)), FILTER_VALIDATE_BOOLEAN);
        $useTls = filter_var(config('ldap.connections.default.use_tls', env('LDAP_TLS', false)), FILTER_VALIDATE_BOOLEAN);

        $this->connection = new Connection([
            'hosts' => [config('ldap.connections.default.hosts.0', env('LDAP_HOST'))],
            'username' => config('ldap.connections.default.username', env('LDAP_USERNAME')),
            'password' => config('ldap.connections.default.password', env('LDAP_PASSWORD')),
            'port' => config('ldap.connections.default.port', env('LDAP_PORT', 389)),
            'base_dn' => config('ldap.connections.default.base_dn', env('LDAP_BASE_DN')),
            'timeout' => config('ldap.connections.default.timeout', 5),
            'use_ssl' => $useSsl,
            'use_tls' => $useTls,
            'options' => $options,
        ]);

        Container::addConnection($this->connection);
    }

    /**
     * Аутентификация пользователя через LDAP
     *
     * @param LoginCredentialsDTO $credentials
     * @return LdapUser|null Аутентифицированный пользователь LDAP или null
     */
    public function authenticate(LoginCredentialsDTO $credentials): ?LdapUser
    {
        try {
            $user = LdapUser::findByOrFail('samaccountname', $credentials->username);

            if ($this->connection->auth()->attempt($user->getDn(), $credentials->password)) {
                return $user;
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Ошибка LDAP аутентификации', [
                'username' => $credentials->username,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Синхронизировать пользователя из AD в локальную БД.
     *
     * Логика поиска: 1) по ldap_guid; 2) если не найден — по email (чтобы привязать LDAP к существующей записи,
     * созданной вручную или через portal:ensure-admin). Создаём новую запись только если не нашли ни по guid, ни по email.
     * Так избегаем дубликатов (unique constraint на email).
     *
     * @param LdapUser $ldapUser Пользователь из AD
     * @return User Локальный пользователь
     */
    public function syncUser(LdapUser $ldapUser): User
    {
        $user = $this->userRepository->findByLdapGuid($ldapUser->getConvertedGuid());

        $email = $ldapUser->getFirstAttribute('mail') ?? $ldapUser->getFirstAttribute('userprincipalname');
        if (!$email) {
            $account = $ldapUser->getFirstAttribute('samaccountname') ?? 'user';
            $domain = env('AD_DOMAIN', 'portal.local');
            $email = strtolower($account) . '@' . $domain;
        }

        if (!$user) {
            $user = $this->userRepository->findByEmail($email);
        }

        if (!$user) {
            $user = new User();
            $user->ldap_guid = $ldapUser->getConvertedGuid();
            $user->ldap_dn = $ldapUser->getDn();
        } else {
            $user->ldap_guid = $ldapUser->getConvertedGuid();
            $user->ldap_dn = $ldapUser->getDn();
        }

        $user->name = $ldapUser->getFirstAttribute('cn') ?? $ldapUser->getFirstAttribute('displayname') ?? $ldapUser->getFirstAttribute('name');
        $user->email = $email;
        $this->userRepository->save($user);
        
        // Синхронизируем роли из групп AD
        $this->syncUserRoles($user, $ldapUser);
        
        return $user;
    }

    /**
     * Синхронизировать роли пользователя из групп AD.
     *
     * Группы задаются в LDAP_ADMIN_GROUP (через запятую: Laravel Administrator, Domain Admins, Administrators)
     * и LDAP_USER_GROUP. Если пользователь уже имел роль laravel-administrator (выдана через portal:ensure-admin),
     * но AD не вернул подходящие группы — роль сохраняем. Иначе при каждом входе она бы затиралась.
     *
     * @param User $user Локальный пользователь
     * @param LdapUser $ldapUser Пользователь из AD
     */
    private function syncUserRoles(User $user, LdapUser $ldapUser): void
    {
        $groups = $ldapUser->getAttribute('memberof') ?? [];

        // LDAP_ADMIN_GROUP: одна группа или несколько через запятую
        $adminGroups = array_map('trim', explode(',', env('LDAP_ADMIN_GROUP', 'Laravel Administrator, Domain Admins, Administrators')));
        $userGroups = array_map('trim', explode(',', env('LDAP_USER_GROUP', 'Laravel User')));

        // Сохраняем вручную выданную роль админа — sync не должна её затирать (portal:ensure-admin)
        $hadAdmin = $user->roles()->where('slug', 'laravel-administrator')->exists();

        // Собираем ID ролей (без дубликатов — пользователь может быть в нескольких группах AD с одной ролью)
        $roleIds = [];
        $hasAdmin = false;

        foreach ($groups as $groupDn) {
            $groupName = $this->extractGroupName($groupDn);
            if (in_array($groupName, $adminGroups, true)) {
                $role = $this->roleRepository->findBySlug('laravel-administrator');
                if ($role && !in_array($role->id, $roleIds, true)) {
                    $roleIds[] = $role->id;
                    $hasAdmin = true;
                }
            } elseif (!$hasAdmin && in_array($groupName, $userGroups, true)) {
                $role = $this->roleRepository->findBySlug('laravel-user');
                if ($role && !in_array($role->id, $roleIds, true)) {
                    $roleIds[] = $role->id;
                }
            }
        }

        // Восстанавливаем вручную выданную роль админа, если AD не вернул подходящие группы
        if ($hadAdmin && !$hasAdmin) {
            $adminRole = $this->roleRepository->findBySlug('laravel-administrator');
            if ($adminRole) {
                $roleIds[] = $adminRole->id;
                $hasAdmin = true;
            }
        }

        // Fallback при проблемах с AD: если email в LDAP_ADMIN_FALLBACK_EMAILS — выдаём админа
        // (когда AD не возвращает группы или memberof пустой)
        if (!$hasAdmin && !empty(env('LDAP_ADMIN_FALLBACK_EMAILS'))) {
            $fallbackEmails = array_map('trim', explode(',', env('LDAP_ADMIN_FALLBACK_EMAILS')));
            if (in_array(strtolower($user->email), array_map('strtolower', $fallbackEmails), true)) {
                $adminRole = $this->roleRepository->findBySlug('laravel-administrator');
                if ($adminRole) {
                    $roleIds = [$adminRole->id];
                }
            }
        }

        // Если нет ролей — назначаем роль по умолчанию
        if (empty($roleIds)) {
            $defaultRole = $this->roleRepository->findBySlug('laravel-user');
            if ($defaultRole) {
                $roleIds[] = $defaultRole->id;
            }
        }

        $user->roles()->sync($roleIds);
    }

    /**
     * Извлечь название группы из DN
     * 
     * @param string $dn Distinguished Name
     * @return string Название группы
     */
    private function extractGroupName(string $dn): string
    {
        if (preg_match('/CN=([^,]+)/', $dn, $matches)) {
            return $matches[1];
        }
        return '';
    }
}
