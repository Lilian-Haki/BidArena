<!-- BEGIN: MainHeader -->
 <div class="bg-white">
<header class="shadow-md border-b border-gray-200 py-4">
<!-- Main Header Content -->
<div class="container mx-auto px-4 py-4 flex items-center justify-between">
<div class="flex items-center gap-8 flex-1">
<!-- Logo -->
<div class="flex-shrink-0">
<img alt="Bid Hub Logo" class="h-10 w-auto object-contain" src="" style="clip-path: inset(20px 850px 800px 110px);"/>
<!-- Note: Fallback placeholder if clipping doesn't work well for demo -->
<!-- <div class="h-10 w-24 bg-brand-teal flex items-center justify-center text-white font-bold text-sm rounded" data-purpose="logo-placeholder">BID HUB</div> -->
</div>
<!-- Search Bar -->
<div class="relative max-w-xl w-full">
<div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
<svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
</div>
<input class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-md focus:ring-brand-teal focus:border-brand-teal text-sm" placeholder="Search items" type="text"/>
<div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
<svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
</div>
</div>
</div>
<!-- Auth Actions -->
<!-- Auth Actions -->
<div class="flex items-center gap-4">

    @guest
        <!-- User is NOT logged in -->
        <a href="/login"
           wire:navigate
           class="text-sm font-semibold bg-gray-200 px-6 py-2 rounded text-[#1a6f8a] hover:bg-gray-300">
            Log In
        </a>

        <a href="/register"
           wire:navigate
           class="bg-[#1a6f8a] hover:bg-[#135570] text-white px-6 py-2 rounded text-sm font-semibold">
            Register
        </a>
    @endguest


    @auth
        <!-- User IS logged in -->

        <a href="/profile"
           wire:navigate
           class="text-sm font-semibold text-[#1a6f8a] hover:text-[#135570]">
            Profile
        </a>

        <form method="POST" action="/logout">
            @csrf

            <button type="submit"
                    class="bg-[#1a6f8a] hover:bg-[#135570] text-white px-6 py-2 rounded text-sm font-semibold">
                Logout
            </button>
        </form>
    @endauth

</div>
</div>
</header>
</div>
<!-- END: MainHeader -->