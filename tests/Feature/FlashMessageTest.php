<?php

it('announces a failed sign-in as an alert that stays until dismissed', function () {
    $this->withSession(['error' => "Sign-in didn't go through. Please try again."])
        ->get('/')
        ->assertSeeInOrder(['role="alert"', 'Sign-in didn&#039;t go through. Please try again.', 'aria-label="Dismiss"'], false)
        ->assertDontSee('setTimeout(() => shown = false', false);
});

it('thanks a signee with a status that fades on its own', function () {
    $this->withSession(['status' => 'Thank you for signing the guestbook!'])
        ->get('/')
        ->assertSeeInOrder(['setTimeout(() => shown = false, 8000)', 'role="status"', 'Thank you for signing the guestbook!'], false);
});

it('shows nothing when there is nothing to say', function () {
    $this->get('/')
        ->assertDontSee('aria-label="Dismiss"', false);
});
