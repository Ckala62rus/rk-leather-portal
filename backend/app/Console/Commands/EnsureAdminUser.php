<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class EnsureAdminUser extends Command
{
    protected $signature = 'portal:ensure-admin
                            {email? : Email пользователя для выдачи роли администратора}
                            {--list : Показать список пользователей и выйти}';

    protected $description = 'Выдать роль администратора пользователю по email. Создаёт роли при отсутствии.';

    public function handle(): int
    {
        $this->ensureRoles();

        if ($this->option('list')) {
            $this->listUsers();

            return self::SUCCESS;
        }

        $email = $this->argument('email');
        if (! $email) {
            $this->listUsers();
            $this->newLine();
            $this->line('Запустите с email: <info>php artisan portal:ensure-admin user@example.com</info>');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->error("Пользователь с email «{$email}» не найден.");
            $this->line('Доступные пользователи:');
            $this->listUsers();

            return self::FAILURE;
        }

        $role = Role::where('slug', 'laravel-administrator')->first();
        if (! $role) {
            $this->error('Роль laravel-administrator не найдена. Выполните: php artisan db:seed --class=RoleSeeder');

            return self::FAILURE;
        }

        $user->roles()->syncWithoutDetaching([$role->id]);
        $this->info("Роль «{$role->name}» выдана пользователю «{$user->email}».");

        return self::SUCCESS;
    }

    private function ensureRoles(): void
    {
        $exists = Role::whereIn('slug', ['laravel-administrator', 'laravel-user'])->exists();
        if ($exists) {
            return;
        }
        $this->call('db:seed', ['--class' => 'Database\\Seeders\\RoleSeeder']);
    }

    private function listUsers(): void
    {
        $users = User::select('id', 'email', 'name')->orderBy('id')->get();
        if ($users->isEmpty()) {
            $this->warn('В базе нет пользователей. Войдите через LDAP, затем повторите команду.');

            return;
        }
        $this->table(
            ['ID', 'Email', 'Имя'],
            $users->map(fn ($u) => [$u->id, $u->email ?? '(нет)', $u->name ?? '(нет)'])
        );
    }
}
