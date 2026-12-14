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
<title>Property Detail - Place Bid | Agile Bid Hub</title>
<!-- BEGIN: Tailwind CDN -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- END: Tailwind CDN -->
<!-- BEGIN: Tailwind Configuration -->
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'bid-blue': '#1a79a5',
            'bid-dark': '#0f4c6a',
            'bid-light': '#f3f4f6',
            'bid-gray': '#6b7280',
          }
        }
      }
    }
  </script>
<!-- END: Tailwind Configuration -->
<style data-purpose="custom-layout">
    .modal-overlay {
      background-color: rgba(0, 0, 0, 0.7);
    }
    .main-image {
      aspect-ratio: 16 / 10;
      object-fit: cover;
    }
    .thumb-image {
      aspect-ratio: 1 / 1;
      object-fit: cover;
    }
  </style>
</head>
<x-subheader></x-subheader>
<x-header></x-header>

<body class="bg-gray-50 font-sans">
<!-- BEGIN: ContentArea -->
<main class="max-w-7xl mx-auto px-4 py-6">
<!-- Breadcrumbs -->
<nav class="text-xs text-gray-500 mb-6 flex gap-2">
<a class="hover:underline" href="#">Home</a> <span>&gt;</span>
<a class="hover:underline" href="#">Trending Items</a> <span>&gt;</span>
<span class="text-gray-700 font-medium">HSE-123-0985</span>
</nav>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
<!-- Property Visuals -->
<section>
<img alt="{{ $listing?->name ?: 'Property listing' }}" class="w-full main-image rounded-sm shadow-sm border border-gray-200" src="{{ $listing?->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80' }}"/>
<div class="grid grid-cols-4 gap-2 mt-2">
<img alt="{{ $listing?->name ?: 'Property listing' }}" class="w-full thumb-image border border-gray-200" src="{{ $listing?->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80' }}"/>
<img alt="{{ $listing?->name ?: 'Property listing' }}" class="w-full thumb-image border border-gray-200 opacity-70" src="{{ $listing?->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80' }}"/>
<img alt="{{ $listing?->name ?: 'Property listing' }}" class="w-full thumb-image border border-gray-200 opacity-70" src="{{ $listing?->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80' }}"/>
<img alt="{{ $listing?->name ?: 'Property listing' }}" class="w-full thumb-image border border-gray-200 opacity-70" src="{{ $listing?->image ?: 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80' }}"/>
</div>

<!-- Document Download -->
<div class="mt-8 border-t pt-4 mb-2">
<h3 class="font-bold text-lg mb-2 border-b">Property Documents</h3>
<div class="flex items-center justify-between p-3 border-b">
<span class="text-sm font-medium">Land Reg</span>
<span class="text-[#1b75bb] text-sm font-bold">{{ $listing->property_document ?: 'Not provided' }}</span>
</div>
</div>

</section>
<!-- Property Info & Bidding Details -->
<section>
<h1 class="text-2xl font-bold text-gray-800 leading-tight">
          {{ $listing?->name ?: '3 Bedroom Bungalow: Fully furnished, all ensuite.' }} ({{ $listing?->property_document ?: 'HSE-123-0985' }})
        </h1>
<div class="mt-4 space-y-2">
<div class="flex flex-col">
<span class="text-xs text-gray-500 font-semibold uppercase">Reserve Price</span>
<span class="text-xl font-bold text-gray-900 leading-none">{{ $listing?->reserve_price ?: 'Kes. 13M' }}</span>
</div>
<div class="bg-gray-50 p-3 rounded border border-gray-100">
<p class="text-xs font-semibold text-gray-600 uppercase mb-1">Closes:</p>
<p class="text-sm text-red-600 font-bold">{{ $listing?->end_date?->format('M d, Y') ?: 'To be announced' }}</p>
</div>
<div class="text-sm space-y-1">
<p><span class="font-bold">Viewing:</span> {{ $listing?->viewing_days ?: 'By appointment' }}</p>
<p><span class="font-bold">Location:</span> {{ $listing?->location ?: 'Nairobi, Kenya' }}</p>
</div>
<button type="button" wire:click="openBidModal" class="w-full bg-bid-blue hover:bg-bid-dark text-white font-bold py-3 px-4 rounded mt-4 transition-colors" id="place-bid-trigger">
            Place Bid
          </button>
@if ($bidConfirmation)
<p class="mt-3 text-sm font-semibold text-green-700" role="status">Bid amount entered: KES {{ $bidConfirmation }}</p>
@endif
<div class="grid grid-cols-2 gap-4 mt-6 text-xs border-t pt-4">
<div>
<p class="text-gray-500 uppercase">Views</p>
<p class="font-bold">20,535</p>
</div>
<div>
<p class="text-gray-500 uppercase">Watchers</p>
<p class="font-bold">25</p>
</div>
</div>
<div class="mt-4 space-y-3 text-xs">
<div class="flex justify-between border-b pb-2">
<span class="text-gray-500 uppercase">High Bidder</span>
<span class="font-bold">Al*****</span>
</div>
<div class="flex justify-between border-b pb-2">
<span class="text-gray-500 uppercase">Auctioneer</span>
<span class="font-bold">Goodwill Auctioneers</span>
</div>
<div class="flex justify-between border-b pb-2">
<span class="text-gray-500 uppercase">Auctioneer's Terms &amp; Conditions</span>
<a class="text-blue-500 font-bold underline" href="#">View</a>
</div>
<div class="flex justify-between">
<span class="text-gray-500 uppercase">Contact Information</span>
<span class="font-bold">(Office) +254 712345678</span>
</div>
</div>
</div>
</section>
</div>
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
<!-- Bid History -->
<section class="mt-12">
<h2 class="text-xl font-bold mb-4">Bid History</h2>
<p class="text-[10px] text-gray-500 mb-4 uppercase">Asset ID: TERRENO / Bids: 12</p>
<div class="overflow-x-auto">
<table class="w-full text-left text-sm border-collapse">
<thead class="bg-gray-100 text-[10px] uppercase text-gray-600">
<tr>
<th class="p-3 border">Bidder ID</th>
<th class="p-3 border">Bid Date &amp; Time</th>
<th class="p-3 border" colspan="2">Bid Amount</th>
</tr>
</thead>
<tbody>
<tr>
<td class="p-3 border font-medium">Al*****</td>
<td class="p-3 border">September 30, 2024 02:05 PM EAT</td>
<td class="p-3 border font-bold">Kes. 13, 755, 000</td>
<td class="p-3 border text-green-600 font-bold italic text-xs">High Bidder</td>
</tr>
<tr>
<td class="p-3 border font-medium">Ji*****</td>
<td class="p-3 border">September 30, 2024 01:10 PM EAT</td>
<td class="p-3 border font-bold text-gray-600">Kes. 13, 600, 000</td>
<td class="p-3 border"></td>
</tr>
<tr>
<td class="p-3 border font-medium">You</td>
<td class="p-3 border">September 29, 2024 02:30 PM EAT</td>
<td class="p-3 border font-bold text-gray-600">Kes. 13, 580, 000</td>
<td class="p-3 border"></td>
</tr>
<tr>
<td class="p-3 border font-medium">Al*****</td>
<td class="p-3 border">September 23, 2024 03:05 PM EAT</td>
<td class="p-3 border font-bold text-gray-600">Kes. 13, 525, 000</td>
<td class="p-3 border"></td>
</tr>
</tbody>
</table>
</div>
<div class="mt-2 text-right">
<button class="text-xs font-bold text-blue-500 hover:underline">Show More Bids</button>
</div>
</section>
<!-- Similar Items -->
<section class="mt-16">
<h2 class="text-2xl font-bold mb-6">Similar Items to view</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Card 1 -->
<div class="bg-white border rounded shadow-sm overflow-hidden flex flex-col h-full">
<div class="relative">
<img alt="Similar 1" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA1B6crsfYIbNWAO_wmZMcUfGm9a4CDRQDGpCyIGuxuUvz55OqSyDm9S3gk2HL0B0p0GNgMlYZ_VFX2VXxZ_l9RMJw0cHWXUVMc0EdAxfVN9WM7FBkDk0F4V-snacWCAfHIRbj0dmzU12kJh7dNUB9E53QhhWMz3aylIUzcz-nscFU0EOpUKY1PfUYY1NXH89-8ds8pl6bwcPHDoSrktN5B8ei7Bou9NhzgAUPLG2JYuBFXUl53G-J7ncA0Ni9ZNEhpKKg2Aes1XQ"/>
<div class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-bid-blue">
<svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
</div>
</div>
<div class="p-3 flex-1 flex flex-col">
<p class="text-[10px] text-red-600 font-bold mb-1">3 Days Left</p>
<h3 class="text-xs font-bold text-gray-800 mb-1 line-clamp-2">4 Bedroom Bungalow, own compound, all ensuite</h3>
<p class="text-[10px] text-gray-500 mb-2">Kilimani, Nairobi, Kenya</p>
<div class="mt-auto pt-2 border-t flex justify-between items-center">
<div>
<p class="text-[9px] text-gray-400 font-bold uppercase">Starts: 3rd Oct, 2024</p>
<p class="text-[9px] text-gray-400 font-bold uppercase">Ends: 5th Oct, 2024</p>
</div>
<button class="bg-gray-700 text-white p-1 rounded hover:bg-gray-800">
<svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
</button>
</div>
</div>
</div>
<!-- Card 2 (Repeated for layout) -->
<div class="bg-white border rounded shadow-sm overflow-hidden flex flex-col h-full">
<div class="relative">
<img alt="Similar 2" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA1B6crsfYIbNWAO_wmZMcUfGm9a4CDRQDGpCyIGuxuUvz55OqSyDm9S3gk2HL0B0p0GNgMlYZ_VFX2VXxZ_l9RMJw0cHWXUVMc0EdAxfVN9WM7FBkDk0F4V-snacWCAfHIRbj0dmzU12kJh7dNUB9E53QhhWMz3aylIUzcz-nscFU0EOpUKY1PfUYY1NXH89-8ds8pl6bwcPHDoSrktN5B8ei7Bou9NhzgAUPLG2JYuBFXUl53G-J7ncA0Ni9ZNEhpKKg2Aes1XQ"/>
<div class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-bid-blue">
<svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
</div>
</div>
<div class="p-3 flex-1 flex flex-col">
<p class="text-[10px] text-red-600 font-bold mb-1">3 Days Left</p>
<h3 class="text-xs font-bold text-gray-800 mb-1 line-clamp-2">Commercial Warehouse space</h3>
<p class="text-[10px] text-gray-500 mb-2">Industrial Area, Nairobi</p>
<div class="mt-auto pt-2 border-t flex justify-between items-center">
<div><p class="text-[9px] text-gray-400 font-bold">Ends: 5th Oct, 2024</p></div>
<button class="bg-gray-700 text-white p-1 rounded"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></button>
</div>
</div>
</div>
<!-- Placeholder Cards to fill row -->
<div class="hidden lg:flex bg-white border rounded shadow-sm overflow-hidden flex-col h-full opacity-60">
<div class="bg-gray-200 h-40"></div>
<div class="p-3 space-y-2">
<div class="h-2 bg-gray-200 w-1/4"></div>
<div class="h-3 bg-gray-200 w-full"></div>
<div class="h-3 bg-gray-200 w-2/3"></div>
</div>
</div>
<div class="hidden lg:flex bg-white border rounded shadow-sm overflow-hidden flex-col h-full opacity-60">
<div class="bg-gray-200 h-40"></div>
<div class="p-3 space-y-2">
<div class="h-2 bg-gray-200 w-1/4"></div>
<div class="h-3 bg-gray-200 w-full"></div>
<div class="h-3 bg-gray-200 w-2/3"></div>
</div>
</div>
</div>
</section>
</main>
<!-- END: ContentArea -->
<!-- BEGIN: BidModalOverlay -->
@if ($showBidModal)
<div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay p-4" role="presentation" wire:click.self="closeBidModal">
    <section class="bg-white w-full max-w-lg rounded-xl shadow-2xl overflow-hidden relative" data-purpose="bid-modal-container" role="dialog" aria-modal="true" aria-labelledby="bid-modal-title" wire:keydown.escape="closeBidModal">
        <button type="button" wire:click="closeBidModal" aria-label="Close" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
        </button>
        <form wire:submit="confirmBidAmount" class="p-10 text-center">
            <h2 id="bid-modal-title" class="text-2xl font-semibold text-gray-700 mb-8">Enter Bid Amount</h2>
            <div class="relative mb-4 group">
                <label class="absolute -top-2.5 left-6 bg-white px-2 text-xs font-bold text-bid-blue z-10" for="bid-amount">Amount (KES)</label>
                <input class="w-full h-14 px-6 text-xl font-medium border-2 border-bid-blue/30 rounded-lg focus:border-bid-blue focus:ring-0 text-center placeholder:text-gray-300" id="bid-amount" wire:model="bidAmount" min="0.01" step="0.01" placeholder="Enter amount" type="number" inputmode="decimal" required/>
            </div>
            @error('bidAmount')
                <p class="mb-4 text-sm text-red-600" role="alert">{{ $message }}</p>
            @enderror
            <button type="submit" class="w-full bg-bid-blue hover:bg-bid-dark text-white font-bold py-4 rounded-lg shadow-lg shadow-bid-blue/20 transition-all active:scale-[0.98]">
                Confirm Amount
            </button>
            <p class="mt-6 text-xs text-gray-400">Enter a positive amount. Confirming here does not submit or record a bid.</p>
        </form>
    </section>
</div>
@endif
<!-- END: BidModalOverlay -->
</body>
<x-footer></x-footer>
</html>
</div>