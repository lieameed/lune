<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUNE - Your Order History</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        @keyframes fadeInSlideSlow {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-smooth {
            animation: fadeInSlideSlow 1.1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
    </style>
</head>
<body class="lune-page bg-[#120F0D] text-[#F3EFEA] antialiased min-h-screen flex flex-col selection:bg-[#4E382A] selection:text-white relative overflow-x-hidden">

    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[#634832]/5 blur-[120px] rounded-full pointer-events-none -z-10 border border-white/5"></div>
    <div class="absolute top-20 left-10 w-[800px] h-[800px] rounded-full border border-[#2A231F]/30 pointer-events-none -z-10"></div>

    <div class="lune-shell mx-auto flex w-full max-w-6xl flex-grow flex-col px-5 pt-5 pb-8 relative z-10 md:px-8">
        
        @include('components.storefront-navigation')

        <header class="mb-10 animate-fade-in-smooth delay-2">
            <h1 class="lune-title text-4xl md:text-5xl font-light tracking-wide mb-3">
                Your Order History
            </h1>
            <p class="text-sm text-[#A89F95] font-light">
                Lacak status pembuatan kue Anda secara langsung atau lihat riwayat pembelian sebelumnya.
            </p>
        </header>

        <main class="flex flex-col gap-8">
            @forelse ($orders as $order)
                <article class="bg-[#201B18] border border-[#2A231F] rounded-[2rem] p-8 hover:border-[#3E342F] transition duration-300 shadow-xl animate-fade-in-smooth delay-3">
                    <div class="flex justify-between items-start gap-4 mb-4">
                        <div>
                            <p class="text-[#F3EFEA] text-lg font-light mb-1">Order id : <span class="font-medium">#{{ $order['number'] }}</span></p>
                            <p class="text-[#A89F95] text-sm">Placed on {{ $order['placed_at'] }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-[#A89F95] text-sm mb-1">Total Amount</p>
                            <p class="text-[#F3EFEA] text-lg font-light">Rp {{ number_format($order['total'], 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="w-full border-t border-dashed border-[#3E342F] my-5"></div>

                    <div class="flex flex-col gap-3">
                        @foreach ($order['items'] as $item)
                            <div class="flex justify-between items-center gap-4 text-[#A89F95] text-sm">
                                <p>{{ $item['name'] }} (x{{ $item['quantity'] }})</p>
                                <p class="shrink-0">Rp {{ number_format($item['line_total'], 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="w-full border-t border-dashed border-[#3E342F] my-5"></div>

                    <div class="flex flex-wrap justify-between items-center gap-4 mt-2">
                        <p class="text-xl font-medium text-[#F3EFEA] tracking-wide">{{ str_replace('_', ' ', ucfirst($order['payment_method'])) }}</p>
                        <span class="px-6 py-2 border border-[#4E413B] text-[#A89F95] text-sm rounded-full">Order Confirmed</span>
                    </div>
                </article>
            @empty
                <section class="bg-[#1A1512] border border-[#2A231F] rounded-[2rem] p-8 text-center">
                    <h2 class="font-serif text-2xl text-[#F3EFEA]">No orders yet</h2>
                    <p class="mt-3 text-sm text-[#A89F95]">Completed orders will appear here after checkout.</p>
                    <a href="{{ route('pages.catalogue') }}" class="mt-6 inline-flex rounded-lg bg-[#E8DCC4] px-5 py-3 text-sm font-semibold text-[#171412] transition hover:bg-white">Browse the menu</a>
                </section>
            @endforelse
        </main>
    </div>

</body>
</html>