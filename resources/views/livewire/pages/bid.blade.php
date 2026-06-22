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
<body class="bg-gray-50 font-sans">
<!-- BEGIN: MainHeader -->
<header class="bg-white border-b border-gray-200 sticky top-0 z-40">
<div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
<!-- Logo and Search -->
<div class="flex items-center gap-8 flex-1">
<div class="flex items-center gap-2">
<div class="bg-bid-blue p-1 rounded">
<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
</div>
<span class="font-bold text-xl text-bid-blue">AGILE</span>
</div>
<div class="relative max-w-md w-full">
<input class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:ring-bid-blue focus:border-bid-blue" placeholder="Search items..." type="text"/>
<div class="absolute left-3 top-2.5 text-gray-400">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
</div>
</div>
</div>
<!-- User Actions -->
<div class="flex items-center gap-4 text-sm font-medium">
<div class="flex items-center gap-1">
<svg class="w-5 h-5 text-gray-600" fill="currentColor" viewbox="0 0 20 20"><path clip-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" fill-rule="evenodd"></path></svg>
</div>
<button class="text-gray-700 hover:text-bid-blue">Log Out</button>
</div>
</div>
<!-- Secondary Nav -->
<nav class="bg-white border-t border-gray-100">
<div class="max-w-7xl mx-auto px-4 py-2 flex gap-8 text-xs font-semibold text-gray-600 uppercase tracking-wider">
<a class="text-bid-blue border-b-2 border-bid-blue pb-1" href="#">All</a>
<a class="hover:text-bid-blue" href="#">Categories</a>
<a class="hover:text-bid-blue" href="#">Location Search</a>
<a class="hover:text-bid-blue" href="#">New Listing</a>
<a class="hover:text-bid-blue" href="#">Online Auctions</a>
</div>
</nav>
</header>
<!-- END: MainHeader -->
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
<img alt="Main Property Image" class="w-full main-image rounded-sm shadow-sm border border-gray-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA1B6crsfYIbNWAO_wmZMcUfGm9a4CDRQDGpCyIGuxuUvz55OqSyDm9S3gk2HL0B0p0GNgMlYZ_VFX2VXxZ_l9RMJw0cHWXUVMc0EdAxfVN9WM7FBkDk0F4V-snacWCAfHIRbj0dmzU12kJh7dNUB9E53QhhWMz3aylIUzcz-nscFU0EOpUKY1PfUYY1NXH89-8ds8pl6bwcPHDoSrktN5B8ei7Bou9NhzgAUPLG2JYuBFXUl53G-J7ncA0Ni9ZNEhpKKg2Aes1XQ"/>
<div class="grid grid-cols-4 gap-2 mt-2">
<img alt="Thumb 1" class="w-full thumb-image border border-gray-200" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA1B6crsfYIbNWAO_wmZMcUfGm9a4CDRQDGpCyIGuxuUvz55OqSyDm9S3gk2HL0B0p0GNgMlYZ_VFX2VXxZ_l9RMJw0cHWXUVMc0EdAxfVN9WM7FBkDk0F4V-snacWCAfHIRbj0dmzU12kJh7dNUB9E53QhhWMz3aylIUzcz-nscFU0EOpUKY1PfUYY1NXH89-8ds8pl6bwcPHDoSrktN5B8ei7Bou9NhzgAUPLG2JYuBFXUl53G-J7ncA0Ni9ZNEhpKKg2Aes1XQ"/>
<img alt="Thumb 2" class="w-full thumb-image border border-gray-200 opacity-70" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA1B6crsfYIbNWAO_wmZMcUfGm9a4CDRQDGpCyIGuxuUvz55OqSyDm9S3gk2HL0B0p0GNgMlYZ_VFX2VXxZ_l9RMJw0cHWXUVMc0EdAxfVN9WM7FBkDk0F4V-snacWCAfHIRbj0dmzU12kJh7dNUB9E53QhhWMz3aylIUzcz-nscFU0EOpUKY1PfUYY1NXH89-8ds8pl6bwcPHDoSrktN5B8ei7Bou9NhzgAUPLG2JYuBFXUl53G-J7ncA0Ni9ZNEhpKKg2Aes1XQ"/>
<img alt="Thumb 3" class="w-full thumb-image border border-gray-200 opacity-70" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA1B6crsfYIbNWAO_wmZMcUfGm9a4CDRQDGpCyIGuxuUvz55OqSyDm9S3gk2HL0B0p0GNgMlYZ_VFX2VXxZ_l9RMJw0cHWXUVMc0EdAxfVN9WM7FBkDk0F4V-snacWCAfHIRbj0dmzU12kJh7dNUB9E53QhhWMz3aylIUzcz-nscFU0EOpUKY1PfUYY1NXH89-8ds8pl6bwcPHDoSrktN5B8ei7Bou9NhzgAUPLG2JYuBFXUl53G-J7ncA0Ni9ZNEhpKKg2Aes1XQ"/>
<img alt="Thumb 4" class="w-full thumb-image border border-gray-200 opacity-70" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBA1B6crsfYIbNWAO_wmZMcUfGm9a4CDRQDGpCyIGuxuUvz55OqSyDm9S3gk2HL0B0p0GNgMlYZ_VFX2VXxZ_l9RMJw0cHWXUVMc0EdAxfVN9WM7FBkDk0F4V-snacWCAfHIRbj0dmzU12kJh7dNUB9E53QhhWMz3aylIUzcz-nscFU0EOpUKY1PfUYY1NXH89-8ds8pl6bwcPHDoSrktN5B8ei7Bou9NhzgAUPLG2JYuBFXUl53G-J7ncA0Ni9ZNEhpKKg2Aes1XQ"/>
</div>
<div class="mt-8 border-t pt-4">
<h3 class="text-lg font-bold mb-2">Property Documents</h3>
<div class="flex justify-between items-center text-sm text-gray-600">
<span>Land Map</span>
<a class="text-bid-blue flex items-center gap-1" href="#"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path clip-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" fill-rule="evenodd"></path></svg> View</a>
</div>
</div>
</section>
<!-- Property Info & Bidding Details -->
<section>
<h1 class="text-2xl font-bold text-gray-800 leading-tight">
          3 Bedroom Bungalow: Fully furnished, all ensuite. (HSE-123-0985)
        </h1>
<div class="mt-4 space-y-2">
<div class="flex flex-col">
<span class="text-xs text-gray-500 font-semibold uppercase">Reserve Price</span>
<span class="text-xl font-bold text-gray-900 leading-none">Kes. 13M <span class="text-sm font-normal text-blue-500 ml-2">USD 130,000</span></span>
</div>
<div class="bg-gray-50 p-3 rounded border border-gray-100">
<p class="text-xs font-semibold text-gray-600 uppercase mb-1">Closes:</p>
<p class="text-sm text-red-600 font-bold">1d 12h (Sep 24, 2024 03:10 PM EAT)</p>
</div>
<div class="text-sm space-y-1">
<p><span class="font-bold">Viewing:</span> Monday - Thursday: 09h00 - 16h00 | Friday: 09h00 - 12h00</p>
<p><span class="font-bold">Location:</span> 22 Pepper Rd, Westlands, Nairobi, Kenya.</p>
</div>
<button class="w-full bg-bid-blue hover:bg-bid-dark text-white font-bold py-3 px-4 rounded mt-4 transition-colors" id="place-bid-trigger">
            Place Bid
          </button>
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
<!-- Description & Details -->
<section class="mt-12 bg-white p-6 border rounded-sm shadow-sm">
<h2 class="text-xl font-bold mb-4">Description</h2>
<div class="grid grid-cols-2 gap-x-12 gap-y-2 text-sm mb-6 max-w-2xl">
<span class="text-gray-500 uppercase font-semibold text-[10px]">Asset ID</span>
<span class="font-medium">HSE-123-0985</span>
<span class="text-gray-500 uppercase font-semibold text-[10px]">Condition</span>
<span class="font-medium">7 Years</span>
<span class="text-gray-500 uppercase font-semibold text-[10px]">Auction ID</span>
<span class="font-medium">210214</span>
</div>
<p class="text-sm text-gray-700 leading-relaxed">
        Friendly blind hide fact dark gradual party cloth approve next park composite summer early welcome grave steady committee sound next please animal expansion land face ranked bias seen editor bang drink smoke bright line blues burnt loyalty morning conscience bend air ion commerce railroad cowardice than attractive what bond this frighten we dreamed proof internal long sudden bit about luggage sized lower finger lay allowed visible bear also fix sentence shaped court move mark provide exercise allowance flag left some bottom fence inside through importance coast hollow thirst attack apology so stand exponent friendship year spade nowadays disgust shock department.
      </p>
<div class="mt-6 flex gap-4 text-xs font-semibold text-gray-600">
<button class="flex items-center gap-1 hover:text-bid-blue"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg> Print</button>
<button class="flex items-center gap-1 hover:text-bid-blue"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg> Share</button>
</div>
</section>
<!-- Q&A and Seller Info -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
<section class="bg-white p-6 border rounded-sm">
<h2 class="text-xl font-bold mb-2">Q &amp; A</h2>
<p class="text-xs text-gray-500 mb-4">Have a question or looking to schedule an appointment?</p>
<button class="text-xs font-bold border border-bid-blue text-bid-blue px-4 py-2 rounded hover:bg-bid-light transition-colors">Ask your question</button>
</section>
<section class="bg-white p-6 border rounded-sm">
<h2 class="text-xl font-bold mb-4">Seller Information</h2>
<div class="space-y-3 text-sm">
<div class="flex justify-between">
<span class="text-gray-500 uppercase text-[10px] font-bold">Seller</span>
<span class="font-medium">James Kimotho</span>
</div>
<div class="flex justify-between">
<span class="text-gray-500 uppercase text-[10px] font-bold">Main Location</span>
<a class="text-blue-500 hover:underline" href="#">Off Pepper Rd, Westlands, Nairobi</a>
</div>
<div class="flex justify-between">
<span class="text-gray-500 uppercase text-[10px] font-bold">Contact</span>
<a class="text-blue-500 hover:underline" href="tel:+25471234567">+254 71234567</a>
</div>
</div>
</section>
</div>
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
<!-- BEGIN: MainFooter -->
<footer class="bg-bid-dark text-white mt-16 pt-12 pb-6">
<div class="max-w-7xl mx-auto px-4">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">
<!-- Brand -->
<div class="lg:col-span-2">
<div class="flex items-center gap-2 mb-6">
<div class="bg-white p-1.5 rounded">
<svg class="w-8 h-8 text-bid-dark" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
</div>
<span class="font-bold text-3xl tracking-tight">AGILE <span class="font-light text-xl">Bid Hub</span></span>
</div>
<div class="space-y-4 text-sm text-gray-300">
<div class="flex items-center gap-3">
<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
<span>+254 758 497 753</span>
</div>
<div class="flex items-center gap-3">
<svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
<span>info@agilebidhub.com</span>
</div>
<div class="flex items-start gap-3">
<svg class="w-5 h-5 text-gray-400 mt-1" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
<span>P.O Box 26345-00100 GPO,<br/>Nairobi, Kenya.</span>
</div>
</div>
</div>
<!-- Links -->
<div class="space-y-4">
<h4 class="font-bold uppercase tracking-wider text-xs">Company</h4>
<ul class="text-sm space-y-2 text-gray-400">
<li><a class="hover:text-white" href="#">About</a></li>
<li><a class="hover:text-white" href="#">Contact</a></li>
<li><a class="hover:text-white" href="#">Blogs</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-bold uppercase tracking-wider text-xs">Legal</h4>
<ul class="text-sm space-y-2 text-gray-400">
<li><a class="hover:text-white" href="#">Privacy Policy</a></li>
<li><a class="hover:text-white" href="#">Terms &amp; Services</a></li>
<li><a class="hover:text-white" href="#">Terms of Use</a></li>
<li><a class="hover:text-white" href="#">Refund Policy</a></li>
</ul>
</div>
<!-- Newsletter -->
<div class="space-y-4">
<h4 class="font-bold uppercase tracking-wider text-xs">Join Our Newsletter</h4>
<div class="flex">
<input class="bg-bid-dark/50 border border-gray-600 px-3 py-2 text-sm rounded-l focus:ring-1 focus:ring-bid-blue w-full" placeholder="Your email address" type="email"/>
<button class="bg-bid-blue text-white px-4 py-2 text-xs font-bold rounded-r">Subscribe</button>
</div>
<p class="text-[10px] text-gray-400 italic">* We'll send you weekly updates for your better bid management.</p>
</div>
</div>
<div class="pt-8 border-t border-gray-800 text-center text-xs text-gray-500">
        © 2024 Agile Bid Hub. All Rights Reserved.
      </div>
</div>
</footer>
<!-- END: MainFooter -->
<!-- BEGIN: BidModalOverlay -->
<!-- Set to visible by default as requested to show the bidding interaction -->
<div class="fixed inset-0 z-50 flex items-center justify-center modal-overlay p-4" id="bid-modal">
<div class="bg-white w-full max-w-lg rounded-xl shadow-2xl overflow-hidden relative" data-purpose="bid-modal-container">
<!-- Modal Close -->
<button class="absolute top-4 right-4 text-gray-400 hover:text-gray-600" id="close-modal">
<svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
</button>
<div class="p-10 text-center">
<h2 class="text-2xl font-semibold text-gray-700 mb-8">Enter Bid Amount</h2>
<!-- Bid Input Form -->
<div class="relative mb-8 group">
<label class="absolute -top-2.5 left-6 bg-white px-2 text-xs font-bold text-bid-blue z-10" for="bid-amount">Amount</label>
<input class="w-full h-14 px-6 text-xl font-medium border-2 border-bid-blue/30 rounded-lg focus:border-bid-blue focus:ring-0 text-center placeholder:text-gray-300" id="bid-amount" placeholder="Enter Amount" type="text"/>
</div>
<button class="w-full bg-bid-blue hover:bg-bid-dark text-white font-bold py-4 rounded-lg shadow-lg shadow-bid-blue/20 transition-all active:scale-[0.98]">
          Place Bid
        </button>
<p class="mt-6 text-xs text-gray-400">By clicking "Place Bid", you agree to the terms of service and auction conditions.</p>
</div>
</div>
</div>
<!-- END: BidModalOverlay -->
<script data-purpose="modal-functionality">
    const modal = document.getElementById('bid-modal');
    const openBtn = document.getElementById('place-bid-trigger');
    const closeBtn = document.getElementById('close-modal');

    // Show modal
    openBtn.addEventListener('click', () => {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    });

    // Hide modal
    closeBtn.addEventListener('click', () => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    });

    // Close on outside click
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }
    });
  </script>
</body></html>
</div>