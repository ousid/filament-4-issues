<?php

use Filament\Auth\Pages\Register;
use Livewire\Livewire;

it('validates password confirmation', function () {
    Livewire::test(Register::class)
        ->fillForm([
            'password' => 'password123',
            'passwordConfirmation' => 'different-password',
        ])
        ->call('register')
        ->assertHasFormErrors(['passwordConfirmation']);
});
