<?php

namespace App\Http\Controllers\Auth;

use App\Contracts\LdapServiceInterface;
use App\DTOs\LoginCredentialsDTO;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

/** Вход через LDAP (AD), синхронизация пользователя, редирект в /admin. */
class LoginController extends Controller
{
    public function __construct(
        private readonly LdapServiceInterface $ldapService
    ) {}

    public function show(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials = LoginCredentialsDTO::fromArray($data);
        $ldapUser = $this->ldapService->authenticate($credentials);

        if (!$ldapUser) {
            return back()->withErrors([
                'username' => 'Неверные учетные данные',
            ]);
        }

        $user = $this->ldapService->syncUser($ldapUser);
        Auth::login($user);

        return redirect()->intended('/admin');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
