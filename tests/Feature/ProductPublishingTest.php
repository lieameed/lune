<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

test('only an admin can access the add menu page', function () {
    $this->get(route('pages.add'))->assertRedirect(route('login'));

    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->get(route('pages.add'))
        ->assertForbidden();

    $this->actingAs($customer)
        ->get(route('pages.catalogue'))
        ->assertSuccessful()
        ->assertDontSee('Add menu item');

    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))
        ->get(route('pages.add'))
        ->assertSuccessful();

    $this->get(route('pages.catalogue'))
        ->assertSuccessful()
        ->assertSee('Add menu item');
});

test('an admin can publish a product to the catalogue', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    Storage::fake('public');

    $this->actingAs($admin)
        ->post(route('pages.products.store'), [
            'name' => 'Almond croissant',
            'category' => 'Croissants',
            'description' => 'Buttery pastry with toasted almonds.',
            'price' => '45000',
            'image' => UploadedFile::fake()->image('almond-croissant.jpg'),
            'is_new' => '1',
        ])
        ->assertRedirect(route('pages.catalogue'))
        ->assertSessionHas('status');

    $product = Product::query()->firstOrFail();

    expect($product->user_id)->toBe($admin->id)
        ->and($product->is_new)->toBeTrue();
    Storage::disk('public')->assertExists($product->image_path);

    $this->get(route('pages.catalogue'))
        ->assertSuccessful()
        ->assertSee('Almond croissant')
        ->assertSee('Croissants')
        ->assertSee('New')
        ->assertSee(route('pages.detail', $product), false);

    $this->get(route('pages.detail', $product))
        ->assertSuccessful()
        ->assertSee('Almond croissant')
        ->assertSee('Buttery pastry with toasted almonds.')
        ->assertSee('Rp 45.000');
});

test('an admin cannot publish a product without an image', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)
        ->from(route('pages.add'))
        ->followingRedirects()
        ->post(route('pages.products.store'), [
            'name' => 'Almond croissant',
            'category' => 'Croissants',
            'description' => 'Buttery pastry with toasted almonds.',
            'price' => '45000',
        ])
        ->assertSuccessful()
        ->assertSee('The image field is required.');

    expect(Product::query()->count())->toBe(0);
});

test('customers cannot publish products', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('pages.products.store'), [
            'name' => 'Almond croissant',
            'category' => 'Croissants',
            'description' => 'Buttery pastry with toasted almonds.',
            'price' => '45000',
        ])
        ->assertForbidden();

    expect(Product::query()->count())->toBe(0);
});

test('the catalogue filters products by category', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $admin->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'A flaky pastry.',
        'price' => '45000',
    ]);
    $admin->products()->create([
        'name' => 'Lemon tart',
        'category' => 'Tarts',
        'description' => 'A bright citrus tart.',
        'price' => '52000',
    ]);

    $this->get(route('pages.catalogue', ['category' => 'Tarts']))
        ->assertSuccessful()
        ->assertSee('Lemon tart')
        ->assertDontSee('Almond croissant');
});

test('the catalogue searches product names, categories, and descriptions', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $admin->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'Flaky pastry with citrus zest.',
        'price' => '45000',
    ]);
    $admin->products()->create([
        'name' => 'Lemon tart',
        'category' => 'Tarts',
        'description' => 'Bright lemon filling.',
        'price' => '52000',
    ]);

    foreach (['Almond', 'Croissants', 'citrus'] as $searchTerm) {
        $this->get(route('pages.catalogue', ['search' => $searchTerm]))
            ->assertSuccessful()
            ->assertSee('Almond croissant')
            ->assertDontSee('Lemon tart');
    }
});

test('the catalogue combines search with the selected category', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $admin->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'Flaky pastry with citrus zest.',
        'price' => '45000',
    ]);
    $admin->products()->create([
        'name' => 'Lemon tart',
        'category' => 'Tarts',
        'description' => 'Bright lemon filling.',
        'price' => '52000',
    ]);

    $this->get(route('pages.catalogue', ['category' => 'Tarts', 'search' => 'lemon']))
        ->assertSuccessful()
        ->assertSee('Lemon tart')
        ->assertDontSee('Almond croissant');

    $this->get(route('pages.catalogue', ['category' => 'Tarts', 'search' => 'almond']))
        ->assertSuccessful()
        ->assertSee('No menu items matched "almond".')
        ->assertDontSee('Almond croissant');
});

test('the product detail page shows other products in the same category', function () {
    $owner = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $product = $owner->products()->create([
        'name' => 'Almond croissant',
        'category' => 'Croissants',
        'description' => 'A flaky pastry.',
        'price' => '45000',
    ]);
    $relatedProduct = $owner->products()->create([
        'name' => 'Butter croissant',
        'category' => 'Croissants',
        'description' => 'A classic pastry.',
        'price' => '40000',
    ]);
    $unrelatedProduct = $owner->products()->create([
        'name' => 'Lemon tart',
        'category' => 'Tarts',
        'description' => 'A bright citrus tart.',
        'price' => '52000',
    ]);

    $this->get(route('pages.detail', $product))
        ->assertSuccessful()
        ->assertSee('More like this')
        ->assertSee(route('pages.detail', $relatedProduct), false)
        ->assertDontSee(route('pages.detail', $unrelatedProduct), false);
});

test('the database seeder creates the three admin accounts with the default password', function () {
    $this->seed();

    expect(User::query()->where('role', User::ROLE_ADMIN)->count())->toBe(3)
        ->and(User::query()->where('email', 'lieameed@lune.test')->value('name'))->toBe('Lieameed')
        ->and(User::query()->where('email', 'maru@lune.test')->value('name'))->toBe('Maru')
        ->and(User::query()->where('email', 'mikel@lune.test')->value('name'))->toBe('Mikel')
        ->and(Hash::check('password', User::query()->where('email', 'lieameed@lune.test')->value('password')))->toBeTrue();
});
