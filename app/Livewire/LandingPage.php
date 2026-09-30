<?php

namespace App\Livewire;

use App\Models\Listings;
use Livewire\Component;

class LandingPage extends Component
{
    public array $listings = [];

    public array $featuredListing = [];

    public int $activeFeaturedIndex = 0;

    public array $trendingListings = [];

    public array $upcomingListings = [];

    public array $endingListings = [];

    public array $savedListings = [];

    public ?array $selectedListing = null;

    public function mount(): void
    {
        $this->listings = Listings::query()
            ->latest()->get()
            ->map(function (Listings $listing): array {
                $status = strtolower((string) ($listing->status ?? 'active'));

                return [
                    'id' => $listing->id,
                    'name' => $listing->name ?: 'Untitled Listing',
                    'title' => $listing->name ?: 'Untitled Listing',
                    'description' => $listing->description ?: '',
                    'location' => $listing->location ?: 'Nairobi, Kenya',
                    'subtitle' => $listing->location ?: 'Nairobi, Kenya',
                    'start_date' => $listing->start_date ? $listing->start_date->format('jS M, Y') : '',
                    'end_date' => $listing->end_date ? $listing->end_date->format('jS M, Y') : '',
                    'days_left' => $listing->viewing_days ?: 'Available',
                    'viewing_days' => $listing->viewing_days ?: '',
                    'reserve_price' => $listing->reserve_price ?: 'Reserve price unavailable',
                    'status' => $status,
                    'category' => $status,
                    'image' => $listing->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=900&q=80',
                    'detail_title' => $listing->name ?: 'Listing details',
                    'detail_code' => $listing->property_document ?: 'HSE-'.str_pad((string) $listing->id, 4, '0', STR_PAD_LEFT),
                    'location_detail' => $listing->location ?: 'Nairobi, Kenya',
                    'seller' => 'BidHub Admin',
                    'contact' => '+254 700 000 000',
                    'price_usd' => null,
                    'viewing_hours' => 'Monday - Friday: 08h00 - 16h00',
                    'description' => $listing->description ?: 'A listing available on the BidHub marketplace.',
                ];
            })
            ->values()
            ->all();

        $this->featuredListing = collect($this->listings)->firstWhere('status', 'trending') ?: [];
        $this->trendingListings = collect($this->listings)->where('status', 'trending')->values()->all();
        $this->upcomingListings = collect($this->listings)->where('status', 'upcoming')->values()->all();
        $this->endingListings = collect($this->listings)->where('status', 'ending')->values()->all();
        $this->savedListings = collect($this->listings)->where('status', 'saved')->values()->all();
    }

    public function setFeaturedSlide(int $index): void
    {
        if (! isset($this->trendingListings[$index])) {
            return;
        }

        $this->activeFeaturedIndex = $index;
        $this->featuredListing = $this->trendingListings[$index];
    }

    public function moveFeaturedSlide(int $direction): void
    {
        $count = count($this->trendingListings);

        if ($count < 2) {
            return;
        }

        $this->setFeaturedSlide(($this->activeFeaturedIndex + ($direction < 0 ? -1 : 1) + $count) % $count);
    }

    public function showListing($listingId): void
    {
        $listing = Listings::query()->find((int) $listingId);

        if (! $listing) {
            $this->selectedListing = null;

            return;
        }

        $status = strtolower((string) ($listing->status ?? 'active'));

        $this->selectedListing = [
            'id' => $listing->id,
            'name' => $listing->name ?: 'Untitled Listing',
            'title' => $listing->name ?: 'Untitled Listing',
            'description' => $listing->description ?: '',
            'location' => $listing->location ?: 'Nairobi, Kenya',
            'subtitle' => $listing->location ?: 'Nairobi, Kenya',
            'start_date' => $listing->start_date ? $listing->start_date->format('jS M, Y') : '',
            'end_date' => $listing->end_date ? $listing->end_date->format('jS M, Y') : '',
            'days_left' => $listing->viewing_days ?: 'Available',
            'viewing_days' => $listing->viewing_days ?: '',
            'reserve_price' => $listing->reserve_price ?: 'Reserve price unavailable',
            'status' => $status,
            'category' => $status,
            'image' => $listing->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=900&q=80',
            'detail_title' => $listing->name ?: 'Listing details',
            'detail_code' => $listing->property_document ?: 'HSE-'.str_pad((string) $listing->id, 4, '0', STR_PAD_LEFT),
            'location_detail' => $listing->location ?: 'Nairobi, Kenya',
            'seller' => 'BidHub Admin',
            'contact' => '+254 700 000 000',
            'price_usd' => null,
            'viewing_hours' => 'Monday - Friday: 08h00 - 16h00',
        ];
    }

    public function clearSelection(): void
    {
        $this->selectedListing = null;
    }

    public function getFeaturedListingProperty(): ?array
    {
        return collect($this->listings)
            ->firstWhere('status', 'trending');
    }

    public function getTrendingListingsProperty(): array
    {
        return collect($this->listings)
            ->where('status', 'trending')
            ->values()
            ->all();
    }

    public function getUpcomingListingsProperty(): array
    {
        return collect($this->listings)
            ->where('status', 'upcoming')
            ->values()
            ->all();
    }

    public function getEndingListingsProperty(): array
    {
        return collect($this->listings)
            ->where('status', 'ending')
            ->values()
            ->all();
    }

    public function getSavedListingsProperty(): array
    {
        return collect($this->listings)
            ->where('status', 'saved')
            ->values()
            ->all();
    }

    public function render()
    {
        return view('livewire.pages.index');
    }
}
