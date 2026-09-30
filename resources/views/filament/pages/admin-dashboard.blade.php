<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                @php($greeting = now()->hour < 12 ? 'Morning' : (now()->hour < 18 ? 'Afternoon' : 'Evening'))
                <h1 class="text-3xl font-semibold tracking-normal text-gray-900">Good {{ $greeting }}, {{ auth()->user()?->name ?? 'Super Admin' }}</h1>
                <p class="mt-1 text-sm text-gray-500">{{ now()->translatedFormat('l, d M Y') }}</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <x-heroicon-o-users class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">All Users</p>
                        <p class="text-xs text-gray-500">Registered accounts</p>
                    </div>
                </div>
                <div class="mt-4 text-2xl font-semibold text-gray-900">{{ number_format($userCount) }}</div>
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full w-full rounded-full bg-emerald-500"></div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                        <x-heroicon-o-building-office-2 class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">All Listings</p>
                        <p class="text-xs text-gray-500">Across all statuses</p>
                    </div>
                </div>
                <div class="mt-4 text-2xl font-semibold text-gray-900">{{ number_format($listingCount) }}</div>
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full w-full rounded-full bg-indigo-500"></div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-orange-50 text-orange-600">
                        <x-heroicon-o-briefcase class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Running Listings</p>
                        <p class="text-xs text-gray-500">Currently on the market</p>
                    </div>
                </div>
                <div class="mt-4 text-2xl font-semibold text-gray-900">{{ number_format($runningAdsCount) }}</div>
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full w-full rounded-full bg-orange-400"></div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                        <x-heroicon-o-currency-dollar class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Total Reserve Value</p>
                        <p class="text-xs text-gray-500">Sum of listed reserve prices</p>
                    </div>
                </div>
                <div class="mt-4 text-2xl font-semibold text-gray-900">KES {{ number_format($reserveValue, 0) }}</div>
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100">
                    <div class="h-full w-full rounded-full bg-violet-500"></div>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex flex-wrap gap-3">
                        <h2 class="text-xl font-semibold text-gray-900">All Listings</h2>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        <x-heroicon-o-arrow-down-tray class="h-4 w-4" />
                        Reports
                    </button>
                    <button wire:click="$set('showCreateForm', true)" type="button" class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">
                        <x-heroicon-o-plus class="h-4 w-4" />
                        New Listing
                    </button>
                </div>
            </div>

            @if ($showCreateForm)
                <form wire:submit.prevent="saveListing" class="mb-6 rounded-lg border border-sky-200 bg-sky-50 p-5 shadow-sm">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <h3 class="text-lg font-semibold text-gray-900">Create New Listing</h3>
                        <button type="button" wire:click="$set('showCreateForm', false)" class="text-sm font-medium text-gray-500 hover:text-gray-700">Close</button>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Listing name</label>
                            <input wire:model.defer="newName" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-sky-500 focus:outline-none" placeholder="3 Bedroom Apartment" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Location</label>
                            <input wire:model.defer="newLocation" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-sky-500 focus:outline-none" placeholder="Nairobi, Kenya" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                            <select wire:model.defer="newStatus" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-sky-500 focus:outline-none">
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="suspended">Suspended</option>
                                <option value="closed">Closed</option>
                                <option value="trending">Trending</option>
                                <option value="upcoming">Upcoming</option>
                                <option value="ending">Ending</option>
                                <option value="saved">Saved</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Reserve price</label>
                            <input wire:model.defer="newReservePrice" type="text" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-sky-500 focus:outline-none" placeholder="Kes. 12M" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Start date</label>
                            <input wire:model.defer="newStartDate" type="date" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-sky-500 focus:outline-none" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">End date</label>
                            <input wire:model.defer="newEndDate" type="date" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-sky-500 focus:outline-none" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-sm font-medium text-gray-700">Image URL</label>
                            <input wire:model.defer="newImage" type="url" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-sky-500 focus:outline-none" placeholder="https://..." />
                        </div>
                        <div class="md:col-span-2">
                            <label class="mb-1 block text-sm font-medium text-gray-700">Description</label>
                            <textarea wire:model.defer="newDescription" rows="4" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-sky-500 focus:outline-none" placeholder="Listing description..."></textarea>
                        </div>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">
                            <x-heroicon-o-plus class="h-4 w-4" />
                            Save Listing
                        </button>
                    </div>
                </form>
            @endif

            <div class="mb-4 flex gap-5 overflow-x-auto border-b border-gray-200 pb-3">
                <button type="button" wire:click="setFilter('all')" class="pb-2 text-sm font-semibold {{ $activeFilter === 'all' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">All</button>
                <button type="button" wire:click="setFilter('active')" class="pb-2 text-sm font-medium {{ $activeFilter === 'active' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Active</button>
                <button type="button" wire:click="setFilter('pending')" class="pb-2 text-sm font-medium {{ $activeFilter === 'pending' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Pending</button>
                <button type="button" wire:click="setFilter('suspended')" class="pb-2 text-sm font-medium {{ $activeFilter === 'suspended' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Suspended</button>
                <button type="button" wire:click="setFilter('closed')" class="pb-2 text-sm font-medium {{ $activeFilter === 'closed' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Closed</button>
                <button type="button" wire:click="setFilter('trending')" class="pb-2 text-sm font-medium {{ $activeFilter === 'trending' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Trending</button>
                <button type="button" wire:click="setFilter('upcoming')" class="pb-2 text-sm font-medium {{ $activeFilter === 'upcoming' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Upcoming</button>
                <button type="button" wire:click="setFilter('ending')" class="pb-2 text-sm font-medium {{ $activeFilter === 'ending' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Ending</button>
                <button type="button" wire:click="setFilter('saved')" class="pb-2 text-sm font-medium {{ $activeFilter === 'saved' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Saved</button>
            </div>

            <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center">
                <div class="relative flex-1 md:max-w-md">
                    <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input type="search" wire:model.live.debounce.300ms="searchTerm" placeholder="Search listings by name, location or status" class="w-full rounded-md border border-gray-300 bg-white py-2.5 pl-9 pr-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500" />
                </div>
                <span class="text-sm text-gray-500">{{ count($this->visibleListings) }} listings</span>
            </div>

            <div class="overflow-x-auto rounded-md border border-gray-200">
                <table class="w-full min-w-[850px] border-collapse text-left text-sm">
                    <thead class="bg-sky-50 text-[11px] font-semibold uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Listing</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Location</th>
                            <th class="px-4 py-3">Auction dates</th>
                            <th class="px-4 py-3 text-right">Reserve price</th>
                            <th class="px-4 py-3 text-right">Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($this->visibleListings as $listing)
                    @php($statusClasses = match ($listing['status_key']) {
                        'active', 'trending' => 'bg-emerald-100 text-emerald-700',
                        'pending', 'upcoming' => 'bg-amber-100 text-amber-700',
                        'suspended', 'ending' => 'bg-red-100 text-red-700',
                        'closed' => 'bg-blue-100 text-blue-700',
                        default => 'bg-gray-100 text-gray-700',
                    })
                    <tr class="transition-colors hover:bg-sky-50/50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $listing['image'] }}" alt="" class="h-10 w-12 rounded object-cover" />
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-gray-900">{{ $listing['name'] }}</p>
                                    <p class="mt-0.5 text-xs text-gray-500">{{ $listing['property_document'] }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses }}">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $listing['status'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-700">{{ $listing['location'] }}</td>
                        <td class="px-4 py-3 text-xs text-gray-600">
                            <span>{{ $listing['start_date'] ?: 'Not set' }}</span>
                            <span class="mx-1 text-gray-400">to</span>
                            <span>{{ $listing['end_date'] ?: 'Not set' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900">{{ $listing['reserve_price'] ?: 'Not set' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ \App\Filament\Resources\Listings\ListingsResource::getUrl('edit', ['record' => $listing['id']]) }}" class="font-medium text-sky-700 hover:text-sky-900">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-sm text-gray-500">No listings match this search or status.</td>
                    </tr>
                @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-filament-panels::page>

