<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-4xl font-medium text-gray-900">Good Morning, Super Admin</h1>
                <p class="mt-1 text-base text-gray-500">{{ now()->translatedFormat('l, d M Y') }}</p>
            </div>

            <div class="flex items-center gap-3 rounded-full border border-gray-200 bg-white px-4 py-2 shadow-sm">
                <button type="button" class="relative inline-flex h-9 w-9 items-center justify-center rounded-full text-gray-600 hover:bg-gray-100">
                    <x-heroicon-o-bell class="h-5 w-5" />
                    <span class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full bg-red-500"></span>
                </button>

                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 to-sky-200 text-sm font-semibold text-sky-700">
                        SA
                    </div>
                    <div class="text-left">
                        <div class="text-sm font-semibold text-gray-900">Good Afternoon!</div>
                        <div class="text-xs text-gray-500">SuperAdmin</div>
                    </div>
                    <x-heroicon-o-chevron-down class="h-4 w-4 text-gray-500" />
                </div>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-600">
                        <x-heroicon-o-users class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-xl font-semibold text-gray-900">{{ $userCount }}</p>
                        <p class="text-sm text-gray-500">All Users</p>
                    </div>
                </div>
                <div class="mt-5 flex items-center gap-2 text-sm">
                    <span class="font-semibold text-green-600">0.43% ↑</span>
                </div>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full w-[70%] rounded-full bg-green-500"></div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-600">
                        <x-heroicon-o-building-office-2 class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-xl font-semibold text-gray-900">{{ $companyCount }}</p>
                        <p class="text-sm text-gray-500">All Listings</p>
                    </div>
                </div>
                <div class="mt-5 flex items-center gap-2 text-sm">
                    <span class="font-semibold text-green-600">0.39% ↑</span>
                </div>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full w-[68%] rounded-full bg-blue-500"></div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-600">
                        <x-heroicon-o-briefcase class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-xl font-semibold text-gray-900">{{ $runningAdsCount }}</p>
                        <p class="text-sm text-gray-500">Running Listings</p>
                    </div>
                </div>
                <div class="mt-5 flex items-center gap-2 text-sm">
                    <span class="font-semibold text-red-500">1.39% ↓</span>
                </div>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full w-[52%] rounded-full bg-orange-400"></div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-600">
                        <x-heroicon-o-currency-dollar class="h-6 w-6" />
                    </div>
                    <div>
                        <p class="text-xl font-semibold text-gray-900">{{ number_format($revenueCount, 0) }}K</p>
                        <p class="text-sm text-gray-500">Total Revenue</p>
                    </div>
                </div>
                <div class="mt-5 flex items-center gap-2 text-sm">
                    <span class="font-semibold text-green-600">2.69% ↑</span>
                </div>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-gray-200">
                    <div class="h-full w-[74%] rounded-full bg-violet-500"></div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex flex-wrap gap-3">
                    <h2 class="text-2xl font-semibold text-gray-900">All Listings</h2>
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
                <form wire:submit.prevent="saveListing" class="mb-6 rounded-2xl border border-sky-200 bg-sky-50 p-5 shadow-sm">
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

            <div class="mb-4 flex flex-wrap gap-3 border-b border-gray-200 pb-3">
                <button type="button" wire:click="setFilter('all')" class="pb-2 text-sm font-semibold {{ $activeFilter === 'all' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">All</button>
                <button type="button" wire:click="setFilter('active')" class="pb-2 text-sm font-medium {{ $activeFilter === 'active' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Active</button>
                <button type="button" wire:click="setFilter('pending')" class="pb-2 text-sm font-medium {{ $activeFilter === 'pending' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Pending</button>
                <button type="button" wire:click="setFilter('suspended')" class="pb-2 text-sm font-medium {{ $activeFilter === 'suspended' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Suspended</button>
                <button type="button" wire:click="setFilter('closed')" class="pb-2 text-sm font-medium {{ $activeFilter === 'closed' ? 'border-b-2 border-sky-600 text-sky-600' : 'text-gray-500 hover:text-gray-700' }}">Closed</button>
            </div>

            <div class="mb-4 flex flex-col gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3 md:flex-row md:items-center">
                <button type="button" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-gray-600">
                    <x-heroicon-o-funnel class="h-4 w-4" />
                </button>

                <div class="relative flex-1">
                    <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                    <input type="text" value="Search listings by name, location or date" class="w-full rounded-lg border border-gray-200 bg-white py-2.5 pl-9 pr-3 text-sm text-gray-500 focus:border-sky-500 focus:outline-none" />
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($this->visibleCompaniesProperty as $company)
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                            <div class="text-base font-semibold text-gray-900">{{ $company['name'] }}</div>
                            <button type="button" class="inline-flex h-8 w-8 items-center justify-center rounded hover:bg-gray-100">
                                <x-heroicon-o-ellipsis-vertical class="h-4 w-4 text-gray-500" />
                            </button>
                        </div>

                        <div class="p-4">
                            <div class="mb-3 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold
                                @if (($company['status_key'] ?? 'active') === 'active') bg-green-100 text-green-700
                                @elseif (($company['status_key'] ?? 'active') === 'pending') bg-amber-100 text-amber-700
                                @elseif (($company['status_key'] ?? 'active') === 'suspended') bg-red-100 text-red-700
                                @elseif (($company['status_key'] ?? 'active') === 'closed') bg-blue-100 text-blue-700
                                @else bg-sky-100 text-sky-700
                                @endif">
                                {{ $company['status'] }}
                            </div>

                            <div class="mb-4 overflow-hidden rounded-xl bg-gray-100">
                                <img src="{{ $company['image'] }}" alt="{{ $company['name'] }}" class="h-44 w-full object-cover" />
                            </div>

                            <div class="space-y-2 rounded-xl bg-gray-50 p-3 text-sm text-gray-600">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-gray-500">Location</span>
                                    <span class="font-medium text-gray-900">{{ $company['location'] }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-gray-500">Reserve</span>
                                    <span class="font-medium text-gray-900">{{ $company['reserve_price'] ?: '—' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-gray-500">Start</span>
                                    <span class="font-medium text-gray-900">{{ $company['start_date'] ?: '—' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-gray-500">End</span>
                                    <span class="font-medium text-gray-900">{{ $company['end_date'] ?: '—' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-2 xl:col-span-3 rounded-xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center text-sm text-gray-500">
                        No listings found for this filter.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-panels::page>

