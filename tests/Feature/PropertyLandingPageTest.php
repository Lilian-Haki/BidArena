<?php

use App\Livewire\LandingPage;
use App\Livewire\Bid;
use App\Livewire\Property;
use App\Mail\ViewingCalendarInvite;
use App\Models\Listings;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Database\Seeders\HomepageListingsSeeder;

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

it('renders trending listings from the database and lets visitors change the featured slide', function () {
    Listings::create([
        'name' => 'First Trending Home',
        'status' => 'trending',
    ]);
    Listings::create([
        'name' => 'Second Trending Home',
        'status' => 'trending',
    ]);

    $secondSlideName = Listings::query()
        ->where('status', 'trending')
        ->latest()
        ->skip(1)
        ->value('name');

    Livewire::test(LandingPage::class)
        ->assertSee('First Trending Home')
        ->assertSee('Second Trending Home')
        ->call('moveFeaturedSlide', 1)
        ->assertSet('activeFeaturedIndex', 1)
        ->assertSet('featuredListing.name', $secondSlideName);
});

it('seeds homepage trending listings idempotently', function () {
    $this->seed(HomepageListingsSeeder::class);
    $this->seed(HomepageListingsSeeder::class);

    expect(Listings::query()->where('status', 'trending')->count())->toBe(3);
});

it('links homepage listings to their detail pages', function () {
    $listingIds = [];
    foreach (['upcoming', 'ending', 'saved'] as $status) {
        $listingIds[] = Listings::create([
            'name' => ucfirst($status).' Property',
            'status' => $status,
        ])->id;
    }

    $component = Livewire::test(LandingPage::class);
    foreach ($listingIds as $listingId) {
        $component->assertSee(route('listing.show', $listingId), false);
    }
});

it('keeps the landing page public and requires authentication for listing and bid pages', function () {
    $listing = Listings::create(['name' => 'Private Listing Details']);

    $this->get('/')
        ->assertOk();

    $this->get('/listing')
        ->assertRedirect(route('login'));
    $this->get(route('listing.show', $listing->id))
        ->assertRedirect(route('login'));
    $this->get('/bid')
        ->assertRedirect(route('login'));
    $this->get(route('bid.show', $listing->id))
        ->assertRedirect(route('login'));
});

it('shows the selected listing on the property detail page', function () {
    $listing = Listings::create([
        'name' => 'Riverside Family Home',
        'description' => 'A bright home beside the river.',
        'location' => 'Nairobi, Kenya',
        'reserve_price' => 'KES 10,000,000',
        'status' => 'ending',
    ]);

    $this->actingAs(User::factory()->create());

    $this->get(route('listing.show', $listing->id))
        ->assertOk()
        ->assertSee($listing->name)
        ->assertSee($listing->description)
        ->assertSee($listing->location)
        ->assertSee($listing->reserve_price);
});

it('renders the viewing invite date from the parsed date value', function () {
    $listing = Listings::create(['name' => 'Viewing Date Test']);

    $renderedMail = (new ViewingCalendarInvite($listing, '2026-10-10', 'viewer@example.com'))->render();

    expect($renderedMail)->toContain('Saturday, October 10, 2026');
});

it('limits viewing date selection to the listing date range', function () {
    Mail::fake();

    $listing = Listings::create([
        'name' => 'Viewing Calendar Home',
        'start_date' => '2026-10-10',
        'end_date' => '2026-10-12',
    ]);

    $component = Livewire::test(Property::class, ['id' => $listing->id])
        ->assertSee('Book Viewing')
        ->call('openViewingModal')
        ->assertSet('showViewingModal', true)
        ->assertSee('Available dates:')
        ->assertSee('bg-sky-100', false)
        ->call('selectViewingDate', '2026-10-09')
        ->assertHasErrors('viewingDate')
        ->call('selectViewingDate', '2026-10-10')
        ->assertSet('viewingDate', '2026-10-10')
        ->call('confirmViewingDate')
        ->assertSet('showViewingEmailModal', true)
        ->set('viewingEmail', 'viewer@example.com')
        ->call('scheduleViewing')
        ->assertSet('viewingConfirmation', '2026-10-10')
        ->assertSet('viewingConfirmationEmail', 'viewer@example.com')
        ->assertSee('Online Auction')
        ->assertSee('Calendar invitation sent to viewer@example.com')
        ->assertDontSee('AB6AXuBA1B6crsfYIbNWAO_wmZMcUfGm9a4CDRQDGpCyIGuxuUvz55OqSyDm9S3gk2HL0B0p0GNgMlYZ_VFX2VXxZ_l9RMJw0cHWXUVMc0EdAxfVN9WM7FBkDk0F4V-snacWCAfHIRbj0dmzU12kJh7dNUB9E53QhhWMz3aylIUzcz-nscFU0EOpUKY1PfUYY1NXH89-8ds8pl6bwcPHDoSrktN5B8ei7Bou9NhzgAUPLG2JYuBFXUl53G-J7ncA0Ni9ZNEhpKKg2Aes1XQ')
        ->assertSee(route('bid.show', $listing->id), false);

    Mail::assertSent(ViewingCalendarInvite::class, fn (ViewingCalendarInvite $mail): bool =>
        $mail->attendeeEmail === 'viewer@example.com'
        && $mail->viewingDate === '2026-10-10'
    );

    $component->call('openViewingModal')
        ->call('selectViewingDate', '2026-10-12')
        ->assertSet('viewingDate', '2026-10-12')
        ->call('selectViewingDate', '2026-10-13')
        ->assertHasErrors('viewingDate');
});

it('opens the selected auction and validates a bid amount', function () {
    $listing = Listings::create([
        'image' => 'https://example.test/selected-auction-listing.jpg',
        'name' => 'Auction Page Listing',
        'reserve_price' => 'KES 10,000,000',
        'status' => 'upcoming',
    ]);

    $this->actingAs(User::factory()->create());

    $this->get(route('bid.show', $listing->id))
        ->assertOk()
        ->assertSee($listing->name)
        ->assertSee($listing->image, false);

    Livewire::test(Bid::class, ['id' => $listing->id])
        ->call('openBidModal')
        ->assertSet('showBidModal', true)
        ->assertSee('Enter Bid Amount')
        ->set('bidAmount', '0')
        ->call('confirmBidAmount')
        ->assertHasErrors('bidAmount')
        ->set('bidAmount', '14500000')
        ->call('confirmBidAmount')
        ->assertSet('showBidModal', false)
        ->assertSee('Bid amount entered: KES 14,500,000.00');
});
