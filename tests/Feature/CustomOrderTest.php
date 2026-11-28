<?php

use Illuminate\Http\UploadedFile;

test('a custom order confirmation identifies the submitted email address', function () {
    $email = 'charlotte@example.com';

    $this->post(route('pages.reserve.submit'), [
        'full_name' => 'Charlotte Windsor',
        'email' => $email,
        'phone' => '+62 812-3456-7890',
        'event_type' => 'birthday',
        'target_date' => today()->addDays(4)->toDateString(),
        'flavor' => 'vanilla',
        'portions' => '20 servings',
        'description' => 'A vanilla cake with fresh flowers.',
    ])
        ->assertRedirect(route('pages.reserve'))
        ->assertSessionHas('custom_order_sent_to', $email);

    $this->get(route('pages.reserve'))
        ->assertSuccessful()
        ->assertSee('Your custom order has been sent to')
        ->assertSee($email)
        ->assertSee('no email was actually sent');
});

test('custom order submission validates its email and required lead time', function () {
    $this->from(route('pages.reserve'))
        ->followingRedirects()
        ->post(route('pages.reserve.submit'), [
            'full_name' => 'Charlotte Windsor',
            'email' => 'not-an-email',
            'phone' => '+62 812-3456-7890',
            'event_type' => 'birthday',
            'target_date' => today()->addDays(2)->toDateString(),
            'flavor' => 'vanilla',
            'portions' => '20 servings',
            'description' => 'A vanilla cake with fresh flowers.',
        ])
        ->assertSuccessful()
        ->assertSee('novalidate', false)
        ->assertSee('The email field must be a valid email address.')
        ->assertSee('The target date field must be a date after or equal to')
        ->assertDontSee('Please correct the highlighted fields and submit again.');
});

test('custom orders require a correctly formatted phone number and a numeric portion count', function () {
    $this->from(route('pages.reserve'))
        ->followingRedirects()
        ->post(route('pages.reserve.submit'), [
            'full_name' => 'Charlotte Windsor',
            'email' => 'charlotte@example.com',
            'phone' => '+62 812-3456 7890',
            'event_type' => 'birthday',
            'target_date' => today()->addDays(4)->toDateString(),
            'flavor' => 'vanilla',
            'portions' => 'many servings',
            'description' => 'A vanilla cake with fresh flowers.',
        ])
        ->assertSuccessful()
        ->assertSee('The phone number must follow the format +62 812 3456 7890.')
        ->assertSee('Estimated portions or size must include a positive number.');
});

test('custom orders reject non-image reference files', function () {
    $this->from(route('pages.reserve'))
        ->followingRedirects()
        ->post(route('pages.reserve.submit'), [
            'full_name' => 'Charlotte Windsor',
            'email' => 'charlotte@example.com',
            'phone' => '+62 812-3456-7890',
            'event_type' => 'birthday',
            'target_date' => today()->addDays(4)->toDateString(),
            'flavor' => 'vanilla',
            'portions' => '20 servings',
            'description' => 'A vanilla cake with fresh flowers.',
            'reference_image' => UploadedFile::fake()->create('reference.txt', 10, 'text/plain'),
        ])
        ->assertSuccessful()
        ->assertSee('The reference image field must be an image.');
});
