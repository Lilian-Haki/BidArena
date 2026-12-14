<div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Frequently Asked Questions - BidHub</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
</head>
<body class="bg-[#f4f7f8] font-sans text-[#263238]">
    <x-subheader></x-subheader>
    <x-header></x-header>

    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" wire:navigate class="text-[#1b75bb] hover:underline">Home</a>
            <span class="mx-2">/</span>
            <span>FAQ</span>
        </nav>

        <header class="mb-8 border-b border-gray-200 pb-8">
            <p class="mb-2 text-xs font-bold uppercase text-[#1b75bb]">Help center</p>
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">Frequently Asked Questions</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-600">Find answers about accounts, property listings, bidding, payments, and viewing appointments.</p>
        </header>

        @php
            $questions = [
                ['How do I register for BidHub?', 'Create an account using the Register option in the header. Enter an accurate name, email address, and password, then verify your account if prompted.'],
                ['How can I search for a property or listing?', 'Use the search bar at the top of the page, browse from the homepage categories, or open the Listings section to review available auctions.'],
                ['Can I arrange a viewing before bidding?', 'Yes. Open a listing and use the Book Viewing option. Choose an available date and provide your email address to receive the viewing calendar invitation.'],
                ['How does bidding work?', 'Review the reserve price, auction dates, listing documents, and item conditions before placing a bid. A bid is a commitment, and the highest eligible bid may become the winning bid when the auction closes.'],
                ['What happens if I win an auction?', 'You will receive instructions through your account or by email. Follow the payment and collection instructions for the listing and complete payment within the stated deadline.'],
                ['Can I cancel or change a bid?', 'Placed bids are generally binding and cannot be cancelled simply because you change your mind. Contact support promptly if you entered a bid by mistake.'],
                ['When is payment due?', 'Payment is due within the period shown in the auction terms, usually a fixed number of business days after closing. The exact deadline will be included in the winning bid confirmation.'],
                ['How do I reset my password?', 'Use the Log In page and select the password recovery option. Follow the emailed instructions to set a new password.'],
                ['Who should I contact for listing support?', 'Email info@agilebidhub.com or call +254 758 497 753. Include the listing name or auction reference so the support team can help quickly.'],
            ];
        @endphp

        <div class="border border-gray-200 bg-white">
            @foreach ($questions as $index => $item)
                <section class="{{ $index ? 'border-t border-gray-200' : '' }}">
                    <h2>
                        <button
                            type="button"
                            wire:click="toggle({{ $index }})"
                            class="flex w-full items-center justify-between gap-4 px-5 py-5 text-left font-bold text-gray-900 hover:bg-gray-50 sm:px-7"
                            aria-expanded="{{ $openIndex === $index ? 'true' : 'false' }}"
                        >
                            <span>{{ $item[0] }}</span>
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-gray-300 text-lg text-[#1b75bb]">
                                {{ $openIndex === $index ? '-' : '+' }}
                            </span>
                        </button>
                    </h2>
                    @if ($openIndex === $index)
                        <div class="px-5 pb-6 text-[15px] leading-7 text-gray-600 sm:px-7">
                            {{ $item[1] }}
                        </div>
                    @endif
                </section>
            @endforeach
        </div>

        <section class="mt-8 flex flex-col gap-5 border-l-4 border-[#1b75bb] bg-white px-5 py-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-7">
            <div>
                <h2 class="font-bold text-gray-900">Still have a question?</h2>
                <p class="mt-1 text-sm text-gray-600">Our support team is ready to help.</p>
            </div>
            <a href="mailto:info@agilebidhub.com" class="rounded bg-[#1b75bb] px-5 py-3 text-center text-sm font-bold text-white hover:bg-[#155d95]">Contact support</a>
        </section>
    </main>

    <x-footer></x-footer>
</body>
</html>
</div>
