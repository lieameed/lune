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

test('checkout requires items to be selected first', function () {
    $this->get(route('pages.checkout'))
        ->assertRedirect(route('pages.cart'));
});

test('checkout displays an order confirmation without charging a payment', function () {
    $this->withSession([
        'order_confirmation' => [
            'number' => 'LUNE-ABC12345',
            'full_name' => 'Alya Pastry',
            'payment_method' => 'qris',
            'total' => 45000,
        ],
    ])
        ->get(route('pages.checkout'))
        ->assertSuccessful()
        ->assertSee('dialog')
        ->assertSee('LUNE-ABC12345')
        ->assertSee('No payment was made');
});
