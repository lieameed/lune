<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUNE - Checkout</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lune-page min-h-screen bg-[#171412] text-[#F3EFEA] antialiased">
    <div class="lune-shell mx-auto w-full max-w-5xl px-5 py-5 md:px-8">
        @include('components.storefront-navigation')

        <header class="mb-8">
            <h1 class="lune-title font-serif text-3xl font-medium md:text-4xl">Complete your order</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-[#A89F95]">This checkout is a simulation only. It does not process a real payment or charge you.</p>
        </header>

        @if ($checkoutItems !== [])
            <main class="mb-12 grid gap-8 lg:grid-cols-3">
                <form method="POST" action="{{ route('pages.checkout.pay') }}" class="space-y-6 lg:col-span-2" novalidate>
                    @csrf
                    <section class="rounded-2xl border border-[#3A302B] bg-[#201B18] p-5 md:p-7">
                        <h2 class="mb-6 font-serif text-2xl">Contact and delivery</h2>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="full_name" class="mb-2 block text-sm text-[#D4C5B9]">Full name</label>
                                <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" maxlength="120" required autocomplete="name"
                                    class="w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 py-3 text-sm text-[#F3EFEA] placeholder-[#81766F] focus:border-[#A8907D] focus:outline-none">
                                @error('full_name') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="mb-2 block text-sm text-[#D4C5B9]">Phone number</label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="30" required autocomplete="tel"
                                    class="w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 py-3 text-sm text-[#F3EFEA] placeholder-[#81766F] focus:border-[#A8907D] focus:outline-none">
                                @error('phone') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="address" class="mb-2 block text-sm text-[#D4C5B9]">Delivery address</label>
                                <textarea id="address" name="address" rows="3" maxlength="1000" required autocomplete="street-address"
                                    class="w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 py-3 text-sm text-[#F3EFEA] placeholder-[#81766F] focus:border-[#A8907D] focus:outline-none">{{ old('address') }}</textarea>
                                @error('address') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    <fieldset class="rounded-2xl border border-[#3A302B] bg-[#201B18] p-5 md:p-7">
                        <legend class="px-2 font-serif text-2xl">Payment method</legend>
                        <p class="mb-5 text-sm text-[#A89F95]">Choose a display option. No payment details are requested or processed.</p>
                        <div class="grid gap-3 sm:grid-cols-3">
                            @foreach ([
                                'qris' => 'QRIS / E-wallet',
                                'bank_transfer' => 'Bank transfer',
                                'card' => 'Credit card',
                            ] as $value => $label)
                                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-[#493C35] bg-[#171412] p-4 text-sm text-[#D4C5B9] transition hover:border-[#A8907D]">
                                    <input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'qris') === $value) required class="mt-0.5 accent-[#E8DCC4]">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method') <p class="mt-3 text-sm text-red-300">{{ $message }}</p> @enderror
                    </fieldset>

                    <button type="submit" class="w-full rounded-xl bg-[#E8DCC4] px-5 py-4 text-sm font-bold text-[#171412] transition hover:bg-white">Place order</button>
                </form>

                <aside class="h-fit rounded-2xl border border-[#3A302B] bg-[#201B18] p-6 lg:sticky lg:top-8">
                    <h2 class="font-serif text-2xl">Order summary</h2>
                    <div class="mt-6 space-y-4 border-b border-dashed border-[#5C504A] pb-6 text-sm">
                        @foreach ($checkoutItems as $item)
                            <div class="flex justify-between gap-4">
                                <div>
                                    <p class="text-[#F3EFEA]">{{ $item['product']->name }}</p>
                                    <p class="mt-1 text-xs text-[#A89F95]">Quantity: {{ $item['quantity'] }}</p>
                                </div>
                                <span class="shrink-0 text-[#D4C5B9]">Rp {{ number_format($item['lineTotal'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 flex justify-between gap-4 text-lg font-semibold">
                        <span>Total</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <p class="mt-3 text-xs leading-5 text-[#A89F95]">The total is a project preview. No tax, delivery fee, or real transaction is applied.</p>
                </aside>
            </main>
        @else
            <main class="mb-12 rounded-2xl border border-[#3A302B] bg-[#201B18] px-6 py-12 text-center">
                <h2 class="font-serif text-2xl">Your order is complete</h2>
                <p class="mt-3 text-sm text-[#A89F95]">No payment was charged. You can continue browsing the menu.</p>
                <a href="{{ route('pages.catalogue') }}" class="mt-6 inline-flex rounded-lg bg-[#E8DCC4] px-5 py-3 text-sm font-semibold text-[#171412] transition hover:bg-white">Continue shopping</a>
            </main>
        @endif
    </div>

    @if (is_array($orderConfirmation))
        <dialog data-order-confirmation aria-labelledby="order-confirmation-title" class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl border border-[#5C4335] bg-[#201B18] p-0 text-[#F3EFEA] shadow-2xl backdrop:bg-black/75">
            <div class="space-y-5 p-6 md:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#A89F95]">Order confirmed</p>
                        <h2 id="order-confirmation-title" class="mt-2 font-serif text-2xl">Thank you, {{ $orderConfirmation['full_name'] }}!</h2>
                    </div>
                    <form method="dialog">
                        <button type="submit" aria-label="Close confirmation" class="rounded-lg border border-[#493C35] px-3 py-2 text-sm text-[#D4C5B9] transition hover:bg-[#2A211C]">Close</button>
                    </form>
                </div>
                <p class="text-sm leading-6 text-[#D4C5B9]">Your order <span class="font-semibold text-[#E8DCC4]">{{ $orderConfirmation['number'] }}</span> is confirmed. No payment was made.</p>
                <div class="flex justify-between border-t border-[#3A302B] pt-4 text-sm">
                    <span class="text-[#A89F95]">Order total</span>
                    <span class="font-semibold">Rp {{ number_format($orderConfirmation['total'], 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('pages.catalogue') }}" class="block rounded-lg bg-[#E8DCC4] px-5 py-3 text-center text-sm font-semibold text-[#171412] transition hover:bg-white">Continue shopping</a>
            </div>
        </dialog>
    @endif
</body>
</html>
