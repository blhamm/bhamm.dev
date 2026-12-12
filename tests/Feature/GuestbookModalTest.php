<?php

use App\Models\Signee;
use Illuminate\Support\Facades\Auth;

function signee(string $email = 'visitor@example.com'): Signee
{
    return Signee::create([
        'name' => 'Visitor',
        'email' => $email,
        'social_auth_type' => 'github',
    ]);
}

it('leaves the guestbook form out for a visitor who has not signed in', function () {
    $this->get('/')
        ->assertSuccessful()
        ->assertDontSee('data-modal="guestbook-modal"', false);
});

it('renders the form, closed, for a signed-in visitor', function () {
    Auth::guard('signee')->login(signee());

    $this->get('/')
        ->assertSuccessful()
        ->assertSee('data-modal="guestbook-modal"', false)
        ->assertSee('Sign the Guestbook');
});

it('opens the form when the sign-in redirect names the visitor', function () {
    $visitor = signee();
    Auth::guard('signee')->login($visitor);

    $this->get('/?guestbook&alt_id='.$visitor->alt_id)
        ->assertSuccessful()
        ->assertSee('data-modal="guestbook-modal"', false);
});

it('sends a visitor home when the link names someone else', function () {
    Auth::guard('signee')->login(signee());
    $someoneElse = signee('someone@example.com');

    $this->get('/?guestbook&alt_id='.$someoneElse->alt_id)->assertRedirect(route('home'));
});

it('sends a visitor home when the link is opened without signing in', function () {
    $this->get('/?guestbook&alt_id='.signee()->alt_id)->assertRedirect(route('home'));
});

it('opens the form in a terminal window with the place right before the period', function () {
    $visitor = signee();
    Auth::guard('signee')->login($visitor);

    $this->get('/?guestbook&alt_id='.$visitor->alt_id)
        ->assertSee('guestbook</span>', false)
        ->assertSee('<span class="pr-[0.25em] text-[#0090f7]" aria-hidden="true">&gt;</span>Sign the Guestbook</h2>', false)
        ->assertSee('font-semibold">your general area</span>.', false);

    expect(resource_path('views/components/modal.blade.php'))->not->toBeFile();
});

it('types the message in the brand font', function () {
    $visitor = signee();
    Auth::guard('signee')->login($visitor);

    $html = $this->get('/?guestbook&alt_id='.$visitor->alt_id)->getContent();

    expect($html)->toMatch('/<textarea[^>]*class="[^"]*\\bfont-brand\\b[^"]*"[^>]*wire:model="message"|<textarea[^>]*wire:model="message"[^>]*class="[^"]*\\bfont-brand\\b/s');
});
