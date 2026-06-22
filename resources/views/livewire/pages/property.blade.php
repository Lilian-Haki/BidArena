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
    h1, h2, h3 {
      color: #1a202c;
    }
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
<body class="bg-gray-50">
<!-- BEGIN: MainHeader -->
<header class="bg-white border-b sticky-header">
<div class="container-custom py-3 flex items-center justify-between">
<div class="flex items-center gap-8">
<!-- Logo -->
<div class="flex items-center gap-2" data-purpose="brand-logo">
<div class="bg-[#1b75bb] p-2 rounded text-white">
<svg class="w-6 h-6" fill="currentColor" viewbox="0 0 24 24"><path d="M12 2L1 12h3v9h6v-6h4v6h6v-9h3L12 2z"></path></svg>
</div>
<span class="font-bold text-xl text-[#1b75bb]">Bid Hub</span>
</div>
<!-- Search Bar -->
<div class="relative w-96">
<input class="w-full pl-10 pr-4 py-2 border rounded-md focus:ring-[#1b75bb] focus:border-[#1b75bb]" placeholder="Search items" type="text"/>
<svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
</div>
</div>
<div class="flex items-center gap-6 text-sm font-medium">
<a class="flex items-center gap-1 hover:text-[#1b75bb]" href="#"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg> Account</a>
<a class="hover:text-red-500" href="#">Log Out</a>
</div>
</div>
<!-- Navigation Menu -->
<nav class="border-t">
<div class="container-custom">
<ul class="flex gap-8 text-sm py-3 text-gray-600">
<li><a class="text-[#1b75bb] font-semibold border-b-2 border-[#1b75bb] pb-3" href="#">All</a></li>
<li><a class="hover:text-[#1b75bb]" href="#">Categories</a></li>
<li><a class="hover:text-[#1b75bb]" href="#">Location Search</a></li>
<li><a class="hover:text-[#1b75bb]" href="#">New Listing</a></li>
<li><a class="hover:text-[#1b75bb]" href="#">Online Auctions</a></li>
</ul>
</div>
</nav>
</header>
<!-- END: MainHeader -->
<main class="container-custom py-6">
<!-- BEGIN: Breadcrumbs -->
<nav class="text-xs text-[#1b75bb] mb-6 flex items-center gap-1">
<a class="hover:underline" href="#">Home</a>
<span>&gt;</span>
<a class="hover:underline" href="#">Trending Items</a>
<span>&gt;</span>
<span class="text-gray-500">HSE-123-0985</span>
</nav>
<!-- END: Breadcrumbs -->
<!-- BEGIN: Property Hero Section -->
<section class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
<!-- Image Gallery -->
<div data-purpose="gallery-container">
<div class="bg-gray-200 rounded-lg overflow-hidden mb-4 aspect-[4/3]">
<img alt="Main Property Image" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC11atCj-zjTiMnuxm0p6J-VeM87HChheVEWWo_ibKjKsqZrIkwZNw5vnxdRWpnidUXt77d5sbElq0DJIzcEfHeC7oOOLCx0VgxxHL5-Z70Zm9Jg0Bx046uO3U5xT0B6UON4G2Jbp1gcjDWmw3fhOWANBgBveKDBAYNT5uj5N5L3h7xgC7FAwZDajqlc8DlsYnN_8U26zY10uBaW127xOpcostNEzF-lNCvrwfKX3P1a16Osgu25MNicUyqMF4amU3It59_IfVK6Ro"/>
</div>
<div class="grid grid-cols-5 gap-2">
<img alt="thumb" class="rounded cursor-pointer border-2 border-[#1b75bb]" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYsnrRep4UariP2dRm0GBTl1OuY1uNaeaTRbEbSd8M64t-__D3dxgJRgyCM0Sf3nKBC-HKvZT5G9X_wpupe5mtjpKLCl9eNmUB2x7xlJMybJaVGYizV0PxYiN5w7yIY7O9ktiIOYct22RMw19nxrCRWMi0uldOTwqv4YkAGBQ2QFVm08Fy3oqNMwfBWXPg6WfHmVTbU4OuTJ0Jog6ZAevazzxeQTVEzvcLe7wvquSbSaw4s15WaEEd8JInFSFc0cKjq6ICnuEPGf8"/>
<img alt="thumb" class="rounded cursor-pointer hover:opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBglcyuRro0Z3mDKeAy72f3vjIdmjnTujgKikZaJGfEkJHVgUb23t7WJwSMPlvwmItzb7ZsNXflT1NxKlQtkZNf1uaj7yr2hKxNdWDqethXMC9JRs9QOUDJKQdMxvj1BUUmxaxVftRhFxQcL-gfQoKhKctgtOMMup6T5we6NCo7eCfsQl4rlLXPs-5CSeESHYPZL6lXlOoGX9WCCO4fU7zM5ojtP3Ywk7BfsrrQGC5O8dZsXpNyiGT3JhElpBdF_F1563xQbPHMI7M"/>
<img alt="thumb" class="rounded cursor-pointer hover:opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuASDR_Y0OV1DEOv7Eq7nvinXJts75GNF0Zea0NNNFVsdSyIDu39-Y8Fr9GLN3VPjFQAaSu4bCmHSCOKQBHnYfhCVHZsyr24JmtEMRnHPOmGnOJPdhMUJvF7TAqah9jVOR3ENbY1mxwUBrI1d_xSKSDsMk4swjaTHGGTRwIcy9qo7zNsv-IfH24w75AWcD9FAMHNcF85zLyktgfJlaP_qW5NVpXQO5fxN9XjfE1MleXmopMaEVmKuBC25-jdlJE3WTf35YYBER_K4Dw"/>
<img alt="thumb" class="rounded cursor-pointer hover:opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGO0BwBsNPDyCKGR7STRH0j_5993YSGroAt9esp0GbiViXfmYiaV4Oh3LtUGPLV4IwVdjWfq78-x-eCNAVUz-2A7s3BA_sfZ8OgMaa3Zz9Y4zGswEzQzHpkeD4su-8e0DloTkP5892xqtBhaLdLAuf7vUAx13TRyjJrgG56qgWT6iSg771TZSZubZB2fEgh5akdFVsiTBrRhoy4V6ngp1e4BvOi87k4EkL3UWKFaFzustq4YnwUN4qrXqquu3gycg96hFRxrg1s3k"/>
<img alt="thumb" class="rounded cursor-pointer hover:opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCn_DhcNUXdP8lSyjAidsWtzdqHjO3rGJwer9VhVGXWTbsPiwCkc27qux6wghy-2NzwXTP8h7j-N3lYdEhZ6ghNQtcRxFJYHScQuKdI6VCad8MYsiU9nubMrRxLePXHEWcudjU6K7WCVTtEcB4z--GOof1fy-9bkHejQDU4-rZXsDFjydIvdL3H3yhgXADW8ku1vdl1ZwD7pAbuYAxoiX-1BAILvFBXKSCROUiCp4998yycHSViUyw3QYoviUHV7c1gDIIJwZIU74k"/>
</div>
</div>
<!-- Property Info -->
<div class="flex flex-col">
<h1 class="text-3xl font-bold mb-4">3 Bedroom Bungalow: Fully furnished, all ensuite. (HSE-123-0985)</h1>
<div class="space-y-4 mb-8">
<div>
<span class="text-gray-500 block text-xs uppercase font-bold">Reserve Price</span>
<span class="text-2xl font-bold">Kes. 15M <span class="text-[#1b75bb] text-sm font-normal">($150k)</span></span>
</div>
<div class="grid grid-cols-2 gap-4 text-sm">
<div>
<span class="text-gray-500 block text-xs uppercase font-bold">Closes:</span>
<span class="text-red-600 font-semibold">8h 13m (Sep 05, 2024 02:15 PM EAT)</span>
</div>
<div>
<span class="text-gray-500 block text-xs uppercase font-bold">Viewing:</span>
<p>Monday - Thursday: 08h00 - 16h00 | Friday: 08h00 - 13h00</p>
</div>
</div>
<div>
<span class="text-gray-500 block text-xs uppercase font-bold">Location:</span>
<p>37 Peponi Rd, Westlands, Nairobi, Kenya.</p>
</div>
</div>
<button class="w-full bg-[#1b75bb] text-white py-4 rounded font-bold text-lg hover:bg-[#155d95] transition-colors">
          Book Viewing
        </button>
<!-- Document Download -->
<div class="mt-8 border-t pt-4">
<h3 class="font-bold text-lg mb-2">Property Documents</h3>
<div class="flex items-center justify-between p-3 bg-gray-100 rounded">
<span class="text-sm font-medium">Land Reg</span>
<a class="text-[#1b75bb] text-sm font-bold flex items-center gap-1" href="#">
<svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
              View
            </a>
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
<div class="grid grid-cols-2 gap-x-12 gap-y-2 mb-6 text-sm">
<div class="flex justify-between border-b py-2"><span class="text-gray-500">Asset ID</span> <span>HSE-123-0985</span></div>
<div class="flex justify-between border-b py-2"><span class="text-gray-500">Condition</span> <span>2 Years</span></div>
<div class="flex justify-between border-b py-2"><span class="text-gray-500">Auction ID</span> <span>BABY32</span></div>
</div>
<p class="text-gray-600 leading-relaxed text-sm">
          Friendly blind fate free earn gradual party cloth approve note pack compute summer every welcome grave steady committee sound roast please attend separation leaf face modest kiss corn which bring drink waste bright fine brass burst loyalty receiving conscience bend sit ten commerce railroad cowardice than attractive what hand title fighter we descend proof interest king sudden bit cloud baggage cloud loose finger lay efficient saddle hair dine fix sentence disgust court weave rank provide extension allowance flag left some bottom fence inside thorough importance coast hollow thirst attack apology no must represent friendship pear spade nowadays disgust shock department.
        </p>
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
<div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 text-sm">
<div class="grid grid-cols-2">
<span class="text-gray-500 font-bold">Seller:</span>
<span>James Kiashia</span>
</div>
<div class="grid grid-cols-2">
<span class="text-gray-500 font-bold">Item Location:</span>
<a class="text-[#1b75bb] underline" href="#">37 Peponi Rd, Westlands, Nairobi</a>
</div>
<div class="grid grid-cols-2">
<span class="text-gray-500 font-bold">Contact:</span>
<a class="text-[#1b75bb] underline" href="tel:+25471234567">+254 71234567</a>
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
<!-- BEGIN: Footer -->
<footer class="bg-[#1b75bb] text-white mt-20 pt-16 pb-8">
<div class="container-custom">
<div class="grid grid-cols-1 md:grid-cols-5 gap-12 mb-16">
<!-- Brand Info -->
<div class="md:col-span-1">
<div class="flex items-center gap-2 mb-6" data-purpose="footer-logo">
<div class="bg-white p-2 rounded text-[#1b75bb]">
<svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24"><path d="M12 2L1 12h3v9h6v-6h4v6h6v-9h3L12 2z"></path></svg>
</div>
<div>
<span class="block font-bold text-2xl uppercase leading-none">Agile</span>
<span class="text-sm">Bid Hub</span>
</div>
</div>
</div>
<!-- Contact Info -->
<div class="text-sm space-y-4">
<h4 class="font-bold mb-4 uppercase">Reach us</h4>
<div class="flex items-start gap-3">
<svg class="w-5 h-5 mt-0.5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
<span>+254 758 497 753</span>
</div>
<div class="flex items-start gap-3">
<svg class="w-5 h-5 mt-0.5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
<span>info@agilebidhub.com</span>
</div>
<div class="flex items-start gap-3">
<svg class="w-5 h-5 mt-0.5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
<span>P.O Box 28245-00100 GPO,<br/>Nairobi, Kenya.</span>
</div>
</div>
<!-- Links Columns -->
<div class="text-sm">
<h4 class="font-bold mb-6 uppercase">Company</h4>
<ul class="space-y-3">
<li><a class="hover:underline" href="#">About</a></li>
<li><a class="hover:underline" href="#">Contact</a></li>
<li><a class="hover:underline" href="#">Blogs</a></li>
</ul>
</div>
<div class="text-sm">
<h4 class="font-bold mb-6 uppercase">Legal</h4>
<ul class="space-y-3">
<li><a class="hover:underline" href="#">Privacy Policy</a></li>
<li><a class="hover:underline" href="#">Terms &amp; Services</a></li>
<li><a class="hover:underline" href="#">Terms of Use</a></li>
<li><a class="hover:underline" href="#">Refund Policy</a></li>
</ul>
</div>
<div class="text-sm">
<h4 class="font-bold mb-6 uppercase">Quick Links</h4>
<ul class="space-y-3">
<li><a class="hover:underline" href="#">Services</a></li>
<li><a class="hover:underline" href="#">Downloads</a></li>
<li><a class="hover:underline" href="#">Forum</a></li>
</ul>
</div>
</div>
<!-- Newsletter -->
<div class="border-t border-white/20 pt-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
<div class="max-w-md">
<h4 class="font-bold mb-2">Join Our Newsletter</h4>
<div class="flex gap-2">
<input class="flex-1 rounded bg-white/10 border-white/30 text-white placeholder-white/50 text-sm focus:bg-white focus:text-black" placeholder="Your email address" type="email"/>
<button class="bg-[#333] hover:bg-black px-6 py-2 rounded text-sm font-bold uppercase transition-colors">Subscribe</button>
</div>
<p class="text-[10px] mt-2 text-white/60">* We'll send you weekly updates for your better tool management.</p>
</div>
<p class="text-xs text-white/60">© 2024 Agile Bid Hub. All rights reserved.</p>
</div>
</div>
</footer>
<!-- END: Footer -->
</body></html>
</div>