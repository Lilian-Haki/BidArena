<?php

use App\Livewire\LandingPage;
use App\Models\Listings;
use Livewire\Livewire;

it('loads listings from the database on the public landing page', function () {
    Listings::create([
        'name' => 'Sunset Villa',
        'description' => 'A modern villa with a large compound.',
        'location' => 'Nairobi, Kenya',
        'start_date' => '2026-08-25',
        'end_date' => '2026-08-30',
        'reserve_price' => 'Kes. 12M',
        'viewing_days' => '5 Days Left',
        'status' => 'trending',
        'image' => 'https://example.com/villa.jpg',
    ]);

    $component = Livewire::test(LandingPage::class);

    $component->assertSet('listings.0.name', 'Sunset Villa');
    $component->assertCount('listings', 1);
    $component->assertSet('selectedListing', null);
});
