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
<body class="bg-gray-50 text-gray-800 font-sans">
<!-- BEGIN: MainHeader -->

<!-- END: MainHeader -->
<main class="container mx-auto px-4 py-6">
<!-- BEGIN: HeroSection -->
<section class="relative overflow-hidden h-[400px] mb-12" data-purpose="hero-slider">
<img alt="Featured Property" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDLGTud3pH0Fj6CBTwmuraJ4IPu5XvLBKfnXDDnXNG2oxWdIQ8eVSwkKV1DXF5BNv0SHUz7GBONijvbkRHY8HXMtamDkm45JCymw5t9BDJE24nRpKZ3g8HWRtENCZDKqMzg1dlg5cGgo_hTcZ75g0pYQD1yT3QmJtiYeaRTP3PYgynIqSRkwl2ZKv7hhW4DTfY4llX_2tivDNvyyYOt5K_9hfFE5jOmU5xO9TAy6TPHZljFkGnLUWqweId8pudUK5TnG9g1JP2MFoo"/>
<div class="absolute inset-0 hero-gradient flex flex-col justify-center px-12 text-white">
<h2 class="text-3xl font-bold mb-2">3 BEDROOM APARTMENT<br/>KAHAWA WEST (HSE-B34-0045)</h2>
<p class="text-xl mb-6">08 OCT, 2024 AT 3.45PM</p>
<button class="w-fit bg-primary-blue hover:bg-secondary-blue px-6 py-2 rounded flex items-center gap-2 uppercase text-sm font-bold">
<svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path clip-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" fill-rule="evenodd"></path></svg>
          View More Details
        </button>
</div>
<!-- Slider Dots -->
<div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
<div class="w-3 h-3 bg-white rounded-full"></div>
<div class="w-3 h-3 bg-white/50 rounded-full"></div>
<div class="w-3 h-3 bg-white/50 rounded-full"></div>
</div>
</section>
<!-- END: HeroSection -->
<!-- BEGIN: PropertyListingGrid -->
<section class="mb-12">
<h3 class="text-2xl font-bold mb-6 flex items-center gap-2">
        Trending Items
      </h3>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Card 1 -->
<div class="bg-white border border-gray-200 overflow-hidden" data-purpose="property-card">
<div class="relative h-48">
<img alt="House" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCB6Kh8VQ-9DIi0IT6-bgy1L9cwhcpJObYiZyhKdJKwExuo4zTN7oiw1-cTIYX3P1cjf50L2fRpoZ7osfyl1tB83exLfWhuRitCENCkRXnvHOlpTfrAlExqrRHGGKnw2IVPtNNsfjPACwPp7k63UDDCu-ko0CllKH3uNKbcfoVV0woEaxn9AmUwg2gRZrqwnKi_G7OIBd2EuQ6mcHXu8P6R-UxGbqxypR1vlXrk0DuOWPfh17k35284AdCxVpxPV-qSnzp4CoddPR0"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full hover:bg-white text-gray-600">
<svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
</button>
</div>
<div class="p-4">
<span class="text-red-600 text-xs font-bold block mb-1">3 Days Left</span>
<h4 class="font-bold text-sm line-clamp-2 mb-2">3 Bedroom Bungalow, own compound, all ensuite</h4>
<p class="text-xs font-semibold text-gray-500 mb-1">Kitisuru, Nairobi, Kenya</p>
<h3 class="text-xs font-semibold">Start: 3rd Oct, 2024<br/></h3>
<h3 class="text-xs font-semibold mb-3">End: 5th Oct, 2024</h3>
<button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800">
<svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path clip-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" fill-rule="evenodd"></path></svg>
              MORE DETAILS
            </button>
</div>
</div>
<!-- Card 2 (Repeated for Layout) -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="relative h-48">
<img alt="House" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDoUDBGKopv45f6-VilqKCgpZNZgK_kk12L73JEmnvsACymkgtbuK-KTBs8nj1TPjK5hrrEmOWSJkoJJ6sWN17sQmNeAM3E7nw7lZMPviyI6eJdZukpMsWuxmphYW73zBBBcPniYMxsw0KifGPOD0i-mxaBBWWEKDFTDW6IP3nIZUwDSf3d0xomu0diGmkl63hERhpcxC4oc9pHuYFZflEIDNxJvSkmF2KPC-6q0VmorhQDQRGMEoj28rkcuC1MdRYOkbFe2JuJNLQ"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full hover:bg-white text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></button>
</div>
<div class="p-4">
<span class="text-red-600 text-xs font-bold block mb-1">2 Days Left</span>
<h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, fully furnished, all ensuite</h4>
<p class="text-xs text-gray-500 mb-4">Thika, Kiambu, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 5th Oct, 2024</p>
<button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase">
<svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>
              More Details
            </button>
</div>
</div>
<!-- Card 3 -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="relative h-48">
<img alt="Car" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBOcTG_5Tyfis2kx69CDfdd0c9gfhjZnGpXlUJcITkrR1Zml1_h61nxg5xdntVWK6mn6MfCf6Ef6drsQgk_1bcfOCFmOXJNWrs3n_iCPzmyrQGdKHd2SBV2hlMjXkc7xXvm2i3tMzYepIv3sR7fFFv04b5N8UUHPHKx1AbzDNMPta1tvf5qvQ6zVQHcMb5oOF0AXfzodDkJ37oN0sJOfDFli4VN8qZAZ4TF_pjAYNxXpr2xU6TDoXou42cpEPJfaMZRmqXZ4uactZY"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full hover:bg-white text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></button>
</div>
<div class="p-4">
<span class="text-red-600 text-xs font-bold block mb-1">5 Days Left</span>
<h4 class="font-bold text-sm line-clamp-2 mb-2">2017 Land Cruiser, manual, petrol, sunroof, absolute</h4>
<p class="text-xs text-gray-500 mb-4">Milimani, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 8th Oct, 2024</p>
<button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase">
<svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>
              More Details
            </button>
</div>
</div>
<!-- Card 4 -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="relative h-48">
<img alt="House" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBCkpvNBj3rs1kltQFq6e4Rx4ZmSXmUiRVKZ7zTk37L4mFK20iVzNXMHyAjFIwPbgmg9H4X_4nt8CQKRRb9R6P84jk53P6uSE4i8A7faYj_wszMOX4To8VhQrkwTGEP8vn6fGbt-yS3AsoVle1lX1BFRbbzrv84zLJZvWK76f-0xhHYYOj5oVqbXk13jGFqA5T7y3uozztdHKSyWHl4DV8_xrO13w4xpcl3NSzST9R7SDYZXNfijWVKnGlDi9_6aIF4OPEolgBDQio"/>
<button class="absolute top-2 right-2 p-1.5 bg-white/80 rounded-full hover:bg-white text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg></button>
</div>
<div class="p-4">
<span class="text-red-600 text-xs font-bold block mb-1">7 Days Left</span>
<h4 class="font-bold text-sm line-clamp-2 mb-2">3 Bedroom Bungalow, own compound, all ensuite</h4>
<p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 10th Oct, 2024</p>
<button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase">
<svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>
              More Details
            </button>
</div>
</div>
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
<!-- Reusing Card Layout (Visual only for layout demo) -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZR3z4k8PUcE0_ECYvH312PrDbiyiqNqeIBoU5EOCRoysVxCGx9vQDtSLZGGgJOIB3PYbYk6_M_wi3KUm6197D8dWWejit9crGjLJgJViczz-t4kuNN5P6mTDWiq7-iG85G_I1YrpCKOdu-gHS08tRDj0vMc2o6CntH07MkUqRvIbRzYWhDbHLJSsDbJMaYN1bPF3spbBCL-Cy-0Qjmcr22ur45ipWvgd3Cv5mj391Xl1nXGQJYI4odhScQlS8Yy7XLbBGt3ZyZlg"/></div>
<div class="p-4">
<span class="text-red-600 text-xs font-bold block mb-1">8 Days Left</span>
<div class="flex flex-col gap-2">
<div>
<h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4>
<p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 11th Oct, 2024</p>
</div>
<div>
<button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button>
</div>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBsA7edsN4s4nqt5nImdKqmsRAVvRfTjUpMeX6f4--kwuaE7BU4mJ9Zo5otGN-_Avcykyj5IeNOD9skG6qBW07OIkn5nEBhbFJuwUvKxWs2YY4ORhy3teD-rqtrF2ATbpJZth9YtafPmrua7TH0mIfBnDC6PdcGpig0dRNl9gPXbFlRYJjHgErNwO2iwLX_WiyQTfMafDBQ5ADV037jH1p7MgvW0QLcFMSJ6VV0Cd_s7j_MSrUSIH4AN6gIoAu-yd6bT5MeHzk9QwM"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">9 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 12th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
<!-- Card 3 -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCT5u0T-tqbNfOn1rhpkeLFN1dlgD4NmZTEDnxIzOkpmLUgaCy3fQzEcAmzJJ4rCsd5PYQHxi0LXlbSe9Wcwvo_oMTpEXgfY7C8F5if_kAq3eKfjNGdGLRq9xduMb02GFKbrwgHH-WdFHRw2VtimwfB1m2YNZffSYtTV2RltLx8NiQuF4GGqBd_QsTXLgzsJiYBm4oTmQt0arN9Iq2ZEkQKiYAOim__5Yo7VuJb159sV-jSNrf-e9uNMSH-27LIdlLxAeY4Nq-p3GA"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">10 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 13th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
<!-- Card 4 -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAjfj9SAg-ST_T_DSyBV6AqJo95SKxpCD5e2kwxO3A6uCqa029901aRNfrpi0EfCxK8b2_SsxhH8VwlI3yEEuuFRqTtYNiM49jiLG1L-gjP5t0IcolyNS84fSRVOJNr4JAwSAm9Grf97MBAih7PsqkzqGrv9Sib9ccf8cpPTzRN0k8S9xRRCd90uvgGMmyxi8oTonWbRJJyhcepcA_K-j9DuqmYElCTbFwDQkvcJ2GMBGUh4I5RS-5l1luPYLFIXjI2YSde8cgkU-4"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">10 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 13th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
</div>
</section>
<!-- END: UpcomingAuctions -->
 <!-- BEGIN: EndingSoon -->
<section class="mb-12">
<h3 class="text-2xl font-bold mb-6">Ending Soon</h3>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Reusing Card Layout (Visual only for layout demo) -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZR3z4k8PUcE0_ECYvH312PrDbiyiqNqeIBoU5EOCRoysVxCGx9vQDtSLZGGgJOIB3PYbYk6_M_wi3KUm6197D8dWWejit9crGjLJgJViczz-t4kuNN5P6mTDWiq7-iG85G_I1YrpCKOdu-gHS08tRDj0vMc2o6CntH07MkUqRvIbRzYWhDbHLJSsDbJMaYN1bPF3spbBCL-Cy-0Qjmcr22ur45ipWvgd3Cv5mj391Xl1nXGQJYI4odhScQlS8Yy7XLbBGt3ZyZlg"/></div>
<div class="p-4">
<span class="text-red-600 text-xs font-bold block mb-1">8 Days Left</span>
<h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4>
<p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 11th Oct, 2024</p>
<button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button>
</div>
</div>
<!-- Card 2 -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBsA7edsN4s4nqt5nImdKqmsRAVvRfTjUpMeX6f4--kwuaE7BU4mJ9Zo5otGN-_Avcykyj5IeNOD9skG6qBW07OIkn5nEBhbFJuwUvKxWs2YY4ORhy3teD-rqtrF2ATbpJZth9YtafPmrua7TH0mIfBnDC6PdcGpig0dRNl9gPXbFlRYJjHgErNwO2iwLX_WiyQTfMafDBQ5ADV037jH1p7MgvW0QLcFMSJ6VV0Cd_s7j_MSrUSIH4AN6gIoAu-yd6bT5MeHzk9QwM"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">9 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 12th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
<!-- Card 3 -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCT5u0T-tqbNfOn1rhpkeLFN1dlgD4NmZTEDnxIzOkpmLUgaCy3fQzEcAmzJJ4rCsd5PYQHxi0LXlbSe9Wcwvo_oMTpEXgfY7C8F5if_kAq3eKfjNGdGLRq9xduMb02GFKbrwgHH-WdFHRw2VtimwfB1m2YNZffSYtTV2RltLx8NiQuF4GGqBd_QsTXLgzsJiYBm4oTmQt0arN9Iq2ZEkQKiYAOim__5Yo7VuJb159sV-jSNrf-e9uNMSH-27LIdlLxAeY4Nq-p3GA"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">10 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 13th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
<!-- Card 4 -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAjfj9SAg-ST_T_DSyBV6AqJo95SKxpCD5e2kwxO3A6uCqa029901aRNfrpi0EfCxK8b2_SsxhH8VwlI3yEEuuFRqTtYNiM49jiLG1L-gjP5t0IcolyNS84fSRVOJNr4JAwSAm9Grf97MBAih7PsqkzqGrv9Sib9ccf8cpPTzRN0k8S9xRRCd90uvgGMmyxi8oTonWbRJJyhcepcA_K-j9DuqmYElCTbFwDQkvcJ2GMBGUh4I5RS-5l1luPYLFIXjI2YSde8cgkU-4"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">10 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 13th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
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
<!-- Reusing cards to fill layout as per image -->
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCyxQsP9jxfSb8BVkktl8ntmhlxlBI8kKh1Du4obrRneq_Y-NW8bVmpdbW81UvMH2fdKXzfVCVlT7fMAQAnqlEo3ZBwU7uvSVUVkazX7zoTCwJ_Po0CWYN8oO4hYRWGDTM6VaA0uNJ98Oapoa7dh7eAU7wY63x7BP8TxGre6U4uoufff4b5jFDl6tAv3gQyO_VNwtvjk9_erRdIKKqB5zpD7tBGE4O9Gr8LAENhZqhtX_obF1UYH7Bqbv8L1QfbbxTep3EtFemck4U"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">3 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 5th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBIOLj_MNx3x-gyW58ffr_9GxHCcxs93d7JVq5aU2Xig60WiCZMd74CBqKbZn3OBt2SRdzWl2h4O0TkurfZL5AO85kAdLAUbfpUn9wbyRGq5qTWwiytg75JSczUuOCTkIw-SZjWHX9XnsogP2rxYVJ6Vn_2b22bKjSMWRdyMmDv5zIWS0i_2cXC1-p9KqVVgYPt5Mesm9ojUX8QqAD_NkPToQ6xNzdmJ8rw139myjkrHU4__MHpbmR2tx8WlfH_SFu7P7hdQt4mYuk"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">2 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 5th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBzWUWFpbWgTXglgJdtDBEaKOD7OJ2aQHPIC32e6iJoslYJDexACcLHQh0C0YSafDaswG3FLCU2O91YIoTcVYPeN9BfP3qp6EOJ_x_l4eVScZofXPNTI2ew4eDyaPoa7wOt6L0tltEe9S1-AJXUh6Ltiw0WoXs_Vxq3NQcJ6UoF3-tEZu6839VoXan70mNXZsDAXqwhCGUm1HOW8DoVGfUmXNXDQHFmLTCLjlDwgh3SjvEYtjphkeX3UV9o8TfkSphqWB4XkDkZV00"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">5 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 5th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
<div class="bg-white rounded border border-gray-200 overflow-hidden card-shadow group">
<div class="h-48 bg-gray-200"><img class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD09rvZ-I6KgP0ziD3wv_a9TrRzrSwi_g958XB98ianf6m9jkzTaclf_HGBAbo41-fiWlFUH_yYLieQ7UPOwat9AMdgAk9VGjVzlt5gAE-uJQOnY2E5mZfPHEdQn0ZqzR2YSMZSdnJdVo7DpaqSaXcm7l7Tihd3ZhxlV3ZX-DfWLWcfrA77l1JXAPUelmUNlQx4NweF7Qk6TrnBrn5Lx8Dq1SpD9LWMl0WFZbb05TVAlX8Hr-T542-CJrCFXf8A78a0WNSkyxe5O1A"/></div>
<div class="p-4"><span class="text-red-600 text-xs font-bold block mb-1">7 Days Left</span><h4 class="font-bold text-sm line-clamp-2 mb-2">4 Bedroom Bungalow, own compound, all ensuite</h4><p class="text-xs text-gray-500 mb-4">Kitisuru, Nairobi, Kenya<br/>Start: 3rd Oct, 2024<br/>End: 10th Oct, 2024</p><button class="w-full bg-gray-700 text-white py-2 text-xs font-bold flex items-center justify-center gap-2 hover:bg-gray-800 uppercase"><svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path></svg>MORE DETAILS</button></div>
</div>
</div>
</section>
<!-- END: SavedForLater -->
</main>

<!-- Floating Action Button (D as shown in image) -->
<div class="fixed bottom-6 right-6 w-12 h-12 bg-purple-600 rounded-full shadow-lg flex items-center justify-center text-white font-bold text-lg cursor-pointer hover:bg-purple-700 transition-colors z-[100]">
    D
  </div>
</body></html>
</div>