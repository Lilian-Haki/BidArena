<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>
<div>
    <!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Property Detail - Bid Hub</title>
<!-- BEGIN: External Scripts -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- END: External Scripts -->
<!-- BEGIN: Custom Styles -->
<style data-purpose="typography">
    body {
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      color: #333;
    }
    /* h1, h2, h3 {
      color: #1a202c;
    } */
  </style>
<style data-purpose="layout-adjustments">
    .container-custom {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 1rem;
    }
    .sticky-header {
      position: sticky;
      top: 0;
      z-index: 50;
    }
  </style>
<!-- END: Custom Styles -->
</head>
<x-subheader></x-subheader>
<x-header></x-header>
<body>

<main class="container-custom py-6">
<!-- BEGIN: Breadcrumbs -->
<nav class="text-xs text-[#1b75bb] mb-6 flex items-center gap-1 mt-4">
<a class="hover:underline" href="{{ url('/') }}">Home</a>
<span>&gt;</span>
<a class="hover:underline" href="{{ url('/') }}">{{ ucfirst($listing->status ?: 'Listings') }}</a>
<span>&gt;</span>
<span class="text-gray-500">{{ $listing->property_document ?: 'HSE-'.str_pad((string) $listing->id, 4, '0', STR_PAD_LEFT) }}</span>
</nav>
<!-- END: Breadcrumbs -->
<!-- BEGIN: Property Hero Section -->
<section class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
<!-- Image Gallery -->
<div data-purpose="gallery-container">
<div class="relative bg-gray-200 rounded-lg overflow-hidden mb-4 aspect-[4/3]">
<img alt="{{ $listing->name ?: 'Property listing' }}" class="absolute inset-0 h-full w-full object-cover" src="{{ $listing->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80' }}"/>
<img alt="Main Property Image" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC11atCj-zjTiMnuxm0p6J-VeM87HChheVEWWo_ibKjKsqZrIkwZNw5vnxdRWpnidUXt77d5sbElq0DJIzcEfHeC7oOOLCx0VgxxHL5-Z70Zm9Jg0Bx046uO3U5xT0B6UON4G2Jbp1gcjDWmw3fhOWANBgBveKDBAYNT5uj5N5L3h7xgC7FAwZDajqlc8DlsYnN_8U26zY10uBaW127xOpcostNEzF-lNCvrwfKX3P1a16Osgu25MNicUyqMF4amU3It59_IfVK6Ro"/>
</div>
<div class="relative grid grid-cols-5 gap-2">
<div class="absolute inset-0 grid grid-cols-5 gap-2">
@foreach ($similarListings as $similarListing)
<a href="{{ route('listing.show', $similarListing['id']) }}" class="overflow-hidden rounded hover:opacity-80">
<img alt="{{ $similarListing['name'] }}" class="h-16 w-full object-cover" src="{{ $similarListing['image'] }}"/>
</a>
@endforeach
</div>
<img alt="thumb" class="rounded cursor-pointer border-2 border-[#1b75bb]" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYsnrRep4UariP2dRm0GBTl1OuY1uNaeaTRbEbSd8M64t-__D3dxgJRgyCM0Sf3nKBC-HKvZT5G9X_wpupe5mtjpKLCl9eNmUB2x7xlJMybJaVGYizV0PxYiN5w7yIY7O9ktiIOYct22RMw19nxrCRWMi0uldOTwqv4YkAGBQ2QFVm08Fy3oqNMwfBWXPg6WfHmVTbU4OuTJ0Jog6ZAevazzxeQTVEzvcLe7wvquSbSaw4s15WaEEd8JInFSFc0cKjq6ICnuEPGf8"/>
<img alt="thumb" class="rounded cursor-pointer hover:opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBglcyuRro0Z3mDKeAy72f3vjIdmjnTujgKikZaJGfEkJHVgUb23t7WJwSMPlvwmItzb7ZsNXflT1NxKlQtkZNf1uaj7yr2hKxNdWDqethXMC9JRs9QOUDJKQdMxvj1BUUmxaxVftRhFxQcL-gfQoKhKctgtOMMup6T5we6NCo7eCfsQl4rlLXPs-5CSeESHYPZL6lXlOoGX9WCCO4fU7zM5ojtP3Ywk7BfsrrQGC5O8dZsXpNyiGT3JhElpBdF_F1563xQbPHMI7M"/>
<img alt="thumb" class="rounded cursor-pointer hover:opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuASDR_Y0OV1DEOv7Eq7nvinXJts75GNF0Zea0NNNFVsdSyIDu39-Y8Fr9GLN3VPjFQAaSu4bCmHSCOKQBHnYfhCVHZsyr24JmtEMRnHPOmGnOJPdhMUJvF7TAqah9jVOR3ENbY1mxwUBrI1d_xSKSDsMk4swjaTHGGTRwIcy9qo7zNsv-IfH24w75AWcD9FAMHNcF85zLyktgfJlaP_qW5NVpXQO5fxN9XjfE1MleXmopMaEVmKuBC25-jdlJE3WTf35YYBER_K4Dw"/>
<img alt="thumb" class="rounded cursor-pointer hover:opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGO0BwBsNPDyCKGR7STRH0j_5993YSGroAt9esp0GbiViXfmYiaV4Oh3LtUGPLV4IwVdjWfq78-x-eCNAVUz-2A7s3BA_sfZ8OgMaa3Zz9Y4zGswEzQzHpkeD4su-8e0DloTkP5892xqtBhaLdLAuf7vUAx13TRyjJrgG56qgWT6iSg771TZSZubZB2fEgh5akdFVsiTBrRhoy4V6ngp1e4BvOi87k4EkL3UWKFaFzustq4YnwUN4qrXqquu3gycg96hFRxrg1s3k"/>
<img alt="thumb" class="rounded cursor-pointer hover:opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCn_DhcNUXdP8lSyjAidsWtzdqHjO3rGJwer9VhVGXWTbsPiwCkc27qux6wghy-2NzwXTP8h7j-N3lYdEhZ6ghNQtcRxFJYHScQuKdI6VCad8MYsiU9nubMrRxLePXHEWcudjU6K7WCVTtEcB4z--GOof1fy-9bkHejQDU4-rZXsDFjydIvdL3H3yhgXADW8ku1vdl1ZwD7pAbuYAxoiX-1BAILvFBXKSCROUiCp4998yycHSViUyw3QYoviUHV7c1gDIIJwZIU74k"/>
</div>
</div>
<!-- Property Info -->
<div class="flex flex-col">
<h1 class="text-3xl font-bold mb-4">{{ $listing->name ?: 'Untitled Listing' }} ({{ $listing->property_document ?: 'HSE-'.str_pad((string) $listing->id, 4, '0', STR_PAD_LEFT) }})</h1>
<div class="space-y-4 mb-8">
<div>
<span class="text-gray-500 block text-xs uppercase font-bold">Reserve Price</span>
<span class="text-2xl font-bold">{{ $listing->reserve_price ?: 'Reserve price unavailable' }}</span>
</div>
<div class="grid grid-cols-2 gap-4 text-sm">
<div>
<span class="text-gray-500 block text-xs uppercase font-bold">Closes:</span>
<span class="text-red-600 font-semibold">{{ $listing->end_date?->format('M d, Y') ?? 'To be announced' }}</span>
</div>
<div>
<span class="text-gray-500 block text-xs uppercase font-bold">Auction Status:</span>
<p>{{ $listing->viewing_days ?: 'Details to be announced' }}</p>
</div>
</div>
<div>
<span class="text-gray-500 block text-xs uppercase font-bold">Location:</span>
<p>{{ $listing->location ?: 'Nairobi, Kenya' }}</p>
</div>
</div>
@if ($viewingConfirmation)
<a href="{{ route('bid.show', $listing->id) }}" class="block w-full bg-[#1b75bb] text-white py-4 rounded font-bold text-lg hover:bg-[#155d95] transition-colors text-center">
          Online Auction
        </a>
<p class="mt-3 text-sm font-semibold text-green-700" role="status">
    Calendar invitation sent to {{ $viewingConfirmationEmail }} for {{ \Carbon\Carbon::parse($viewingConfirmation)->format('l, F j, Y') }}.
</p>
@else
<button type="button" wire:click="openViewingModal" class="w-full bg-[#1b75bb] text-white py-4 rounded font-bold text-lg hover:bg-[#155d95] transition-colors">
    Book Viewing
</button>
@endif
<!-- Document Download -->
<div class="mt-8 border-t pt-4">
<h3 class="font-bold text-lg mb-2">Property Documents</h3>
<div class="flex items-center justify-between p-3 bg-gray-100 rounded">
<span class="text-sm font-medium">Listing Reference</span>
<span class="text-[#1b75bb] text-sm font-bold">{{ $listing->property_document ?: 'Not provided' }}</span>
</div>
</div>
</div>
</section>
<!-- END: Property Hero Section -->
<!-- BEGIN: Detailed Sections -->
<div class="space-y-12">
<!-- Description Section -->
<section data-purpose="description">
<h2 class="text-xl font-bold border-b pb-2 mb-4">Description</h2>
<div class="grid grid-cols-1 gap-x-12 gap-y-2 mb-6 text-sm">
<div class="flex justify-between border-b py-2"><span class="text-gray-500">Asset ID</span> <span>{{ $listing->property_document ?: 'HSE-'.str_pad((string) $listing->id, 4, '0', STR_PAD_LEFT) }}</span></div>
<div class="flex justify-between border-b py-2"><span class="text-gray-500">Condition</span> <span>Not specified</span></div>
<div class="flex justify-between border-b py-2"><span class="text-gray-500">Auction ID</span> <span>#{{ $listing->id }}</span></div>
</div>
<p class="text-gray-600 leading-relaxed text-sm">{{ $listing->description ?: 'No description has been provided for this listing.' }}</p>
<div class="flex gap-4 mt-4">
<button class="text-sm flex items-center gap-1 text-gray-500 hover:text-black"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg> Print</button>
<button class="text-sm flex items-center gap-1 text-gray-500 hover:text-black"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg> Share</button>
</div>
</section>
<!-- Q&A Section -->
<section data-purpose="qa">
<h2 class="text-xl font-bold border-b pb-2 mb-4">Q &amp; A</h2>
<p class="text-sm text-gray-600 mb-4">Have a question or looking to schedule an appointment?</p>
<button class="border-2 border-[#1b75bb] text-[#1b75bb] px-6 py-2 rounded font-bold hover:bg-blue-50 transition-colors">Ask your question</button>
</section>
<!-- Seller Information Section -->
<section data-purpose="seller-info">
<h2 class="text-xl font-bold border-b pb-2 mb-4">Seller Information</h2>
<div class="grid grid-cols-1 md:grid-cols-1 gap-y-4 text-sm">
<div class="grid grid-cols-2 border-b">
<span class="text-gray-500 font-bold ">Seller:</span>
<span>BidHub Admin</span>
</div>
<div class="grid grid-cols-2 border-b">
<span class="text-gray-500 font-bold">Item Location:</span>
<span>{{ $listing->location ?: 'Nairobi, Kenya' }}</span>
</div>
<div class="grid grid-cols-2 border-b">
<span class="text-gray-500 font-bold">Contact:</span>
<span>Available on request</span>
</div>
</div>
</section>
<!-- Payment Section -->
<section data-purpose="payment-info">
<h2 class="text-xl font-bold border-b pb-2 mb-4">Payment</h2>
<p class="text-sm text-gray-600 uppercase font-bold mb-2">PAYMENT: If you are the winning bidder, you will facilitate payment by referring to the <a class="text-[#1b75bb] underline" href="#">My Bids</a> section of your account.</p>
<p class="text-xs text-gray-500 leading-relaxed">
          Auctions will close on TUESDAY. Payment in full is due not later than six (6) full business days from the time and date of the close of the auction and must be made electronically via the payment methods are listed above.
        </p>
</section>
<!-- Additional Information Section -->
<section data-purpose="additional-info">
<h2 class="text-xl font-bold border-b pb-2 mb-4">Additional Information</h2>
<p class="text-xs text-gray-500 mb-2">First time bidding? Please review our <a class="text-[#1b75bb] underline" href="#">Terms and Conditions</a>.</p>
<p class="text-xs text-gray-500">For further assistance please review our <a class="text-[#1b75bb] underline" href="#">Frequently Asked Questions</a>.</p>
</section>
</div>
<!-- END: Detailed Sections -->
<!-- BEGIN: Similar Items Section -->
<section class="mt-20">
<h2 class="text-2xl font-bold mb-8">Similar items to view</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Repeatable Card Start -->
<div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100 group" data-purpose="item-card">
<div class="relative">
<img alt="Similar house" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmr0YizLsD7pRer8S1QnY6RR7M6r90WMr7EoA87GULFhb45X30K9uXbtpTqqyWUY9qmCNIxjeIVu8csWZclJXNUuFIcVZjOuZrga0wYHl8oX6yTKUizpFLrXx3a9WZNhBYpeJrMgT-zFfGVlWXSlHdPGtw35OIYEArArO7ESkrt-9tBPuswQS4As-WsldSrdeuVNWK1Kp283EgZ0lqFaC8Z-mfddC9WOrq3IvwGXg7IypKCSKz2Lr0gmmxcxTzkjjoABokXhUmhjM"/>
<button class="absolute top-2 right-2 bg-white/80 p-1.5 rounded-full hover:bg-white text-gray-600">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
</button>
<div class="absolute bottom-2 left-2 bg-red-600 text-white text-[10px] px-2 py-0.5 rounded font-bold">
              5 Days Left
            </div>
</div>
<div class="p-4">
<h4 class="font-bold text-sm mb-1 line-clamp-2">4 Bedroom Bungalow, own compound, all ensuite</h4>
<p class="text-[10px] text-gray-500 font-bold mb-2">Kitisuru, Nairobi, Kenya</p>
<div class="grid grid-cols-2 gap-1 text-[10px] mb-4">
<div><span class="text-gray-400 block uppercase">Start:</span> <span class="font-bold">3rd Oct, 2024</span></div>
<div><span class="text-gray-400 block uppercase">End:</span> <span class="font-bold">5th Oct, 2024</span></div>
</div>
<button class="w-full bg-[#333] text-white text-[10px] font-bold py-2 rounded flex items-center justify-center gap-1 hover:bg-black uppercase">
<svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M12 4v16m8-8H4"></path></svg> More Details
            </button>
</div>
</div>
<!-- Repeatable Card End -->
<!-- Card 2 -->
<div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100 group" data-purpose="item-card">
<div class="relative">
<img alt="Similar house" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtOI6-Flw0NIQSk2ZWdBKCQVGJA-EKKBEwYXC9fPjB6SdForiUDu2z9wbbG_YInUircP2siWSq6PLhd1_g5jFE8sEzpT5G82SY5YZm-53Hdf2XhfEKOAp40jbitRrEF22j7yxBC77-vL-xYLM9jg93u36sQlXobdkAzythTMBCMMULwEjZifW5MvT8yF-5M1II2TCojNMKjKFO1rZWf4AiSLykVE8buxdsxgxGHgmMcpRCarsTXUt-r5Zwhca0qiD2ht9gG7XjxjQ"/>
<button class="absolute top-2 right-2 bg-white/80 p-1.5 rounded-full hover:bg-white text-gray-600">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
</button>
<div class="absolute bottom-2 left-2 bg-red-600 text-white text-[10px] px-2 py-0.5 rounded font-bold">
              3 Days Left
            </div>
</div>
<div class="p-4">
<h4 class="font-bold text-sm mb-1 line-clamp-2">4 Bedroom Bungalow, own compound, all ensuite</h4>
<p class="text-[10px] text-gray-500 font-bold mb-2">Kitisuru, Nairobi, Kenya</p>
<div class="grid grid-cols-2 gap-1 text-[10px] mb-4">
<div><span class="text-gray-400 block uppercase">Start:</span> <span class="font-bold">3rd Oct, 2024</span></div>
<div><span class="text-gray-400 block uppercase">End:</span> <span class="font-bold">5th Oct, 2024</span></div>
</div>
<button class="w-full bg-[#333] text-white text-[10px] font-bold py-2 rounded flex items-center justify-center gap-1 hover:bg-black uppercase">
<svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M12 4v16m8-8H4"></path></svg> More Details
            </button>
</div>
</div>
<!-- Card 3 -->
<div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100 group" data-purpose="item-card">
<div class="relative">
<img alt="Similar house" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7gdCM_QfpJavV7rQGoqYRdhyv87ntrc8brhSuxRhMuShTRkaARXOuFQd8ceF2X33ZdpfZ02QI1RNgb_GQc7hUmyg7dnECWeyhjPCcvCAmlhow1OqGwEdCYyDrQy70BYbem91EufpFuxyB2zCMHt-3pn-ZiI0bD0o1K-3QC5eDK5Rt1XrACdDG4mxZK6nwwOv73jIlaG1-5A6OHZCBVz5Ut5WPh0qasUuS0sdORFumSCwehO-ESkB6X403wrYo4SLdrMAMvuWtMds"/>
<button class="absolute top-2 right-2 bg-white/80 p-1.5 rounded-full hover:bg-white text-gray-600">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
</button>
<div class="absolute bottom-2 left-2 bg-red-600 text-white text-[10px] px-2 py-0.5 rounded font-bold">
              3 Days Left
            </div>
</div>
<div class="p-4">
<h4 class="font-bold text-sm mb-1 line-clamp-2">4 Bedroom Bungalow, own compound, all ensuite</h4>
<p class="text-[10px] text-gray-500 font-bold mb-2">Kitisuru, Nairobi, Kenya</p>
<div class="grid grid-cols-2 gap-1 text-[10px] mb-4">
<div><span class="text-gray-400 block uppercase">Start:</span> <span class="font-bold">3rd Oct, 2024</span></div>
<div><span class="text-gray-400 block uppercase">End:</span> <span class="font-bold">5th Oct, 2024</span></div>
</div>
<button class="w-full bg-[#333] text-white text-[10px] font-bold py-2 rounded flex items-center justify-center gap-1 hover:bg-black uppercase">
<svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M12 4v16m8-8H4"></path></svg> More Details
            </button>
</div>
</div>
<!-- Card 4 -->
<div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100 group" data-purpose="item-card">
<div class="relative">
<img alt="Similar house" class="w-full h-48 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBmx-LmJaaJPz0w03yDHqOZo20YJFUJdTOcwFKRS7suW_82wWnVFYlL_wJJICcAcgczaAQcjVR_M2Z2d0Uz9-MeuJGiokWRp53YeNhH4pjMF9u__AI6lilMM8K65ruqVTC1mNSsRhgC9cmJeZfJO8UAfXcAbsphfT7VWijhee6qIauH63E-dgoM5PBA8QO0kSUl6ITmCy80uzPQyJB0Ss97K0G-U2Sjc5IAJyh8HLC-fLo9R7ni6mBoPSl1RLNR-2-swPxf0pJo3yo"/>
<button class="absolute top-2 right-2 bg-white/80 p-1.5 rounded-full hover:bg-white text-gray-600">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
</button>
<div class="absolute bottom-2 left-2 bg-red-600 text-white text-[10px] px-2 py-0.5 rounded font-bold">
              3 Days Left
            </div>
</div>
<div class="p-4">
<h4 class="font-bold text-sm mb-1 line-clamp-2">4 Bedroom Bungalow, own compound, all ensuite</h4>
<p class="text-[10px] text-gray-500 font-bold mb-2">Kitisuru, Nairobi, Kenya</p>
<div class="grid grid-cols-2 gap-1 text-[10px] mb-4">
<div><span class="text-gray-400 block uppercase">Start:</span> <span class="font-bold">3rd Oct, 2024</span></div>
<div><span class="text-gray-400 block uppercase">End:</span> <span class="font-bold">5th Oct, 2024</span></div>
</div>
<button class="w-full bg-[#333] text-white text-[10px] font-bold py-2 rounded flex items-center justify-center gap-1 hover:bg-black uppercase">
<svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M12 4v16m8-8H4"></path></svg> More Details
            </button>
</div>
</div>
</div>
</section>
<!-- END: Similar Items Section -->
</main>

@if ($showViewingModal)
<div class="fixed inset-0 z-[110] flex items-center justify-center bg-gray-900/50 p-4" role="presentation" wire:click.self="closeViewingModal">
  <section class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl" role="dialog" aria-modal="true" aria-labelledby="viewing-modal-title" wire:keydown.escape="closeViewingModal">
    <div class="mb-5 flex items-start justify-between gap-4">
      <div>
        <h2 id="viewing-modal-title" class="text-xl font-bold">Book a viewing</h2>
        <p class="mt-1 text-sm text-gray-500">{{ $listing->name ?: 'Selected listing' }}</p>
      </div>
      <button type="button" wire:click="closeViewingModal" aria-label="Close" class="rounded p-1 text-2xl leading-none text-gray-500 hover:bg-gray-100">&times;</button>
    </div>

    @if ($this->viewingDateRangeAvailable())
      <p class="mb-4 rounded border border-sky-200 bg-sky-50 px-3 py-2 text-sm text-sky-900">
        Available dates: <strong>{{ $listing->start_date->format('M j, Y') }} - {{ $listing->end_date->format('M j, Y') }}</strong>
      </p>

      <div class="mb-4 rounded border border-gray-200 p-3">
        <div class="mb-3 flex items-center justify-between">
          <button type="button" wire:click="previousCalendarMonth" @disabled(! $this->canGoToPreviousMonth()) aria-label="Previous month" class="rounded px-3 py-1 text-lg text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300">&lsaquo;</button>
          <h3 class="font-semibold">{{ $this->calendarMonth()->format('F Y') }}</h3>
          <button type="button" wire:click="nextCalendarMonth" @disabled(! $this->canGoToNextMonth()) aria-label="Next month" class="rounded px-3 py-1 text-lg text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:text-gray-300">&rsaquo;</button>
        </div>
        <div class="mb-1 grid grid-cols-7 text-center text-xs font-semibold text-gray-500">
          @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday)
            <span class="py-2">{{ $weekday }}</span>
          @endforeach
        </div>
        <div class="grid grid-cols-7 gap-1 text-center text-sm">
          @foreach ($this->calendarDays() as $calendarDay)
            @if ($calendarDay['available'])
              <button type="button" wire:click="selectViewingDate('{{ $calendarDay['date'] }}')" aria-pressed="{{ $viewingDate === $calendarDay['date'] ? 'true' : 'false' }}" class="aspect-square rounded-full font-semibold transition-colors {{ $viewingDate === $calendarDay['date'] ? 'bg-sky-700 text-white' : 'bg-sky-100 text-sky-900 ring-1 ring-sky-200 hover:bg-sky-200' }}">{{ $calendarDay['day'] }}</button>
            @else
              <span class="flex aspect-square items-center justify-center {{ $calendarDay['in_month'] ? 'text-gray-300' : 'text-gray-200' }}">{{ $calendarDay['day'] }}</span>
            @endif
          @endforeach
        </div>
      </div>

      @error('viewingDate')
        <p class="mb-3 text-sm text-red-600" role="alert">{{ $message }}</p>
      @enderror

      <button type="button" wire:click="confirmViewingDate" @disabled(! $viewingDate) class="w-full rounded bg-[#1b75bb] px-4 py-3 font-bold text-white hover:bg-[#155d95] disabled:cursor-not-allowed disabled:bg-gray-300">
        Confirm date
      </button>
    @else
      <p class="rounded border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
        Viewing dates have not been set for this listing yet.
      </p>
    @endif
  </section>
</div>
@endif

@if ($showViewingEmailModal)
<div class="fixed inset-0 z-[120] flex items-center justify-center bg-gray-900/50 p-4" role="presentation" wire:click.self="closeViewingEmailModal">
  <section class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl" role="dialog" aria-modal="true" aria-labelledby="viewing-email-title" wire:keydown.escape="closeViewingEmailModal">
    <div class="mb-5 flex items-start justify-between gap-4">
      <div>
        <h2 id="viewing-email-title" class="text-xl font-bold">Add viewing to your calendar</h2>
        <p class="mt-1 text-sm text-gray-600">{{ $listing->name ?: 'Selected listing' }}</p>
      </div>
      <button type="button" wire:click="closeViewingEmailModal" aria-label="Close" class="rounded p-1 text-2xl leading-none text-gray-500 hover:bg-gray-100">&times;</button>
    </div>
    <p class="mb-4 rounded border border-sky-200 bg-sky-50 px-3 py-2 text-sm text-sky-900">
      Viewing date: <strong>{{ \Carbon\Carbon::parse($viewingDate)->format('l, F j, Y') }}</strong>
    </p>
    <form wire:submit="scheduleViewing">
      <label for="viewing-email" class="mb-2 block text-sm font-semibold text-gray-700">Email address</label>
      <input id="viewing-email" type="email" wire:model="viewingEmail" autocomplete="email" required class="w-full rounded border border-gray-300 px-3 py-2 focus:border-sky-600 focus:ring-sky-600" placeholder="you@example.com" />
      @error('viewingEmail')
        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
      @enderror
      <p class="mt-3 text-sm text-gray-500">We’ll email you a calendar invitation for this all-day viewing.</p>
      <button type="submit" class="mt-5 w-full rounded bg-[#1b75bb] px-4 py-3 font-bold text-white hover:bg-[#155d95]">Schedule viewing</button>
    </form>
  </section>
</div>
@endif

</body>
<x-footer></x-footer>
</html>
</div>