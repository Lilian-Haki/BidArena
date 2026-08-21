<?php

namespace App\Filament\Pages;

use App\Models\Listings;
use App\Models\User;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Support\Str;

class Dashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Dashboard';

    protected static ?string $slug = 'dashboard';

    protected string $view = 'filament.pages.admin-dashboard';

    public int $userCount = 0;

    public int $companyCount = 0;

    public int $runningAdsCount = 0;

    public float $revenueCount = 0;

    public array $companies = [];

    public string $activeFilter = 'all';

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
        $this->companyCount = Listings::query()->count();
        $this->runningAdsCount = Listings::query()->whereIn('status', ['trending', 'upcoming', 'ending'])->count();
        $this->revenueCount = Listings::query()->get()->reduce(function (float $total, Listings $listing): float {
            return $total + self::parseReservePrice($listing->reserve_price ?? '');
        }, 0.0);

        $this->companies = Listings::query()->latest()->get()->map(function (Listings $listing): array {
            $status = strtolower((string) ($listing->status ?? 'active'));
            $normalizedStatus = in_array($status, ['active', 'pending', 'suspended', 'closed']) ? ucfirst($status) : 'Active';
            $companyId = '#'.strtoupper(Str::substr(md5((string) $listing->id), 0, 6));

            return [
                'id' => $listing->id,
                'name' => $listing->name ?: 'Untitled Listing',
                'domain' => Str::slug($listing->location ?: 'listing', '-').'.com',
                'company_id' => $companyId,
                'location' => $listing->location ?: 'Location unavailable',
                'status' => $normalizedStatus,
                'status_key' => $status,
                'users' => $listing->viewing_days ? (int) preg_replace('/\D+/', '', (string) $listing->viewing_days) : 0,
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

    public function getVisibleCompaniesProperty(): array
    {
        if ($this->activeFilter === 'all') {
            return $this->companies;
        }

        return array_values(array_filter($this->companies, fn (array $company): bool => ($company['status_key'] ?? 'active') === $this->activeFilter));
    }

    protected static function parseReservePrice(?string $value): float
    {
        if (! is_string($value)) {
            return 0.0;
        }

        $clean = preg_replace('/[^0-9.]+/', '', $value);

        if ($clean === '' || $clean === null) {
            return 0.0;
        }

        return (float) $clean;
    }
}
