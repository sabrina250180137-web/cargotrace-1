<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        $this->ensureDefaultStaffAccounts();

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $this->ensureDefaultStaffAccounts();

        $credentials = $request->validated();
        $credentials['email'] = strtolower(trim($credentials['email']));

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai dengan data kami.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => User::ROLE_CUSTOMER,
            'company_name' => $validated['company_name'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Akun berhasil dibuat. Silakan masuk dengan email dan kata sandi Anda.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Ensure default Admin and Operator accounts (@gmail.com) exist automatically.
     */
    private function ensureDefaultStaffAccounts(): void
    {
        $defaults = [
            [
                'old_email' => 'admin@cargotrace.test',
                'email' => 'admin@gmail.com',
                'name' => 'Jennifer Azzahra',
                'role' => User::ROLE_ADMIN,
                'company_name' => 'CargoTrace Global HQ',
                'phone' => '+62-21-555-0100',
            ],
            [
                'old_email' => 'operator@cargotrace.test',
                'email' => 'operator@gmail.com',
                'name' => 'Marcus Chen',
                'role' => User::ROLE_OPERATOR,
                'company_name' => 'CargoTrace Ops Center',
                'phone' => '+62-21-555-0101',
            ],
            [
                'old_email' => 'customer@cargotrace.test',
                'email' => 'customer@gmail.com',
                'name' => 'Nadia Kusuma',
                'role' => User::ROLE_CUSTOMER,
                'company_name' => 'Nusantara Agri Export',
                'phone' => '+62-812-8800-1122',
            ],
        ];

        $emails = array_column($defaults, 'email');
        $existingAccounts = User::whereIn('email', $emails)->get()->keyBy('email');

        foreach ($defaults as $account) {
            $existing = $existingAccounts->get($account['email']);
            if ($existing) {
                $updates = [];
                if ($existing->role !== $account['role']) {
                    $updates['role'] = $account['role'];
                }
                if ($account['role'] === User::ROLE_ADMIN && $existing->name !== $account['name']) {
                    $updates['name'] = $account['name'];
                }
                if ($updates !== []) {
                    $existing->update($updates);
                }
                continue;
            }

            $legacy = User::where('email', $account['old_email'])->first();
            if ($legacy) {
                $legacyUpdates = [
                    'email' => $account['email'],
                    'role' => $account['role'],
                ];
                if ($account['role'] === User::ROLE_ADMIN) {
                    $legacyUpdates['name'] = $account['name'];
                }
                $legacy->update($legacyUpdates);
                continue;
            }

            User::create([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => Hash::make('password'),
                'role' => $account['role'],
                'company_name' => $account['company_name'],
                'phone' => $account['phone'],
            ]);
        }
    }
}
