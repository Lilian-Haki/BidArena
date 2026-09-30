<?php

namespace App\Filament\Pages;

use App\Models\Listings;
use App\Models\User;
use BackedEnum;
use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Dashboard';

    protected static ?string $slug = 'dashboard';

    protected string $view = 'filament.pages.admin-dashboard';

    public int $userCount = 0;

    public int $listingCount = 0;

    public int $runningAdsCount = 0;

    public float $reserveValue = 0;

    public array $listings = [];

    public string $activeFilter = 'all';

    public string $searchTerm = '';

    public bool $showCreateForm = false;

    public ?string $newName = null;

    public ?string $newLocation = null;

    public ?string $newStatus = 'active';

    public ?string $newStartDate = null;

    public ?string $newEndDate = null;

    public ?string $newReservePrice = null;

    public ?string $newDescription = null;

    public ?string $newImage = null;

    public static function getNavigationLabel(): string
    {
        return 'Dashboard';
    }

    public function mount(): void
    {
        $this->refreshMetrics();
    }

    public function refreshMetrics(): void
    {
        $this->userCount = User::query()->count();
        $this->listingCount = Listings::query()->count();
        $this->runningAdsCount = Listings::query()->whereIn('status', ['active', 'trending', 'upcoming', 'ending'])->count();
        $this->reserveValue = Listings::query()->get()->reduce(function (float $total, Listings $listing): float {
            return $total + self::parseReservePrice($listing->reserve_price ?? '');
        }, 0.0);

        $this->listings = Listings::query()->latest()->get()->map(function (Listings $listing): array {
            $status = strtolower((string) ($listing->status ?? 'active'));

            return [
                'id' => $listing->id,
                'name' => $listing->name ?: 'Untitled Listing',
                'property_document' => $listing->property_document ?: 'LIST-'.str_pad((string) $listing->id, 5, '0', STR_PAD_LEFT),
                'location' => $listing->location ?: 'Location unavailable',
                'status' => ucfirst($status),
                'status_key' => $status,
                'image' => $listing->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=900&q=80',
                'start_date' => $listing->start_date ? $listing->start_date->format('Y-m-d') : null,
                'end_date' => $listing->end_date ? $listing->end_date->format('Y-m-d') : null,
                'reserve_price' => $listing->reserve_price ?? '',
            ];
        })->all();
    }

    public function setFilter(string $filter): void
    {
        $this->activeFilter = $filter;
    }

    public function saveListing(): void
    {
        $data = $this->validate([
            'newName' => ['required', 'string', 'max:255'],
            'newLocation' => ['required', 'string', 'max:255'],
            'newStatus' => ['required', 'string', 'in:active,pending,suspended,closed,trending,upcoming,ending,saved'],
            'newStartDate' => ['nullable', 'date'],
            'newEndDate' => ['nullable', 'date', 'after_or_equal:newStartDate'],
            'newReservePrice' => ['nullable', 'string', 'max:255'],
            'newDescription' => ['nullable', 'string'],
            'newImage' => ['nullable', 'url'],
        ]);

        Listings::query()->create([
            'name' => $data['newName'],
            'location' => $data['newLocation'],
            'status' => $data['newStatus'],
            'start_date' => $data['newStartDate'],
            'end_date' => $data['newEndDate'],
            'reserve_price' => $data['newReservePrice'] ?? '',
            'description' => $data['newDescription'] ?? '',
            'image' => $data['newImage'] ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=900&q=80',
            'viewing_days' => 'Available',
        ]);

        $this->reset(['showCreateForm', 'newName', 'newLocation', 'newStatus', 'newStartDate', 'newEndDate', 'newReservePrice', 'newDescription', 'newImage']);
        $this->newStatus = 'active';
        $this->refreshMetrics();
    }

    public function getVisibleListingsProperty(): array
    {
        $search = strtolower(trim($this->searchTerm));

        return array_values(array_filter($this->listings, function (array $listing) use ($search): bool {
            $matchesFilter = $this->activeFilter === 'all'
                || ($listing['status_key'] ?? 'active') === $this->activeFilter;
            $matchesSearch = $search === '' || str_contains(strtolower(implode(' ', [
                $listing['name'],
                $listing['property_document'],
                $listing['location'],
                $listing['status'],
                $listing['reserve_price'],
            ])), $search);

            return $matchesFilter && $matchesSearch;
        }));
    }

    protected static function parseReservePrice(?string $value): float
    {
        if (! is_string($value)) {
            return 0.0;
        }

        if (preg_match('/([0-9]+(?:\.[0-9]+)?)\s*([KM])\b/i', $value, $matches)) {
            $multiplier = strtoupper($matches[2]) === 'M' ? 1_000_000 : 1_000;

            return (float) $matches[1] * $multiplier;
        }

        $clean = preg_replace('/[^0-9.]+/', '', $value);

        if ($clean === '' || $clean === null) {
            return 0.0;
        }

        return (float) $clean;
    }
}
