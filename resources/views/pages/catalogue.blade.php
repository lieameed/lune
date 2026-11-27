<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUNE - Menu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lune-page min-h-screen bg-[#171412] text-[#F3EFEA] antialiased">
    <div class="lune-shell mx-auto w-full max-w-6xl px-5 py-5 md:px-8">
        @include('components.storefront-navigation')

        <header class="mb-8 flex flex-col justify-between gap-5 animate-fade-in-smooth delay-1 sm:flex-row sm:items-end">
            <div>
                <p class="mb-2 text-xs font-medium uppercase tracking-[0.2em] text-[#A89F95]">Made fresh in our bakery</p>
                <h1 class="lune-title font-serif text-3xl font-medium md:text-4xl">The menu</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-[#A89F95]">Browse our current selection of pastries and baked goods.</p>
            </div>
        </header>

        @if (session('status'))
            <p role="status" class="mb-6 rounded-lg border border-[#5C4335] bg-[#201B18] px-4 py-3 text-sm text-[#E8DCC4]">{{ session('status') }}</p>
        @endif

        <section aria-label="Menu categories" class="mb-8 flex flex-wrap gap-2 animate-fade-in-smooth delay-2">
            <a href="{{ route('pages.catalogue') }}"
                @class([
                    'rounded-full border px-4 py-2 text-sm transition',
                    'border-[#E8DCC4] bg-[#E8DCC4] text-[#171412]' => ! $selectedCategory,
                    'border-[#493C35] text-[#D4C5B9] hover:border-[#A8907D]' => $selectedCategory,
                ])>All items</a>
            @foreach ($categories as $category)
                <a href="{{ route('pages.catalogue', ['category' => $category]) }}"
                    @class([
                        'rounded-full border px-4 py-2 text-sm transition',
                        'border-[#E8DCC4] bg-[#E8DCC4] text-[#171412]' => $selectedCategory === $category,
                        'border-[#493C35] text-[#D4C5B9] hover:border-[#A8907D]' => $selectedCategory !== $category,
                    ])>{{ $category }}</a>
            @endforeach
        </section>

        <main class="mb-12 animate-fade-in-smooth delay-3">
            @if ($products->isEmpty())
                <div class="rounded-2xl border border-[#3A302B] bg-[#201B18] px-6 py-16 text-center">
                    <h2 class="font-serif text-2xl text-[#F3EFEA]">Nothing on the menu just yet</h2>
                    <p class="mt-3 text-sm text-[#A89F95]">
                        {{ $selectedCategory ? 'There are no items in this category.' : 'Our team will add the latest bakes here soon.' }}
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        <a href="{{ route('pages.detail', $product) }}" aria-label="View {{ $product->name }} details"
                            class="group block overflow-hidden rounded-2xl border border-[#3A302B] bg-[#201B18] transition-colors hover:border-[#A8907D] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#E8DCC4]">
                            @if ($product->image_path)
                                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" data-product-image class="h-56 w-full bg-[#171412] object-contain">
                            @else
                                <div class="flex h-56 items-center justify-center bg-[#2A211C] text-sm text-[#A89F95]">Fresh from our kitchen</div>
                            @endif
                            <div class="space-y-3 p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wider text-[#A89F95]">{{ $product->category }}</p>
                                        <h2 class="mt-1 font-serif text-xl text-[#F3EFEA]">{{ $product->name }}</h2>
                                    </div>
                                    @if ($product->is_new)
                                        <span class="shrink-0 rounded-full border border-[#5C4335] px-2.5 py-1 text-[11px] font-medium text-[#E8DCC4]">New</span>
                                    @endif
                                </div>
                                <p class="text-sm leading-6 text-[#A89F95]">{{ $product->description }}</p>
                                <p class="border-t border-[#3A302B] pt-3 text-sm font-semibold text-[#E8DCC4]">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                                <span class="inline-block text-sm font-medium text-[#D4C5B9] group-hover:text-[#F3EFEA]">View details <span aria-hidden="true">&rarr;</span></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </main>
    </div>
</body>
</html>
