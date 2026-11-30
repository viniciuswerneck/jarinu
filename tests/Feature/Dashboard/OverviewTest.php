<?php

use App\Enums\BusinessClaimStatus;
use App\Enums\ClassifiedStatus;
use App\Models\Business;
use App\Models\BusinessClaim;
use App\Models\Classified;
use App\Models\User;

it('shows the account overview inside the portal layout', function () {
    $user = User::factory()->create(['name' => 'Maria Souza']);

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Olá, Maria!')
        ->assertSee('Minha conta')
        ->assertSee(route('dashboard.classifieds.index'), false)
        ->assertSee(route('dashboard.businesses.index'), false)
        ->assertSee(route('profile.edit'), false)
        ->assertSee('colaboradores do OpenStreetMap')
        ->assertDontSee("You're logged in!");
});

it('summarizes the user classifieds', function () {
    $user = User::factory()->create();
    Classified::factory()->published()->count(2)->create(['user_id' => $user->id]);
    Classified::factory()->create(['user_id' => $user->id]);
    Classified::factory()->create(['user_id' => $user->id, 'status' => ClassifiedStatus::REJECTED]);
    Classified::factory()->published()->create(['user_id' => $user->id, 'expires_at' => now()->addDays(2)]);
    Classified::factory()->published()->count(5)->create();

    $this->actingAs($user)->get(route('dashboard'))
        ->assertSeeInOrder(['No ar', '3', 'Em análise', '1', 'Precisam de atenção', '2']);
});

it('lists managed businesses and claim statuses with review notes', function () {
    $user = User::factory()->create();
    $owned = Business::factory()->create(['name' => 'Padaria do Bairro']);
    $owned->responsibles()->attach($user->id, ['role' => 'owner']);

    BusinessClaim::factory()->create([
        'user_id' => $user->id,
        'business_id' => Business::factory()->create(['name' => 'Mercado Recusado'])->id,
        'status' => BusinessClaimStatus::REJECTED,
        'review_notes' => 'Documento ilegível',
    ]);
    BusinessClaim::factory()->create([
        'user_id' => $user->id,
        'business_id' => Business::factory()->create(['name' => 'Oficina Pendente'])->id,
        'status' => BusinessClaimStatus::PENDING,
    ]);
    BusinessClaim::factory()->create(['business_id' => Business::factory()->create(['name' => 'Empresa de outra pessoa'])->id]);

    $this->actingAs($user)->get(route('dashboard'))
        ->assertSee('Padaria do Bairro')
        ->assertSee('Mercado Recusado')
        ->assertSee('Documento ilegível')
        ->assertSee('Oficina Pendente')
        ->assertSee('Em análise')
        ->assertDontSee('Empresa de outra pessoa');
});

it('renders every account page with the portal layout', function () {
    $user = User::factory()->create();
    $business = Business::factory()->create();
    $business->responsibles()->attach($user->id, ['role' => 'owner']);
    $classified = Classified::factory()->create(['user_id' => $user->id]);

    foreach ([
        route('dashboard.classifieds.index'),
        route('dashboard.classifieds.create'),
        route('dashboard.classifieds.edit', $classified),
        route('dashboard.businesses.index'),
        route('dashboard.businesses.edit', $business),
        route('dashboard.businesses.posts.index', $business),
        route('dashboard.businesses.posts.create', $business),
        route('profile.edit'),
    ] as $url) {
        $this->actingAs($user)->get($url)
            ->assertOk()
            ->assertSee('Áreas da conta')
            ->assertDontSee('indigo-', false);
    }
});
