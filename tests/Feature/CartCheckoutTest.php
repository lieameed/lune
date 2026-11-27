<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('a guest can add a product, change its quantity, and remove it from the cart', function () {
    $product = User::factory()->create()->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'Buttery pastry with toasted almonds.',
        'price' => '45000',
    ]);

    $this->post(route('pages.cart.items.store', $product), ['quantity' => 2])
        ->assertRedirect(route('pages.detail', $product))
        ->assertSessionHas('cart', [$product->id => 2]);

    $this->get(route('pages.cart'))
        ->assertSuccessful()
        ->assertSee('Almond croissant')
        ->assertSee('Rp 90.000')
        ->assertSee('2 items');

    $this->patch(route('pages.cart.items.update', $product), ['quantity' => [$product->id => 3]])
        ->assertRedirect(route('pages.cart'))
        ->assertSessionHas('cart', [$product->id => 3]);

    $this->delete(route('pages.cart.items.destroy', $product))
        ->assertRedirect(route('pages.cart'))
        ->assertSessionMissing('cart');

    $this->get(route('pages.cart'))
        ->assertSuccessful()
        ->assertSee('Your cart is empty');
});

test('an invalid cart quantity shows inline feedback for the affected item', function () {
    $product = User::factory()->create()->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'Buttery pastry with toasted almonds.',
        'price' => '45000',
    ]);

    $this->withSession(['cart' => [$product->id => 1]])
        ->from(route('pages.cart'))
        ->followingRedirects()
        ->patch(route('pages.cart.items.update', $product), [
            'quantity' => [$product->id => 0],
        ])
        ->assertSuccessful()
        ->assertSee('novalidate', false)
        ->assertSee('id="quantity-'.$product->id.'-error"', false)
        ->assertSee('The quantity field must be at least 1.')
        ->assertDontSee('The quantity.'.$product->id.' field must be at least 1.');
});

test('a cart checkout confirms an order and clears the purchased items', function () {
    $product = User::factory()->create()->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'Buttery pastry with toasted almonds.',
        'price' => '45000',
    ]);

    $this->post(route('pages.cart.items.store', $product), ['quantity' => 2]);

    $this->post(route('pages.cart.checkout'))
        ->assertRedirect(route('pages.checkout'));

    $this->get(route('pages.checkout'))
        ->assertSuccessful()
        ->assertSee('Almond croissant')
        ->assertSee('does not process a real payment or charge you');

    $this->post(route('pages.checkout.pay'), [
        'full_name' => 'Alya Pastry',
        'phone' => '+62 812 3456 7890',
        'address' => '1 Bakery Lane, Jakarta',
        'payment_method' => 'qris',
    ])
        ->assertRedirect(route('pages.checkout'))
        ->assertSessionMissing('cart')
        ->assertSessionHas('order_confirmation')
        ->assertSessionHas('order_history');

    $this->get(route('pages.checkout'))
        ->assertSuccessful()
        ->assertSee('Order confirmed')
        ->assertSee('Alya Pastry')
        ->assertSee('no payment was made.')
        ->assertSee('Rp 90.000');

    $this->get(route('pages.history'))
        ->assertSuccessful()
        ->assertSee('Almond croissant')
        ->assertSee('Rp 90.000')
        ->assertSee('Qris');
});

test('buying directly from a product detail page does not change the cart', function () {
    $user = User::factory()->create();
    $cartProduct = $user->products()->create([
        'name' => 'Butter croissant',
        'category' => 'Croissants',
        'description' => 'A flaky pastry.',
        'price' => '30000',
    ]);
    $directProduct = $user->products()->create([
        'name' => 'Lemon tart',
        'category' => 'Tarts',
        'description' => 'A bright citrus tart.',
        'price' => '52000',
    ]);

    $this->post(route('pages.cart.items.store', $cartProduct), ['quantity' => 1]);

    $this->post(route('pages.checkout.direct', $directProduct), ['quantity' => 2])
        ->assertRedirect(route('pages.checkout'));

    $this->get(route('pages.checkout'))
        ->assertSuccessful()
        ->assertSee('Lemon tart')
        ->assertDontSee('Butter croissant');

    $this->post(route('pages.checkout.pay'), [
        'full_name' => 'Alya Pastry',
        'phone' => '+62 812 3456 7890',
        'address' => '1 Bakery Lane, Jakarta',
        'payment_method' => 'bank_transfer',
    ])
        ->assertRedirect(route('pages.checkout'))
        ->assertSessionHas('cart', [$cartProduct->id => 1]);
});

test('checkout rejects unsupported payment methods and keeps the cart intact', function () {
    $product = User::factory()->create()->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'Buttery pastry with toasted almonds.',
        'price' => '45000',
    ]);

    $this->post(route('pages.cart.items.store', $product), ['quantity' => 1]);
    $this->post(route('pages.cart.checkout'));

    $this->from(route('pages.checkout'))
        ->post(route('pages.checkout.pay'), [
            'full_name' => 'Alya Pastry',
            'phone' => '+62 812 3456 7890',
            'address' => '1 Bakery Lane, Jakarta',
            'payment_method' => 'real_card',
        ])
        ->assertRedirect(route('pages.checkout'))
        ->assertSessionHasErrors('payment_method')
        ->assertSessionHas('cart', [$product->id => 1]);
});

test('checkout rejects phone numbers outside the expected format', function () {
    $product = User::factory()->create()->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'Buttery pastry with toasted almonds.',
        'price' => '45000',
    ]);

    $this->withSession([
        'checkout' => [
            'source' => 'direct',
            'items' => [$product->id => 1],
        ],
    ])
        ->from(route('pages.checkout'))
        ->post(route('pages.checkout.pay'), [
            'full_name' => 'Alya Pastry',
            'phone' => '081234567890',
            'address' => '1 Bakery Lane, Jakarta',
            'payment_method' => 'qris',
        ])
        ->assertRedirect(route('pages.checkout'))
        ->assertSessionHasErrors('phone');

    $this->get(route('pages.checkout'))
        ->assertSuccessful()
        ->assertSee('The phone number must follow the format +62 812 3456 7890.');
});
