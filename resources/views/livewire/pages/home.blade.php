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
<title>Agile Bid Hub - User Home</title>
<!-- Tailwind CSS CDN with Plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style data-purpose="custom-typography">
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    body { font-family: 'Inter', sans-serif; }
  </style>
<style data-purpose="custom-layouts">
    .hero-gradient {
      background: linear-gradient(90deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.2) 100%);
    }
    .banner-agile-blue {
      background-color: #0089BA;
    }
    .text-agile-blue {
      color: #0089BA;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800">
<!-- BEGIN: Top Navigation Bar -->
<!-- <nav class="bg-white border-b border-gray-200" data-purpose="main-nav">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"> -->
<!-- Upper Nav Links -->
<!-- <div class="flex justify-end space-x-4 py-2 text-xs font-medium text-gray-500 border-b border-gray-100">
<a class="hover:text-blue-600" href="#">Online Auctions</a>
<a class="hover:text-blue-600" href="#">Live Auctions</a>
<a class="hover:text-blue-600" href="#">Tenders</a>
<a class="hover:text-blue-600" href="#">Contact Us</a>
</div> -->
<!-- Main Nav Area -->
<!-- <div class="flex items-center justify-between h-16">
<div class="flex items-center flex-1">
<div class="flex-shrink-0 flex items-center gap-2"> -->
<!-- Agile Bid Hub Logo Placeholder -->
<!-- <div class="w-10 h-10 bg-blue-500 rounded flex items-center justify-center text-white font-bold">A</div>
<span class="text-blue-900 font-bold text-lg leading-tight">AGILE<br/><span class="text-xs font-normal">Bid Hub</span></span>
</div>
<div class="ml-10 flex-1 max-w-xl">
<div class="relative">
<input class="w-full border border-gray-300 rounded-md py-2 pl-4 pr-10 focus:ring-blue-500 focus:border-blue-500" placeholder="Search items..." type="text"/>
<button class="absolute right-3 top-2.5 text-gray-400">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
</div>
</div>
<div class="flex items-center space-x-4">
<div class="flex items-center text-gray-600 text-sm cursor-pointer">
<svg class="h-6 w-6 mr-1" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
<span>Log In/Register</span>
</div>
</div>
</div>
</div>
</nav> -->
<!-- END: Top Navigation Bar -->
<!-- BEGIN: Categories Sub-Nav -->
<div class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-10">
<div class="max-w-7xl mx-auto px-4 overflow-x-auto">
<div class="flex space-x-8 py-3 text-xs font-semibold whitespace-nowrap">
<a class="text-blue-600 border-b-2 border-blue-600 pb-1" href="#">All</a>
<a class="text-gray-500 hover:text-blue-600" href="#">Categories</a>
<a class="text-gray-500 hover:text-blue-600" href="#">Location Search</a>
<a class="text-gray-500 hover:text-blue-600" href="#">New Listing</a>
<a class="text-gray-500 hover:text-blue-600" href="#">Closing Today</a>
</div>
</div>
</div>
<!-- END: Categories Sub-Nav -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-12">
<!-- BEGIN: Hero Slider Banner -->
<section data-purpose="hero-carousel" id="hero">
<div class="relative rounded-xl overflow-hidden h-64 md:h-[400px] shadow-lg">
<img alt="Hero Apartment" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC-kiRMLOeZr-vudX5-g8DQbdCz6B0aEE4lUYNzt8wq6bGx06raVRTHsu468T64PNy91vh_-p-Y4BcjqMynPozpUU2ZpVvjRZqcVUZu1sKUU4MMtdng-KP3vIU7haw2xZilLT-GIMPpd3VPKJFTwTLan0nxDFKFxnwRq_N_rtRBtJDm1L5qp7gtxntKkQE1Ywxz-hXZFaYLscLV3J1r2wXItZP9_XISwKye8MLNFwAZLLUqeNbLLrmA-Y9CVu8MX5K4M82j6Xot-Mg"/>
<div class="absolute inset-0 hero-gradient flex items-center px-8 md:px-16">
<div class="text-white max-w-lg">
<h1 class="text-2xl md:text-4xl font-bold mb-2">3 BEDROOM APARTMENT - KAHAWA WEST (HSE-B34-0045)</h1>
<p class="text-lg md:text-xl font-medium mb-6">08 OCT, 2024 AT 3.45PM</p>
<button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md flex items-center gap-2 font-semibold text-sm transition shadow-lg">
<svg class="h-4 w-4" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
              VIEW MORE DETAILS
            </button>
</div>
</div>
<!-- Pagination Dots -->
<div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-2">
<span class="w-3 h-3 rounded-full bg-white opacity-50 cursor-pointer"></span>
<span class="w-3 h-3 rounded-full bg-white cursor-pointer"></span>
<span class="w-3 h-3 rounded-full bg-white opacity-50 cursor-pointer"></span>
<span class="w-3 h-3 rounded-full bg-white opacity-50 cursor-pointer"></span>
</div>
</div>
</section>
<!-- END: Hero Slider Banner -->
<!-- BEGIN: Trending Items Section -->
<section data-purpose="property-grid">
<div class="flex justify-between items-end mb-6">
<h2 class="text-2xl font-bold text-gray-900 border-l-4 border-blue-600 pl-3">Trending Items</h2>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
<!-- Property Card Component 1 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcQpiCR2t4OB_FmmgAOg4HafGYcvVF8avNHXPVLQdo5eklhCbRSYy_mge-25UHJI7qbJGSZdvHTLj5Um2u8pWk9uVAuF0-BJpbIjXINDXpuW2G9uBBly9WBu0z7ACxeVoCWFnx2beyKs1bMPRD52OKGgGDCiHHRACFQW_47JwGp3DCxZ-9tPBS_Y-u95tTvF40ubHR1ZvNoC6tLkmR67fZOOBnFQnZlqHx0SzAEzllzCOldUi44C27D1osTzk4XeyIFOW7m3vY59U"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-red-500 hover:bg-white">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-red-600 mb-1">3 Days Left</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">3 Bedroom Bungalow, own compound, all ensuite.</h3>
<p class="text-[10px] text-gray-500 mt-1">Kihara, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 3rd Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 5th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDYtw7NjiST3B195G9SKyr_PoWKGb1B8ooqYXPMuiRCAeYcrBufVoCJogLtHhDRwAq4t5l28YOvVeUExceI1vqE7QYq68q820hl6MXudiny_zcsXRHh9IpRueRhvUlFiQs_UBuejoOQ897FnbZr1hj7kxvu4x1GeuldBqWJ7bU_L1Rd_C-l3ZDFhZ0iTze6WsLxPTyAriQezMrLQFU2JyDl8xfNTpCsjYH0CiE129zgUpC6MYi5zeB1V6vIo_VP19dfYE7oBqlWQ10"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-red-500 hover:bg-white">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-red-600 mb-1">2 Days Left</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">2 Bedroom Apartment, fully furnished, guest wing</h3>
<p class="text-[10px] text-gray-500 mt-1">Thika Road, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 2nd Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 4th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDPB4EbjSY9SDYy3BrUgm_1VbAKzWwZzQnvuBA4raXX5sspbfb4qjn60D9d4DO5gK0YxQS4KQSZmV2nuizKY2z2ef97k2XI72ZD9biIj1EQ1JObK9ZWK-r2u7Bsr3C5EC_i6oiXR0CvD96ZgFmrOtmbm7bx8n8Qyb6gQMRezsxEcvqI4iefIWuBLWOXAkPKBqReZkf022PIXIOzOdmM-R3gOJKeiPT07LqyuBXdlsd_yZ2pwOlB1YnfI503jUB_g9rUONIG1UIEAhU"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-red-500 hover:bg-white">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-red-600 mb-1">Ending Soon</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">2014 Lexus IS 250, clean title, imported</h3>
<p class="text-[10px] text-gray-500 mt-1">Karen, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 1st Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 3rd Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
<!-- Card 4 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDBF11vQ6NYNsTInCNQ7pJBfLyNMKi2bjAfZ4zIjbmb4zjpObrgaX5_R_FefVT7JkSN-ScOmUyhUO9AnRoc9S0ffg0PGLWuQGMR_hA9CZaANH2zqd8iGfhieks_xWjbHgxh3BBUnqm9yc3oJ2RtoeLPWpso2SmScSr8G3bXZawbC2ItUeig-RXzZ9Xar1bu1UdcOtOqQk0BJelgPU1LP_rJg9B0Wo6yaJaeTZx7Ojtapkmh4Vkej9gBBlkyauqydmnxlNA9MwpBZP4"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-red-500 hover:bg-white">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-red-600 mb-1">5 Days Left</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">4 Bedroom Townhouse, gated community</h3>
<p class="text-[10px] text-gray-500 mt-1">Kilimani, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 5th Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 10th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
</div>
</section>
<!-- END: Trending Items Section -->
<!-- BEGIN: Promotional Banner 1 -->
<section data-purpose="promo-banner">
<div class="banner-agile-blue rounded-xl p-8 flex items-center justify-between text-white shadow-lg overflow-hidden relative">
<div class="flex-1 space-y-4">
<div class="flex items-center gap-2 mb-2">
<div class="w-12 h-12 bg-white/20 rounded flex items-center justify-center font-bold text-xl">A</div>
<span class="text-lg font-bold leading-none">AGILE<br/><span class="text-[10px] font-normal opacity-80 uppercase tracking-widest">Bid Hub</span></span>
</div>
<h2 class="text-3xl font-extrabold leading-tight">Own your<br/>dream home<br/>today!</h2>
<p class="text-sm opacity-90 max-w-xs">Great deals for your money. Reliable and transparent bidding system.</p>
<button class="bg-white text-blue-600 px-6 py-2 rounded-full font-bold text-sm shadow-md hover:bg-gray-100 transition">Register Now</button>
</div>
<div class="hidden md:block flex-shrink-0 relative z-10">
<!-- House Illustration Placeholder -->
<img alt="Dream House" class="rounded-lg shadow-xl -mb-16 -mr-4 transform rotate-2" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDc8DYO0EPk6J2YXvOQ-23VN7h2ADGwkbh4UTkuiu1pYHnY2Jtfok_xa5Lcwjm99YUB2TKBXK8cI2_hl4YNVngOJl1tOPT1hoRfCPVeyQiggRAa7mG3LU4muXkSFg3gU1DA9EMJfbadiFXz3VckTwsfhpWpMubygkwFNVspAsqr7HJFbnaIQkISOxl7xm7MZjs7645H96zYOFLJl_Dbj01in9UPKiOADf8pN3zymSlNfKlrXTjSb7IArj5v6N-KjOZL0yY4iGu1nuo"/>
</div>
<!-- Decorative subtle bg element -->
<div class="absolute right-0 top-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
</div>
</section>
<!-- END: Promotional Banner 1 -->
<!-- BEGIN: Upcoming Auctions Section -->
<section data-purpose="upcoming-grid">
<div class="flex justify-between items-end mb-6">
<h2 class="text-2xl font-bold text-gray-900 border-l-4 border-blue-600 pl-3">Upcoming Auctions</h2>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
<!-- Reusing Property Card Component with subtle changes -->
<!-- Card 1 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDk2R5MueRgX4_ZT_R51upSbjxuCCC0uc8ZTu7gom6xHMnNZwqRKqwG7wqlgBy_-O_sdjTtIXQNO9wW817b1ILtl5FciiGr0zIa9IvuUeT1McMetklvbvyDn-ZNgL1XV3UaGJX6Z6BDArbgwpzlF9xyexyXtmD3XklL25Hj3gnUAyj1I4vL2ifY4xYKgYMnzfTFturL2i37_AOfTaP600YnqoIXNrggABKmdo-aLfbcKXqGD19Nlg0XVPdhC5FT-L75uLtu4wRgsNg"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-gray-400 hover:text-red-500">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-blue-600 mb-1">Starts Soon</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">4 Bedroom Bungalow, own compound, all ensuite.</h3>
<p class="text-[10px] text-gray-500 mt-1">Kihara, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 12th Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 15th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBu9F5tBsZrygo8rR7CBMXA1ArWcqNRkV6ILfNV9cN3ftppNRptN9JoJ0E1FxvX3SYzqRviPVHZxVWpVbm8BTL9CgIb7b9NeTJEz_oEIurn2nI_CZLPcIxp7mXNg1llWynkA2iF1EcEBd_d8CHoDCLoJQB72vfEhrob2KQ0gbTu-DdeUfxgP-Am_Eh3jcrUQNWMUT5CdflDZjF_pBXHzyVqj5kl8sK63Q-cidMvVatCLfaEJs8Wr8vdS4A6NOScRxDGIeJMol9DFPg"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-gray-400 hover:text-red-500">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-blue-600 mb-1">Starts Soon</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">Empty Plot 1/4 Acre, Serviced</h3>
<p class="text-[10px] text-gray-500 mt-1">Syokimau, Machakos, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 13th Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 16th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzRbPkJjD_qew3viWq86yB9koeUeyQ12K3g9_Qi3ZWeQfocLowOtnr6VAUtguLm0UxZQynNT92m0MCOKU8VZeyXlsr7fyc53F9tDjJJNyHfPK30YsbeRtOEhilJKB8YmrnB5dLc7Tfl2B3RfUgAP1J5xt6O1l_AGvzsLHHzkLUun8VzZxrdZvKNT5-ivn_cubWihWjRMjQBQV941RFkTglxZdAyCb9UsjrCJNK9d19JrmpONxlMhlPJr7cNTxw6NaEc5kxoOTFZEk"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-gray-400 hover:text-red-500">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-blue-600 mb-1">Starts Soon</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">Office Furniture Set, Executive</h3>
<p class="text-[10px] text-gray-500 mt-1">Mombasa Road, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 14th Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 17th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
<!-- Card 4 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBABnB6H9fFbgtgn0o2KkVlLbx87y0Fs6YtTgS9hWaTptJ8y0fKhOmQ37-Yvoy20ynRIxbgpgZuUWfA2kjF-dp0wiy44bGt9qdYRgpY5-29ww9MLKGXDV2VsOvxrDqDA-PUxZ2I9hCfPVp-ujCmpFZDbyY1ikridkbqXI3vQzcczxCB9IdhzaKOaKezryfWoobx2AfaluGqWif11PPiyRDcJepSTU38jCbe_KzgiLvFtsF5t010U-Icz9vdpyV2YXZgtHYvhf-AFSg"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full text-gray-400 hover:text-red-500">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-blue-600 mb-1">Starts Soon</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">4 Bedroom Bungalow, own compound, all ensuite.</h3>
<p class="text-[10px] text-gray-500 mt-1">Kihara, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 15th Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 18th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
</div>
</section>
<!-- END: Upcoming Auctions Section -->
<!-- BEGIN: Promotional Banner 2 (Live Auction) -->
<section data-purpose="promo-banner-2">
<div class="banner-agile-blue rounded-xl p-8 flex items-center justify-between text-white shadow-lg overflow-hidden relative">
<!-- Reversing layout or content slightly -->
<div class="flex-1 space-y-4">
<div class="flex items-center gap-2 mb-2">
<div class="w-12 h-12 bg-white/20 rounded flex items-center justify-center font-bold text-xl">A</div>
<span class="text-lg font-bold leading-none">AGILE<br/><span class="text-[10px] font-normal opacity-80 uppercase tracking-widest">Bid Hub</span></span>
</div>
<h2 class="text-3xl font-extrabold leading-tight">Bid online<br/>with<br/>live Auction</h2>
<p class="text-sm opacity-90 max-w-xs">Participate in real-time bidding from the comfort of your home.</p>
<button class="bg-white text-blue-600 px-6 py-2 rounded-full font-bold text-sm shadow-md hover:bg-gray-100 transition">Register Now</button>
</div>
<div class="hidden md:block flex-shrink-0 relative z-10">
<img alt="Live Bidding" class="rounded-lg shadow-xl -mb-16 -mr-4 transform -rotate-2" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDJzQa3LdEk3AwkS1e0jB4_1s6NWRS4rvvrog57HbgqTH5EHXFrOx9O9IJNESPckMnwUUJbLvl1RVB6mw45xYkFvmGs2WeF_gDI0nnfhybO34v9iSofLQ8r-QUq1tBFHN-m-SZSh1netaC1heMcUHPoCUPOZe8QAkvYuUC30bonJ2pMo4orGrcHuX8gEvYC03puWPgqywbAjqGcNsK3K8c0Qnrigr6uuD-OkRsBrsi2oQYytAmHnt2qB_AG4ypkdklySuTKpFB1Sus"/>
</div>
<div class="absolute left-0 bottom-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/4"></div>
</div>
</section>
<!-- END: Promotional Banner 2 -->
<!-- BEGIN: Saved for Later Section -->
<section class="pb-12" data-purpose="saved-items-grid">
<div class="flex justify-between items-end mb-6">
<h2 class="text-2xl font-bold text-gray-900 border-l-4 border-blue-600 pl-3">Saved for later</h2>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
<!-- Card 1 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWBWEN0Eyt87aPq0R-AIKzObzex84NTOIUVFGeKGfhYjT0y5-7QxdU6tcmT8Xt9VanivYuqtpyygrTojoXE10BZT-IgWt1sK8vpBYvvlwB0sM90fMPd6FQQMCquMxDdxovANqYIiG49QVLcstbu5_IHU_XDvcru2hbr40uafUlRlDtsuGmowlF6uIO2GnOyzFJllRtKbNW1ld7nlFo_PjmIqihMz5_ZVdK85pGg8WEc6YXamb_8A8vX366RkTHPcquyLRq20KwdZQ"/>
<button class="absolute top-2 right-2 p-1.5 bg-blue-600 rounded-full text-white">
<svg class="h-5 w-5" fill="currentColor" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-red-600 mb-1">9 Days Left</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">4 Bedroom Bungalow, own compound, all ensuite.</h3>
<p class="text-[10px] text-gray-500 mt-1">Kihara, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 1st Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 15th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuADgpBIt3UJ6d8L858Ibu3p15okEelKMwbx1Ni_4Um-oKxWM_mve9PiUobUbG7pdwvr2s7Ni2PnSiTBfonfAOrB9ERaMUDgZRT5VJ8VR9-yDOdhvcyI10NNjmT-Q0v8lGwInm0hpz0gSiur0b6oFUBxgjyFOXDa3iQ7OE5FiqEONoGfq3rz1J50gP_-2TPXusyP8c9otnG6GwShSA-Bm5nxInYp7eFEmv0cnH0iOWcuAZQ6H2Nlxe89LzhU90voBtdJ-S0mMyqBoVs"/>
<button class="absolute top-2 right-2 p-1.5 bg-blue-600 rounded-full text-white">
<svg class="h-5 w-5" fill="currentColor" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-red-600 mb-1">2 Days Left</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">2019 Toyota Land Cruiser, V8</h3>
<p class="text-[10px] text-gray-500 mt-1">Lavington, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 5th Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 7th Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlr4ys8WJ9OoKY2bnWLWRPaf8L0nqCBPelh00ia8M5_12n0AY2-Z-cqjqGcHbbhI26ymtXqNkNR4DNFTs5DYwG-QuRKNqld_uYHEKY2l00sUXnkPMLCCrOmiXSTTL_ur7PXAAOZWZA203gZNPqBQzmwmGYO3dzjJfsxz5sCQRClBrGSBnm7Rby03PoQcl8-_dQFCkFepnYCysIIzG8H28oCCiNezCILsMmUwNz40hAwvplIpVB4wpwiJQjF4ICQFbUq_s-B9xM0jY"/>
<button class="absolute top-2 right-2 p-1.5 bg-blue-600 rounded-full text-white">
<svg class="h-5 w-5" fill="currentColor" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-red-600 mb-1">Closed</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">Residential Plot, 50x100</h3>
<p class="text-[10px] text-gray-500 mt-1">Ruai, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 20th Sep, 2024</p>
<p class="text-[10px] text-gray-500">End: 25th Sep, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-400 text-white text-[10px] font-bold py-2 rounded uppercase cursor-not-allowed">Auction Closed</button>
</div>
</div>
</div>
<!-- Card 4 -->
<div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
<div class="relative">
<img alt="Property" class="w-full h-40 object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCTljRLFs6oLbq4-xIonuLeTnxcKB71h93xjahgsrJT29xrxEoxCYiEjcUEZSntSodEU8WL4WCau0h6Wz8GKgB3JGhGgy2jpL0aiiesLCMekPT4IfVXHEOzFsxktyZ8EuhpHOXBUf96Lf0LEB_Gsu-l33ewVEC_SPoj7G-0dcK7ceUlGnGi62Lpbu8K1lML1UGbbi6-lFV-OQA_RiiS6P2SWQB6Kfx7le5qNZcKjhTZLuKZ5T0R0pUtCaOuubEHtmPBP1PnkrZXG4w"/>
<button class="absolute top-2 right-2 p-1.5 bg-blue-600 rounded-full text-white">
<svg class="h-5 w-5" fill="currentColor" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
</button>
</div>
<div class="p-3">
<div class="text-xs font-bold text-red-600 mb-1">1 Day Left</div>
<h3 class="text-xs font-bold text-gray-800 line-clamp-2 min-h-[2rem]">Executive Laptop &amp; Desktop Bundle</h3>
<p class="text-[10px] text-gray-500 mt-1">CBD, Nairobi, Kenya</p>
<p class="text-[10px] font-semibold text-gray-700">Start: 2nd Oct, 2024</p>
<p class="text-[10px] text-gray-500">End: 3rd Oct, 2024</p>
<div class="mt-3">
<button class="w-full bg-gray-800 text-white text-[10px] font-bold py-2 rounded uppercase hover:bg-black transition">More Details</button>
</div>
</div>
</div>
</div>
</section>
<!-- END: Saved for Later Section -->
</main>
<!-- BEGIN: Main Footer -->
<footer class="banner-agile-blue text-white py-12" data-purpose="site-footer">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="flex flex-col md:flex-row justify-between gap-12">
<!-- Logo and Info -->
<div class="space-y-6 max-w-xs">
<div class="flex items-center gap-2">
<div class="w-12 h-12 bg-white rounded flex items-center justify-center font-bold text-2xl text-blue-600 shadow-inner">A</div>
<span class="text-xl font-bold leading-tight">AGILE<br/><span class="text-xs font-normal opacity-80">Bid Hub</span></span>
</div>
<div class="space-y-3 text-sm">
<div class="flex items-center gap-3">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
<span>+254 700 000 000</span>
</div>
<div class="flex items-center gap-3">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
<span>info@agilebidhub.com</span>
</div>
<div class="flex items-center gap-3">
<svg class="h-5 w-5" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
<path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
<span>PO Box 12345-00100, Nairobi</span>
</div>
</div>
</div>
<!-- Links Grid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-8 flex-1">
<div class="space-y-4">
<h4 class="font-bold text-sm uppercase tracking-wider">Company</h4>
<ul class="text-sm space-y-2 opacity-80">
<li><a class="hover:opacity-100" href="#">About</a></li>
<li><a class="hover:opacity-100" href="#">Contact</a></li>
<li><a class="hover:opacity-100" href="#">Blogs</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-bold text-sm uppercase tracking-wider">Legal</h4>
<ul class="text-sm space-y-2 opacity-80">
<li><a class="hover:opacity-100" href="#">Privacy Policy</a></li>
<li><a class="hover:opacity-100" href="#">Terms &amp; Services</a></li>
<li><a class="hover:opacity-100" href="#">Refund Policy</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-bold text-sm uppercase tracking-wider">Quick Links</h4>
<ul class="text-sm space-y-2 opacity-80">
<li><a class="hover:opacity-100" href="#">Services</a></li>
<li><a class="hover:opacity-100" href="#">Downloads</a></li>
<li><a class="hover:opacity-100" href="#">Forum</a></li>
</ul>
</div>
<!-- Newsletter -->
<div class="space-y-4 col-span-2 md:col-span-1">
<h4 class="font-bold text-sm uppercase tracking-wider">Join Our Newsletter</h4>
<div class="flex gap-2">
<input class="bg-white/10 border-white/20 text-white placeholder-white/50 rounded p-2 text-xs flex-1 focus:ring-1 focus:ring-white outline-none" placeholder="Email address" type="email"/>
<button class="bg-white text-blue-600 px-4 py-2 rounded text-xs font-bold hover:bg-gray-100 transition">Subscribe</button>
</div>
<p class="text-[10px] opacity-60">We'll send you monthly updates for your home ownership management.</p>
</div>
</div>
</div>
<div class="mt-12 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center text-xs opacity-60">
<p>© 2024 Agile Bid Hub. All rights reserved.</p>
<div class="flex space-x-4 mt-4 md:mt-0">
<a href="#">Terms of Use</a>
<a href="#">Privacy Policy</a>
</div>
</div>
</div>
</footer>
<!-- END: Main Footer -->
</body></html>
</div>