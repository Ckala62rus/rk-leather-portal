<?php

namespace Tests\Unit;

use App\Models\Role;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use App\Services\LdapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Tests\TestCase;

class LdapServiceTest extends TestCase
{
    use RefreshDatabase;
    use MockeryPHPUnitIntegration;

    public function test_sync_user_assigns_admin_role(): void
    {
        Role::create(['name' => 'Laravel Administrator', 'slug' => 'laravel-administrator']);
        Role::create(['name' => 'Laravel User', 'slug' => 'laravel-user']);

        $ldapUser = Mockery::mock(LdapUser::class);
        $ldapUser->shouldReceive('getConvertedGuid')->andReturn('guid-1');
        $ldapUser->shouldReceive('getDn')->andReturn('dn-1');
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('cn')
            ->andReturn('Admin User');
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('displayname')
            ->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('name')
            ->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('mail')
            ->andReturn('admin@example.com');
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('userprincipalname')
            ->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('samaccountname')
            ->andReturn('admin');
        $ldapUser->shouldReceive('getAttribute')
            ->with('memberof')
            ->andReturn(['CN=Laravel Administrator,OU=Groups,DC=portal,DC=local']);

        $service = new LdapService(new UserRepository(), new RoleRepository());

        $user = $service->syncUser($ldapUser);

        $this->assertDatabaseHas('users', [
            'ldap_guid' => 'guid-1',
            'email' => 'admin@example.com',
        ]);
        $this->assertTrue($user->roles()->where('slug', 'laravel-administrator')->exists());
    }

    public function test_sync_user_assigns_default_role_when_no_groups(): void
    {
        Role::create(['name' => 'Laravel Administrator', 'slug' => 'laravel-administrator']);
        Role::create(['name' => 'Laravel User', 'slug' => 'laravel-user']);

        $ldapUser = Mockery::mock(LdapUser::class);
        $ldapUser->shouldReceive('getConvertedGuid')->andReturn('guid-2');
        $ldapUser->shouldReceive('getDn')->andReturn('dn-2');
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('cn')
            ->andReturn('Regular User');
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('displayname')
            ->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('name')
            ->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('mail')
            ->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('userprincipalname')
            ->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')
            ->with('samaccountname')
            ->andReturn('user');
        $ldapUser->shouldReceive('getAttribute')
            ->with('memberof')
            ->andReturn([]);

        $service = new LdapService(new UserRepository(), new RoleRepository());

        $user = $service->syncUser($ldapUser);

        $this->assertDatabaseHas('users', [
            'ldap_guid' => 'guid-2',
        ]);
        $this->assertTrue($user->roles()->where('slug', 'laravel-user')->exists());
    }

    /** syncUser обновляет существующую запись по email, если не найден по ldap_guid (избегаем дубликата). */
    public function test_sync_user_updates_existing_user_by_email(): void
    {
        Role::create(['name' => 'Laravel Administrator', 'slug' => 'laravel-administrator']);
        Role::create(['name' => 'Laravel User', 'slug' => 'laravel-user']);

        $existingUser = \App\Models\User::factory()->create([
            'email' => 'administrator@portal.local',
            'ldap_guid' => null,
            'name' => 'Old Name',
        ]);
        $existingUser->roles()->attach(Role::where('slug', 'laravel-user')->first()->id);

        $ldapUser = Mockery::mock(LdapUser::class);
        $ldapUser->shouldReceive('getConvertedGuid')->andReturn('new-guid-from-ldap');
        $ldapUser->shouldReceive('getDn')->andReturn('CN=Administrator,CN=Users,DC=portal,DC=local');
        $ldapUser->shouldReceive('getFirstAttribute')->with('cn')->andReturn('Administrator');
        $ldapUser->shouldReceive('getFirstAttribute')->with('displayname')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('name')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('mail')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('userprincipalname')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('samaccountname')->andReturn('Administrator');
        $ldapUser->shouldReceive('getAttribute')->with('memberof')->andReturn([]);

        $service = new LdapService(new UserRepository(), new RoleRepository());
        $user = $service->syncUser($ldapUser);

        $this->assertSame($existingUser->id, $user->id);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('users', [
            'email' => 'administrator@portal.local',
            'ldap_guid' => 'new-guid-from-ldap',
            'name' => 'Administrator',
        ]);
    }

    /** Роль администратора, выданная через portal:ensure-admin, сохраняется при sync (AD не вернул группы). */
    public function test_sync_preserves_manually_granted_admin_role(): void
    {
        Role::create(['name' => 'Laravel Administrator', 'slug' => 'laravel-administrator']);
        Role::create(['name' => 'Laravel User', 'slug' => 'laravel-user']);

        $user = \App\Models\User::factory()->create([
            'ldap_guid' => 'guid-preserve',
            'email' => 'manual-admin@portal.local',
        ]);
        $user->roles()->attach(Role::where('slug', 'laravel-administrator')->first()->id);

        $ldapUser = Mockery::mock(LdapUser::class);
        $ldapUser->shouldReceive('getConvertedGuid')->andReturn('guid-preserve');
        $ldapUser->shouldReceive('getDn')->andReturn('CN=Manual Admin,DC=portal,DC=local');
        $ldapUser->shouldReceive('getFirstAttribute')->with('cn')->andReturn('Manual Admin');
        $ldapUser->shouldReceive('getFirstAttribute')->with('displayname')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('name')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('mail')->andReturn('manual-admin@portal.local');
        $ldapUser->shouldReceive('getFirstAttribute')->with('userprincipalname')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('samaccountname')->andReturn(null);
        $ldapUser->shouldReceive('getAttribute')->with('memberof')->andReturn([]);

        $service = new LdapService(new UserRepository(), new RoleRepository());
        $synced = $service->syncUser($ldapUser);

        $this->assertTrue($synced->roles()->where('slug', 'laravel-administrator')->exists());
    }

    /** Domain Admins даёт роль администратора. */
    public function test_sync_user_assigns_admin_from_domain_admins_group(): void
    {
        Role::create(['name' => 'Laravel Administrator', 'slug' => 'laravel-administrator']);
        Role::create(['name' => 'Laravel User', 'slug' => 'laravel-user']);

        $ldapUser = Mockery::mock(LdapUser::class);
        $ldapUser->shouldReceive('getConvertedGuid')->andReturn('guid-domain-admin');
        $ldapUser->shouldReceive('getDn')->andReturn('CN=Administrator,CN=Users,DC=portal,DC=local');
        $ldapUser->shouldReceive('getFirstAttribute')->with('cn')->andReturn('Administrator');
        $ldapUser->shouldReceive('getFirstAttribute')->with('displayname')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('name')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('mail')->andReturn('admin@portal.local');
        $ldapUser->shouldReceive('getFirstAttribute')->with('userprincipalname')->andReturn(null);
        $ldapUser->shouldReceive('getFirstAttribute')->with('samaccountname')->andReturn(null);
        $ldapUser->shouldReceive('getAttribute')->with('memberof')
            ->andReturn(['CN=Domain Admins,CN=Users,DC=portal,DC=local']);

        $service = new LdapService(new UserRepository(), new RoleRepository());
        $user = $service->syncUser($ldapUser);

        $this->assertTrue($user->roles()->where('slug', 'laravel-administrator')->exists());
    }
}
