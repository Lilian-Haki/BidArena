<div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Terms and Conditions - BidHub</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
</head>
<body class="bg-[#f4f7f8] font-sans text-[#263238]">
    <x-subheader></x-subheader>
    <x-header></x-header>

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" wire:navigate class="text-[#1b75bb] hover:underline">Home</a>
            <span class="mx-2">/</span>
            <span>Terms and Conditions</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[260px_minmax(0,1fr)]">
            <aside class="h-fit border border-gray-200 bg-white lg:sticky lg:top-6">
                <h2 class="border-b border-gray-200 px-5 py-4 text-sm font-bold uppercase text-[#1a6f8a]">On this page</h2>
                <nav class="py-2 text-sm">
                    <a href="#acceptance" class="block border-l-2 border-transparent px-5 py-3 hover:border-[#1b75bb] hover:bg-gray-50">Acceptance of terms</a>
                    <a href="#accounts" class="block border-l-2 border-transparent px-5 py-3 hover:border-[#1b75bb] hover:bg-gray-50">Accounts and eligibility</a>
                    <a href="#bidding" class="block border-l-2 border-transparent px-5 py-3 hover:border-[#1b75bb] hover:bg-gray-50">Bidding and auctions</a>
                    <a href="#payments" class="block border-l-2 border-transparent px-5 py-3 hover:border-[#1b75bb] hover:bg-gray-50">Payments and fees</a>
                    <a href="#conduct" class="block border-l-2 border-transparent px-5 py-3 hover:border-[#1b75bb] hover:bg-gray-50">User conduct</a>
                    <a href="#liability" class="block border-l-2 border-transparent px-5 py-3 hover:border-[#1b75bb] hover:bg-gray-50">Limitation of liability</a>
                    <a href="#contact" class="block border-l-2 border-transparent px-5 py-3 hover:border-[#1b75bb] hover:bg-gray-50">Contact us</a>
                </nav>
            </aside>

            <article class="border border-gray-200 bg-white px-5 py-7 sm:px-8 lg:px-10 lg:py-10">
                <header class="mb-8 border-b border-gray-200 pb-7">
                    <p class="mb-2 text-xs font-bold uppercase text-[#1b75bb]">Legal information</p>
                    <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">Terms and Conditions</h1>
                    <p class="mt-3 text-sm text-gray-500">Last updated: 12 December 2026</p>
                </header>

                <div class="space-y-8 text-[15px] leading-7 text-gray-700">
                    <section id="acceptance" class="scroll-mt-6">
                        <h2 class="mb-3 text-xl font-bold text-gray-900">1. Acceptance of terms</h2>
                        <p>By accessing or using Agile BidHub, you agree to these Terms and Conditions and any rules displayed for a specific auction or listing. If you do not agree, you must not use the platform.</p>
                    </section>

                    <section id="accounts" class="scroll-mt-6">
                        <h2 class="mb-3 text-xl font-bold text-gray-900">2. Accounts and eligibility</h2>
                        <p>You must provide accurate registration information and keep your account credentials secure. You are responsible for activity performed through your account. The platform may restrict or suspend accounts that provide false information or breach these terms.</p>
                    </section>

                    <section id="bidding" class="scroll-mt-6">
                        <h2 class="mb-3 text-xl font-bold text-gray-900">3. Bidding and auctions</h2>
                        <p>A bid is a commitment to purchase the applicable item if you are the winning bidder. Listings may include reserve prices, viewing periods, auction close times, and item-specific conditions. You should review all listing documents and property details before bidding.</p>
                        <p class="mt-3">BidHub does not guarantee the accuracy of third-party seller descriptions. Each bidder is responsible for carrying out the inspections and due diligence needed before making a binding bid.</p>
                    </section>

                    <section id="payments" class="scroll-mt-6">
                        <h2 class="mb-3 text-xl font-bold text-gray-900">4. Payments and fees</h2>
                        <p>Winning bidders must complete payment within the period stated in the auction terms. Applicable buyer fees, taxes, deposits, and payment instructions will be communicated through the platform or auction documentation.</p>
                    </section>

                    <section id="conduct" class="scroll-mt-6">
                        <h2 class="mb-3 text-xl font-bold text-gray-900">5. User conduct</h2>
                        <p>You may not manipulate auction activity, submit fraudulent bids, disrupt the service, attempt unauthorized account access, or use the platform for unlawful purposes. BidHub may remove listings or cancel bids where misuse is reasonably suspected.</p>
                    </section>

                    <section id="liability" class="scroll-mt-6">
                        <h2 class="mb-3 text-xl font-bold text-gray-900">6. Limitation of liability</h2>
                        <p>The platform is provided as an auction marketplace. To the extent permitted by law, BidHub is not liable for indirect or consequential losses arising from participation in an auction, reliance on listing information, or interruption of the service.</p>
                    </section>

                    <section id="contact" class="scroll-mt-6">
                        <h2 class="mb-3 text-xl font-bold text-gray-900">7. Contact us</h2>
                        <p>For questions about these terms, contact <a href="mailto:info@agilebidhub.com" class="font-semibold text-[#1b75bb] hover:underline">info@agilebidhub.com</a> or call <span class="font-semibold">+254 758 497 753</span>.</p>
                    </section>
                </div>
            </article>
        </div>
    </main>

    <x-footer></x-footer>
</body>
</html>
</div>
