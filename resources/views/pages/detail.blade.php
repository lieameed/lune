<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - LUNE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lune-page min-h-screen bg-[#171412] text-[#F3EFEA] antialiased">
    <div class="lune-shell mx-auto w-full max-w-6xl px-5 py-5 md:px-8">
        @include('components.storefront-navigation')

        <main class="mb-12">
            <div class="grid gap-8 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)] lg:items-start">
                <div class="space-y-6">
                    <div class="aspect-square overflow-hidden rounded-2xl border border-[#3A302B] bg-[#201B18]">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-sm text-[#A89F95]">Fresh from our kitchen</div>
                    @endif
                    </div>

                    <section aria-labelledby="reviews-title" class="border-t border-[#3A302B] pt-4">
                        <h2 id="reviews-title" class="text-sm font-semibold text-[#F3EFEA]">Reviews</h2>
                        <p class="mt-2 text-sm leading-6 text-[#A89F95]">No reviews have been added yet.</p>
                    </section>
                </div>

                <section class="space-y-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <h1 class="lune-title max-w-sm font-sans text-2xl font-semibold leading-tight text-[#F3EFEA] md:text-3xl">{{ $product->name }}</h1>
                        <p class="shrink-0 pt-1 text-lg font-semibold text-[#E8DCC4]">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                    </div>

                    <p class="text-sm leading-6 text-[#A89F95]">{{ $product->description }}</p>

                    <div class="flex flex-wrap gap-2 border-y border-[#3A302B] py-4">
                        <span class="rounded-full border border-[#493C35] px-4 py-2 text-sm text-[#D4C5B9]">{{ $product->category }}</span>
                        @if ($product->is_new)
                            <span class="rounded-full border border-[#493C35] px-4 py-2 text-sm text-[#D4C5B9]">New</span>
                        @endif
                    </div>

                    @if (session('status'))
                        <p role="status" class="rounded-lg border border-[#5C4335] bg-[#201B18] px-4 py-3 text-sm text-[#E8DCC4]">{{ session('status') }}</p>
                    @endif

                    <form method="POST" action="{{ route('pages.cart.items.store', $product) }}" class="space-y-4" novalidate>
                        @csrf
                        <div class="flex items-center gap-3">
                            <label for="quantity" class="text-sm font-medium text-[#F3EFEA]">Quantity</label>
                            <div>
                                <input id="quantity" name="quantity" type="number" value="{{ old('quantity', 1) }}" min="1" max="99" required
                                    class="w-24 rounded-lg border border-[#493C35] bg-[#171412] px-4 py-3 text-sm text-[#F3EFEA] focus:border-[#A8907D] focus:outline-none">
                                @error('quantity')
                                    <p id="quantity-error" role="alert" class="mt-2 text-sm text-red-300">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <button type="submit" class="rounded-md border border-[#5C4335] px-5 py-3 text-sm font-semibold text-[#F3EFEA] transition hover:bg-[#2A211C]">
                                Add to cart
                            </button>
                            <button type="submit" formaction="{{ route('pages.checkout.direct', $product) }}" class="rounded-md bg-[#E8DCC4] px-5 py-3 text-sm font-semibold text-[#171412] transition hover:bg-white">
                                Buy now
                            </button>
                        </div>
                    </form>

                    <section aria-labelledby="related-products-title" class="border-t border-[#3A302B] pt-5">
                        <h2 id="related-products-title" class="mb-4 text-base font-semibold text-[#F3EFEA]">More like this</h2>
                        @if ($relatedProducts->isNotEmpty())
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                                @foreach ($relatedProducts as $relatedProduct)
                                    <a href="{{ route('pages.detail', $relatedProduct) }}" aria-label="View {{ $relatedProduct->name }}"
                                        class="group overflow-hidden rounded-xl border border-[#3A302B] bg-[#201B18] transition-colors hover:border-[#A8907D]">
                                        @if ($relatedProduct->image_path)
                                            <img src="{{ asset('storage/'.$relatedProduct->image_path) }}" alt="{{ $relatedProduct->name }}" class="aspect-square w-full bg-[#171412] object-cover">
                                        @else
                                            <span class="flex aspect-square items-center justify-center px-3 text-center text-xs text-[#A89F95]">Fresh from our kitchen</span>
                                        @endif
                                        <span class="block truncate px-3 py-2 text-sm text-[#D4C5B9] group-hover:text-[#F3EFEA]">{{ $relatedProduct->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-[#A89F95]">No related products available yet.</p>
                        @endif
                    </section>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
