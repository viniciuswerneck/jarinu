<?php

use App\Enums\BusinessStatus;
use App\Enums\UserRole;
use App\Models\Business;
use App\Models\Classified;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function userAdmin(): User
{
    $admin = User::factory()->create(['name' => 'Chefe']);
    $admin->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    return $admin;
}

it('lists users with search and filters', function () {
    $admin = userAdmin();
    User::factory()->create(['name' => 'Maria Souza', 'email' => 'maria@example.com']);
    User::factory()->unverified()->create(['name' => 'João Pendente']);

    $this->actingAs($admin)->get(route('admin.users.index'))
        ->assertOk()->assertSee('Maria Souza')->assertSee('João Pendente');

    $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'maria']))
        ->assertSee('Maria Souza')->assertDontSee('João Pendente');

    $this->actingAs($admin)->get(route('admin.users.index', ['email' => 'pendente']))
        ->assertSee('João Pendente')->assertDontSee('Maria Souza');

    $this->actingAs($admin)->get(route('admin.users.index', ['papel' => 'super_admin']))
        ->assertSee('Chefe')->assertDontSee('Maria Souza');
});

it('creates a verified user with a role', function () {
    $this->actingAs(userAdmin())->post(route('admin.users.store'), [
        'name' => 'Nova Pessoa',
        'email' => 'nova@example.com',
        'role' => 'super_admin',
        'password' => 'senha-forte-123',
        'password_confirmation' => 'senha-forte-123',
    ])->assertRedirect(route('admin.users.index'));

    $user = User::query()->where('email', 'nova@example.com')->sole();
    expect($user->role)->toBe(UserRole::SUPER_ADMIN)
        ->and($user->hasVerifiedEmail())->toBeTrue()
        ->and(Hash::check('senha-forte-123', $user->password))->toBeTrue();
});

it('validates unique email on create', function () {
    User::factory()->create(['email' => 'existe@example.com']);

    $this->actingAs(userAdmin())->post(route('admin.users.store'), [
        'name' => 'X', 'email' => 'existe@example.com', 'role' => 'user',
        'password' => 'senha-forte-123', 'password_confirmation' => 'senha-forte-123',
    ])->assertSessionHasErrors('email');
});

it('updates a user and keeps the password when left blank', function () {
    $user = User::factory()->unverified()->create(['password' => 'antiga-senha-123']);

    $this->actingAs(userAdmin())->put(route('admin.users.update', $user), [
        'name' => 'Nome Novo', 'email' => 'novo@example.com', 'role' => 'user', 'verified' => '1',
        'password' => '', 'password_confirmation' => '',
    ])->assertRedirect(route('admin.users.index'));

    $user->refresh();
    expect($user->name)->toBe('Nome Novo')
        ->and($user->email)->toBe('novo@example.com')
        ->and($user->hasVerifiedEmail())->toBeTrue()
        ->and(Hash::check('antiga-senha-123', $user->password))->toBeTrue();
});

it('sets a new password when provided', function () {
    $user = User::factory()->create();

    $this->actingAs(userAdmin())->put(route('admin.users.update', $user), [
        'name' => $user->name, 'email' => $user->email, 'role' => 'user', 'verified' => '1',
        'password' => 'nova-senha-456', 'password_confirmation' => 'nova-senha-456',
    ]);

    expect(Hash::check('nova-senha-456', $user->fresh()->password))->toBeTrue();
});

it('does not let an admin demote or delete themselves', function () {
    $admin = userAdmin();
    userAdmin();

    $this->actingAs($admin)->put(route('admin.users.update', $admin), [
        'name' => $admin->name, 'email' => $admin->email, 'role' => 'user', 'verified' => '1',
    ])->assertSessionHasErrors('role');

    $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertSessionHas('error');

    expect($admin->fresh()->role)->toBe(UserRole::SUPER_ADMIN);
});

it('never leaves the site without an admin', function () {
    $admin = userAdmin();
    $other = User::factory()->create();
    $other->forceFill(['role' => UserRole::SUPER_ADMIN])->save();
    $admin->forceFill(['role' => UserRole::USER])->save(); // só $other é admin agora
    $acting = User::factory()->create();
    $acting->forceFill(['role' => UserRole::SUPER_ADMIN])->save();

    // dois admins ($other e $acting): pode rebaixar $other
    $this->actingAs($acting)->put(route('admin.users.update', $other), [
        'name' => $other->name, 'email' => $other->email, 'role' => 'user', 'verified' => '1',
    ])->assertSessionHasNoErrors();

    expect(User::query()->where('role', UserRole::SUPER_ADMIN)->count())->toBe(1);
});

it('deletes a user, their classifieds, and releases businesses they solely owned', function () {
    $user = User::factory()->create();
    Classified::factory()->create(['user_id' => $user->id]);
    $business = Business::factory()->create(['status' => BusinessStatus::PUBLISHED, 'is_claimed' => true]);
    $business->responsibles()->attach($user->id, ['role' => 'owner']);

    $this->actingAs(userAdmin())->delete(route('admin.users.destroy', $user))
        ->assertRedirect(route('admin.users.index'));

    expect(User::query()->find($user->id))->toBeNull()
        ->and(Classified::query()->count())->toBe(0)
        ->and($business->fresh()->is_claimed)->toBeFalse();
});

it('forbids non admins', function () {
    $this->actingAs(User::factory()->create())->get('/admin/usuarios')->assertForbidden();
});

it('shows Usuários as a real menu item', function () {
    $this->actingAs(userAdmin())->get('/admin')->assertSee(route('admin.users.index'), false);
});
