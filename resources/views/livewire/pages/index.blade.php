<div>
    <!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Agile Bid Hub - Real Estate Auction Platform</title>
<!-- BEGIN: Scripts and Styles -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style data-purpose="custom-colors">
    :root {
      --primary-blue: #22799c;
      --secondary-blue: #1b6380;
      --dark-footer: #164e63;
    }
    .bg-primary-blue { background-color: var(--primary-blue); }
    .text-primary-blue { color: var(--primary-blue); }
    .border-primary-blue { border-color: var(--primary-blue); }
  </style>
<style data-purpose="layout-helpers">
    .card-shadow { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .hero-gradient { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)); }
  </style>
<!-- END: Scripts and Styles -->
</head>
<x-header>
    <!-- <x-subheader></x-subheader> -->
</x-header>

<body class="bg-gray-100 text-gray-800 font-sans">
<!-- BEGIN: MainHeader -->

<!-- END: MainHeader -->
<main class="container mx-auto px-4 py-6">
<!-- BEGIN: HeroSection -->
@if ($featuredListing)
<section class="relative overflow-hidden h-[400px] mb-12" data-purpose="hero-slider">
<img alt="{{ $featuredListing['name'] }}" class="w-full h-full object-cover" src="{{ $featuredListing['image'] }}"/>
<div class="absolute inset-0 hero-gradient flex flex-col justify-center px-12 text-white">
<h2 class="text-3xl font-bold mb-2">{{ $featuredListing['name'] }}</h2>
<p class="text-xl mb-6">{{ $featuredListing['location'] }} &middot; {{ $featuredListing['reserve_price'] }}</p>
<a href="{{ route('listing.show', $featuredListing['id']) }}" class="w-fit bg-primary-blue hover:bg-secondary-blue px-6 py-2 rounded flex items-center gap-2 uppercase text-sm font-bold">
<svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path clip-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" fill-rule="evenodd"></path></svg>
          View More Details
        </a>
</div>
@if (count($trendingListings) > 1)
<button type="button" wire:click="moveFeaturedSlide(-1)" aria-label="Previous trending listing" class="absolute left-4 top-1/2 -translate-y-1/2 rounded-full bg-black/40 p-3 text-white hover:bg-black/60">
    <span aria-hidden="true">&#8592;</span>
</button>
<button type="button" wire:click="moveFeaturedSlide(1)" aria-label="Next trending listing" class="absolute right-4 top-1/2 -translate-y-1/2 rounded-full bg-black/40 p-3 text-white hover:bg-black/60">
    <span aria-hidden="true">&#8594;</span>
</button>
<div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
    @foreach ($trendingListings as $index => $listing)
        <button type="button" wire:click="setFeaturedSlide({{ $index }})" aria-label="Show {{ $listing['name'] }}" aria-current="{{ $index === $activeFeaturedIndex ? 'true' : 'false' }}" class="h-3 w-3 rounded-full {{ $index === $activeFeaturedIndex ? 'bg-white' : 'bg-white/50' }}"></button>
    @endforeach
</div>
</section>
@endif
@endif
<!-- END: HeroSection -->

<!-- Top Bar -->
<x-categories></x-categories>

@if ($selectedListing)
<section class="mb-12 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
    <div class="grid gap-6 md:grid-cols-2">
        <div class="overflow-hidden rounded-lg bg-gray-100">
            <img src="{{ $selectedListing['image'] ?? '' }}" alt="{{ $selectedListing['name'] ?? 'Selected listing' }}" class="h-full w-full object-cover" />
        </div>
        <div>
            <p class="mb-2 text-xs font-bold uppercase tracking-wide text-[#1b75bb]">
                {{ $selectedListing['detail_code'] ?? 'Listing Code' }}
            </p>
            <h3 class="mb-3 text-2xl font-bold text-gray-900">
                {{ $selectedListing['detail_title'] ?? $selectedListing['name'] ?? 'Listing details' }}
            </h3>
            <p class="mb-2 text-sm font-medium text-gray-600">{{ $selectedListing['location_detail'] ?? $selectedListing['location'] ?? '' }}</p>
            <p class="mb-4 text-xl font-bold text-gray-900">
                {{ $selectedListing['reserve_price'] ?? 'Reserve price unavailable' }}
                @if (!empty($selectedListing['price_usd']))
                    <span class="ml-2 text-sm font-medium text-[#1b75bb]">{{ $selectedListing['price_usd'] }}</span>
                @endif
            </p>
            <p class="text-sm leading-6 text-gray-700">{{ $selectedListing['description'] ?? '' }}</p>
            <div class="mt-5 flex gap-3">
                <button type="button" wire:click="clearSelection" class="rounded bg-gray-700 px-4 py-2 text-xs font-bold uppercase text-white hover:bg-gray-800">
                    Close Details
                </button>
            </div>
        </div>
    </div>
</section>
@endif

<!-- BEGIN: PropertyListingGrid -->
<section class="mb-12">
<h3 class="text-2xl font-bold mb-6 flex items-center gap-2">
        Trending Items
      </h3>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
@forelse ($trendingListings as $listing)
<div class="bg-white border border-gray-200 overflow-hidden" data-purpose="property-card">
<div class="relative h-48">
<img alt="{{ $listing['name'] }}" class="w-full h-full object-cover" src="{{ $listing['image'] }}"/>
</div>
<div class="p-4">
<span class="text-red-600 text-xs font-bold block mb-1">{{ $listing['days_left'] }}</span>
<h4 class="font-bold text-sm line-clamp-2 mb-2">{{ $listing['name'] }}</h4>
<p class="text-xs font-semibold text-gray-500 mb-1">{{ $listing['location'] }}</p>
<h3 class="text-xs font-semibold">Start: {{ $listing['start_date'] }}<br/></h3>
<h3 class="text-xs font-semibold mb-3">End: {{ $listing['end_date'] }} &middot; {{ $listing['reserve_price'] }}</h3>
<a href="{{ route('listing.show', $listing['id']) }}" class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800">
<svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path clip-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" fill-rule="evenodd"></path></svg>
              MORE DETAILS
                        </a>
</div>
</div>
@empty
        <p class="text-sm text-gray-600">No trending listings are available right now.</p>
@endforelse
</div>
</section>
<!-- END: PropertyListingGrid -->
<!-- BEGIN: BannerSection -->
<section class="mb-12 bg-primary-blue rounded-lg overflow-hidden relative min-h-[160px] flex items-center px-12" data-purpose="cta-banner">
<div class="z-10 text-white">
<h3 class="text-4xl font-bold mb-2 italic">Own your<br/>dream home<br/>today!</h3>
<p class="text-sm mb-4">Great deals for your money.</p>
<button class="bg-white text-primary-blue px-6 py-2 rounded-full text-xs font-bold hover:bg-gray-100 transition-colors">Register Now</button>
</div>
<!-- Decorative House Image -->
<img alt="House graphic" class="absolute right-12 bottom-0 h-40 object-contain mix-blend-screen opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuByMZ1CrqQcj4Wo98WHHPJj3JMvkyGzCY2YDoXD-73_pX3HVG5Rgp942S57qSGDYkrGUfxweMSeFLWgi-d9eXj-iN3mymccPEVJ47l7v0qQQiCF9c8v-2_jjHXQF1oCQiHEUhN6cwUoCybYTVAJTbfekaQP7eHxWpGqwLwLWMVFdq2BFCzMJ1XGIsZPb7-x9hbDFB_5Ol1KxH_QRx-vAaydbSZyeTbpYS4qVacZS_W9xLX8lnT8FyDXx17teMOZUlL_8NxapMyZbl8"/>
<div class="absolute bottom-2 left-4 text-[10px] text-white/50">*Terms &amp; Conditions apply</div>
</section>
<!-- END: BannerSection -->
<!-- BEGIN: UpcomingAuctions -->
<section class="mb-12">
    <h3 class="text-2xl font-bold mb-6">Upcoming Auctions</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($upcomingListings as $listing)
            <div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
                <div class="h-48 bg-gray-200">
                    <img class="w-full h-full object-cover" src="{{ $listing['image'] }}" alt="{{ $listing['title'] }}" />
                </div>
                <div class="p-4">
                    <span class="text-red-600 text-xs font-bold block mb-1">{{ $listing['days_left'] }}</span>
                    <div class="flex flex-col gap-2">
                        <div>
                            <h4 class="font-bold text-sm line-clamp-2 mb-2">{{ $listing['title'] }}</h4>
                            <p class="text-xs text-gray-500 mb-4">{{ $listing['subtitle'] }}<br/>Start: {{ $listing['start_date'] }}<br/>End: {{ $listing['end_date'] }}</p>
                        </div>
                        <div>
                            <a href="{{ route('listing.show', $listing['id']) }}" class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase">
                                <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>
                                MORE DETAILS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
<!-- END: UpcomingAuctions -->
 <!-- BEGIN: EndingSoon -->
<section class="mb-12">
    <h3 class="text-2xl font-bold mb-6">Ending Soon</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($endingListings as $listing)
            <div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
                <div class="h-48 bg-gray-200">
                    <img class="w-full h-full object-cover" src="{{ $listing['image'] }}" alt="{{ $listing['title'] }}" />
                </div>
                <div class="p-4">
                    <span class="text-red-600 text-xs font-bold block mb-1">{{ $listing['days_left'] }}</span>
                    <h4 class="font-bold text-sm line-clamp-2 mb-2">{{ $listing['title'] }}</h4>
                    <p class="text-xs text-gray-500 mb-4">{{ $listing['subtitle'] }}<br/>Start: {{ $listing['start_date'] }}<br/>End: {{ $listing['end_date'] }}</p>
                    <a href="{{ route('listing.show', $listing['id']) }}" class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase">
                        <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>
                        MORE DETAILS
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>
<!-- END: EndingSoon -->

<!-- BEGIN: LiveAuctionBanner -->
<section class="mb-12 bg-primary-blue rounded-lg overflow-hidden relative min-h-[160px] flex items-center px-12" data-purpose="cta-live-banner">
<div class="z-10 text-white">
<h3 class="text-4xl font-bold mb-2 italic">Bid online<br/>with<br/>live Auction</h3>
<p class="text-sm mb-4">Great deals for your money.</p>
<button class="bg-white text-primary-blue px-6 py-2 rounded-full text-xs font-bold hover:bg-gray-100 transition-colors">Register Now</button>
</div>
<img alt="House graphic" class="absolute right-12 bottom-0 h-40 object-contain mix-blend-screen opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD6LTi5M67gNuDV0a6jsTNVaNlSKL539J5UksJ2ov8Fg-E2kQH_Wb-k5YPRbXvcHXOGivCXTM-C5xg-sBn8Ff-0n1UxD4NsjrPvqJMo-I11MFwpxF1VjFw9vBWZnLEpzzpdxngivBP4T9iGH98fcA-V6sD3I87XFPO-GSoWAVyZkda0czM_ShI2YVtUP6VkhjunrIJb835UnrbBrbT1A3HwX7sBQp7LrzC0TMKI9X7vcsvSZU7iUMTM37oCNjX6OtmpXoUX5PA2qYI"/>
<div class="absolute bottom-2 left-4 text-[10px] text-white/50">*Terms &amp; Conditions apply</div>
</section>
<!-- END: LiveAuctionBanner -->
<!-- BEGIN: SavedForLater -->
<section class="mb-12">
    <h3 class="text-2xl font-bold mb-6">Saved for later</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($savedListings as $listing)
            <div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
                <div class="h-48 bg-gray-200">
                    <img class="w-full h-full object-cover" src="{{ $listing['image'] }}" alt="{{ $listing['title'] }}" />
                </div>
                <div class="p-4">
                    <span class="text-red-600 text-xs font-bold block mb-1">{{ $listing['days_left'] }}</span>
                    <h4 class="font-bold text-sm line-clamp-2 mb-2">{{ $listing['title'] }}</h4>
                    <p class="text-xs text-gray-500 mb-4">{{ $listing['subtitle'] }}<br/>Start: {{ $listing['start_date'] }}<br/>End: {{ $listing['end_date'] }}</p>
                    <a href="{{ route('listing.show', $listing['id']) }}" class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase">
                        <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>
                        MORE DETAILS
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>
<!-- END: SavedForLater -->
</main>

<!-- Floating Action Button (D as shown in image) -->
<div class="fixed bottom-6 right-6 w-12 h-12 bg-purple-600 rounded-full shadow-lg flex items-center justify-center text-white font-bold text-lg cursor-pointer hover:bg-purple-700 transition-colors z-[100]">
    D
  </div>
</body>
<x-footer></x-footer>
</html>
</div>