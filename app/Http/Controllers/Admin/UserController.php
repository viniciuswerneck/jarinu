<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'papel' => ['nullable', Rule::enum(UserRole::class)],
            'email' => ['nullable', Rule::in(['confirmado', 'pendente'])],
        ]);

        $users = User::query()
            ->withCount(['classifieds', 'businesses', 'reviews'])
            ->when($filters['q'] ?? null, fn ($query, string $search) => $query->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->when($filters['papel'] ?? null, fn ($query, string $role) => $query->where('role', $role))
            ->when(($filters['email'] ?? null) === 'confirmado', fn ($query) => $query->whereNotNull('email_verified_at'))
            ->when(($filters['email'] ?? null) === 'pendente', fn ($query) => $query->whereNull('email_verified_at'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', ['users' => $users, 'filters' => $filters]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User(['role' => UserRole::USER])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $user->forceFill([
            'role' => $validated['role'],
            'email_verified_at' => now(),
        ])->save();

        return redirect()->route('admin.users.index')->with('status', "Conta de {$user->name} criada.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::enum(UserRole::class)],
            'verified' => ['nullable', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $role = UserRole::from($validated['role']);

        if ($user->is($request->user()) && $role !== UserRole::SUPER_ADMIN) {
            throw ValidationException::withMessages(['role' => 'Você não pode tirar o seu próprio acesso de administrador.']);
        }

        if ($user->isAdmin() && $role !== UserRole::SUPER_ADMIN && User::query()->where('role', UserRole::SUPER_ADMIN)->count() <= 1) {
            throw ValidationException::withMessages(['role' => 'O site precisa de pelo menos um administrador.']);
        }

        $user->fill(['name' => $validated['name'], 'email' => $validated['email']]);
        if (filled($validated['password'] ?? null)) {
            $user->password = $validated['password'];
        }
        $user->forceFill([
            'role' => $role,
            'email_verified_at' => ($validated['verified'] ?? false) ? ($user->email_verified_at ?? now()) : null,
        ])->save();

        return redirect()->route('admin.users.index')->with('status', "Conta de {$user->name} atualizada.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Você não pode apagar a sua própria conta por aqui.');
        }

        if ($user->isAdmin() && User::query()->where('role', UserRole::SUPER_ADMIN)->count() <= 1) {
            return back()->with('error', 'O site precisa de pelo menos um administrador.');
        }

        DB::transaction(function () use ($user) {
            $businessIds = $user->businesses()->pluck('businesses.id');
            $user->delete();

            // Empresas que ficaram sem nenhum responsável voltam a "não reivindicada".
            Business::query()->whereIn('id', $businessIds)->whereDoesntHave('responsibles')->update(['is_claimed' => false]);
        });

        return redirect()->route('admin.users.index')->with('status', "Conta de {$user->name} apagada.");
    }
}
