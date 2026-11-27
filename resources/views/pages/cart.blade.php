<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - LUNE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lune-page min-h-screen bg-[#171412] text-[#F3EFEA] antialiased">
    <div class="lune-shell mx-auto w-full max-w-6xl px-5 py-5 md:px-8">
        @include('components.storefront-navigation')

        <header class="mb-8 border-b border-[#3A302B] pb-5 animate-fade-in-smooth delay-2">
            <p class="mb-2 text-xs font-medium uppercase tracking-[0.2em] text-[#A89F95]">Your selection</p>
            <h1 class="lune-title font-serif text-3xl font-medium md:text-4xl">Your cart</h1>
        </header>

        @if (session('status'))
            <p role="status" class="mb-6 rounded-lg border border-[#5C4335] bg-[#201B18] px-4 py-3 text-sm text-[#E8DCC4] animate-fade-in-smooth delay-3">{{ session('status') }}</p>
        @endif

        <main class="mb-12">
            @if ($cartItems === [])
                <section class="rounded-2xl border border-[#3A302B] bg-[#201B18] px-6 py-16 text-center animate-fade-in-smooth delay-3">
                    <h2 class="font-serif text-2xl text-[#F3EFEA]">Your cart is empty</h2>
                    <p class="mt-3 text-sm text-[#A89F95]">Find something freshly baked to add to your order.</p>
                    <a href="{{ route('pages.catalogue') }}" class="mt-6 inline-flex rounded-lg bg-[#E8DCC4] px-5 py-3 text-sm font-semibold text-[#171412] transition hover:bg-white">Browse the menu</a>
                </section>
            @else
                <div class="grid gap-8 lg:grid-cols-3">
                    <section aria-label="Cart items" class="space-y-5 lg:col-span-2">
                        @foreach ($cartItems as $item)
                            <article class="flex flex-col gap-5 rounded-2xl border border-[#3A302B] bg-[#201B18] p-5 sm:flex-row animate-fade-in-smooth delay-3">
                                <a href="{{ route('pages.detail', $item['product']) }}" class="block shrink-0 overflow-hidden rounded-xl border border-[#3A302B] bg-[#171412] sm:w-48">
                                    @if ($item['product']->image_path)
                                        <img src="{{ asset('storage/'.$item['product']->image_path) }}" alt="{{ $item['product']->name }}" data-product-image class="h-48 w-full object-contain sm:h-full">
                                    @else
                                        <span class="flex h-48 items-center justify-center px-6 text-center text-sm text-[#A89F95] sm:w-48">Fresh from our kitchen</span>
                                    @endif
                                </a>

                                <div class="flex min-w-0 flex-1 flex-col gap-4">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wider text-[#A89F95]">{{ $item['product']->category }}</p>
                                        <h2 class="mt-1 font-serif text-2xl text-[#F3EFEA]">{{ $item['product']->name }}</h2>
                                        <p class="mt-2 line-clamp-3 text-sm leading-6 text-[#A89F95]">{{ $item['product']->description }}</p>
                                    </div>

                                    <div class="mt-auto flex flex-wrap items-end justify-between gap-4">
                                        <div>
                                            <p class="text-xs text-[#A89F95]">Rp {{ number_format((float) $item['product']->price, 0, ',', '.') }} each</p>
                                            <p class="mt-1 text-lg font-semibold text-[#E8DCC4]">Rp {{ number_format($item['lineTotal'], 0, ',', '.') }}</p>
                                        </div>

                                        <div class="flex flex-wrap items-end gap-3">
                                            <form method="POST" action="{{ route('pages.cart.items.update', $item['product']) }}" class="flex items-end gap-2" novalidate>
                                                @csrf
                                                @method('PATCH')
                                                <div>
                                                    <label for="quantity-{{ $item['product']->id }}" class="mb-1 block text-xs text-[#A89F95]">Qty</label>
                                                    <input id="quantity-{{ $item['product']->id }}" name="quantity[{{ $item['product']->id }}]" type="number" value="{{ old('quantity.'.$item['product']->id, $item['quantity']) }}" min="1" max="99" required
                                                        class="w-20 rounded-lg border border-[#493C35] bg-[#171412] px-3 py-2 text-sm text-[#F3EFEA] focus:border-[#A8907D] focus:outline-none">
                                                    @error('quantity.'.$item['product']->id)
                                                        <p id="quantity-{{ $item['product']->id }}-error" role="alert" class="mt-2 text-xs text-red-300">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <button type="submit" class="rounded-lg border border-[#5C4335] px-3 py-2 text-sm text-[#F3EFEA] transition hover:bg-[#2A211C]">Update</button>
                                            </form>

                                            <form method="POST" action="{{ route('pages.cart.items.destroy', $item['product']) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg px-3 py-2 text-sm text-[#D4C5B9] underline decoration-[#5C4335] underline-offset-4 transition hover:text-red-300">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <aside class="h-fit rounded-2xl border border-[#3A302B] bg-[#201B18] p-6 lg:sticky lg:top-8 animate-fade-in-smooth delay-4">
                        <h2 class="font-serif text-2xl text-[#F3EFEA]">Order summary</h2>
                        <div class="mt-6 space-y-3 border-b border-dashed border-[#5C504A] pb-6 text-sm text-[#A89F95]">
                            @foreach ($cartItems as $item)
                                <div class="flex justify-between gap-4">
                                    <span>{{ $item['product']->name }} × {{ $item['quantity'] }}</span>
                                    <span class="shrink-0">Rp {{ number_format($item['lineTotal'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6 flex justify-between gap-4 text-lg font-semibold text-[#F3EFEA]">
                            <span>Total</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <p class="mt-2 text-xs leading-5 text-[#A89F95]">No payment will be collected.</p>
                        <form method="POST" action="{{ route('pages.cart.checkout') }}" class="mt-6">
                            @csrf
                            <button type="submit" class="w-full rounded-xl bg-[#E8DCC4] px-5 py-4 text-center text-sm font-bold text-[#171412] transition hover:bg-white">Continue to checkout</button>
                        </form>
                    </aside>
                </div>
            @endif
        </main>
    </div>
</body>
</html>
