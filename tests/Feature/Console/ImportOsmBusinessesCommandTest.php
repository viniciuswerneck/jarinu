<?php

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

it('imports businesses from overpass', function () {
    Http::fake(['overpass-api.de/*' => Http::response(['elements' => [
        ['type' => 'node', 'id' => 1, 'lat' => -23.1, 'lon' => -46.72, 'tags' => ['name' => 'Padaria Central', 'shop' => 'bakery']],
    ]], 200)]);

    $this->artisan('osm:import-businesses')->assertExitCode(0);
    $this->assertDatabaseHas('businesses', ['osm_id' => 1, 'name' => 'Padaria Central']);
});

it('reports imported updated and ignored counts', function () {
    Http::fake(['overpass-api.de/*' => Http::response(['elements' => [
        ['type' => 'node', 'id' => 1, 'lat' => -23.1, 'lon' => -46.72, 'tags' => ['name' => 'Padaria Central', 'shop' => 'bakery']],
        ['type' => 'node', 'id' => 2, 'lat' => -23.1, 'lon' => -46.72, 'tags' => ['shop' => 'bakery']],
    ]], 200)]);

    $this->artisan('osm:import-businesses')
        ->expectsOutputToContain('1 importados, 0 atualizados, 1 ignorados, 0 preservados')
        ->assertExitCode(0);
});

it('handles overpass network failure with a clear error', function () {
    Http::fake(['overpass-api.de/*' => Http::response('error', 500)]);

    $this->artisan('osm:import-businesses')
        ->expectsOutputToContain('Overpass API retornou erro HTTP 500')
        ->assertExitCode(1);
});

it('handles overpass connection exception with a clear error', function () {
    Http::fake(function () {
        throw new ConnectionException('Connection timed out');
    });

    $this->artisan('osm:import-businesses')
        ->expectsOutputToContain('Falha ao consultar Overpass API: Connection timed out')
        ->assertExitCode(1);
});
