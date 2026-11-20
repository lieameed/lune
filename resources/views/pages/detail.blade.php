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
            <a href="{{ route('pages.catalogue') }}" class="mb-6 inline-flex items-center gap-2 text-sm text-[#A89F95] transition hover:text-[#F3EFEA] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#E8DCC4]">
                <span aria-hidden="true">&larr;</span>
                Back to menu
            </a>

            <div class="grid gap-8 lg:grid-cols-2 lg:items-start">
                <div class="overflow-hidden rounded-2xl border border-[#3A302B] bg-[#201B18]">
                    @if ($product->image_path)
                        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" data-product-image class="h-80 w-full bg-[#171412] object-contain sm:h-[440px]">
                    @else
                        <div class="flex h-80 items-center justify-center bg-[#2A211C] text-sm text-[#A89F95] sm:h-[440px]">Fresh from our kitchen</div>
                    @endif
                </div>

                <section class="space-y-5">
                    <div class="flex flex-wrap items-center gap-3">
                        <p class="text-xs font-medium uppercase tracking-[0.18em] text-[#A89F95]">{{ $product->category }}</p>
                        @if ($product->is_new)
                            <span class="rounded-full border border-[#5C4335] px-2.5 py-1 text-[11px] font-medium text-[#E8DCC4]">New</span>
                        @endif
                    </div>

                    <h1 class="lune-title font-serif text-3xl font-medium md:text-4xl">{{ $product->name }}</h1>
                    <p class="text-lg font-semibold text-[#E8DCC4]">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                    <div class="border-t border-[#3A302B] pt-5">
                        <h2 class="mb-2 text-sm font-semibold text-[#F3EFEA]">About this bake</h2>
                        <p class="text-sm leading-7 text-[#A89F95]">{{ $product->description }}</p>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
