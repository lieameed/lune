<?php

test('the homepage redirects to the storefront', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('pages.index'));
});

test('the storefront homepage renders its navigation', function () {
    $this->get(route('pages.index'))
        ->assertSuccessful()
        ->assertSee(route('pages.catalogue'))
        ->assertSee(route('pages.login'));
});

test('storefront pages use the local shared styles', function () {
    foreach ([
        'pages.index',
        'pages.about-us',
        'pages.cart',
        'pages.checkout',
        'pages.history',
        'pages.login',
        'pages.reserve',
        'pages.signup',
    ] as $routeName) {
        $this->get(route($routeName))
            ->assertSuccessful()
            ->assertSee('lune-page')
            ->assertDontSee('cdn.tailwindcss.com');
    }
});
