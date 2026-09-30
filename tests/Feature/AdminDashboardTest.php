<?php

use App\Filament\Pages\Dashboard;
use App\Models\Listings;
use App\Models\User;
use Livewire\Livewire;

it('shows live listing metrics and filters the admin dashboard table', function () {
    Listings::create([
        'name' => 'Lake View Apartment',
        'location' => 'Nakuru, Kenya',
        'reserve_price' => 'KES 12M',
        'status' => 'active',
    ]);
    Listings::create([
        'name' => 'City Centre Office',
        'location' => 'Nairobi, Kenya',
        'reserve_price' => 'KES 4M',
        'status' => 'pending',
    ]);

    Livewire::actingAs(User::factory()->create())
        ->test(Dashboard::class)
        ->assertSet('listingCount', 2)
        ->assertSet('runningAdsCount', 1)
        ->assertSet('reserveValue', 16_000_000.0)
        ->assertSee('Lake View Apartment')
        ->assertSee('City Centre Office')
        ->assertSee('KES 16,000,000')
        ->set('searchTerm', 'Nakuru')
        ->assertSee('Lake View Apartment')
        ->assertDontSee('City Centre Office')
        ->set('searchTerm', '')
        ->call('setFilter', 'pending')
        ->assertSee('City Centre Office')
        ->assertDontSee('Lake View Apartment');
});