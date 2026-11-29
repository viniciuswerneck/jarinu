<?php

it('renders the public home page', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Portal de Jarinu');
    $response->assertSee('Guia');
    $response->assertSee('Agenda');
    $response->assertSee('Classificados');
    $response->assertSee('História');
});
