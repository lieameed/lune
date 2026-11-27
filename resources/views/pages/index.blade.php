<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUNE - Homepage</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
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
        .delay-2 { animation-delay: 0.25s; }
        .delay-3 { animation-delay: 0.4s; }
        .delay-4 { animation-delay: 0.55s; }
    </style>
</head>
<body class="lune-page bg-[#171412] text-[#E8DCC4] font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-[#4E382A] selection:text-white relative overflow-x-hidden">

    <div class="absolute top-12 left-1/2 -translate-x-1/2 w-[500px] h-[220px] bg-[#634832]/20 blur-[120px] rounded-full pointer-events-none -z-10"></div>

    <div class="lune-shell mx-auto flex w-full max-w-6xl flex-grow flex-col justify-between px-5 py-5 relative z-10 md:px-8">
        
        @include('components.storefront-navigation')

        <header class="text-center my-3 animate-fade-in-smooth delay-2">
            <p class="text-[10px] uppercase tracking-[0.3em] text-[#A89F95] mb-2 font-medium">Est. 2026 • Freshly Baked</p>
            <h1 class="lune-title lune-hero-title text-3xl md:text-5xl font-serif tracking-wide leading-[1.15] mb-3 text-[#E8DCC4] max-w-3xl mx-auto">
                LUXURY CROISSANTS, ARTISANALLY CRAFTED.
            </h1>
            <p class="text-xs md:text-sm text-[#A89F95] max-w-xl mx-auto leading-relaxed">
                Experience the authentic taste of Parisian pastries, made with the finest organic butter and flour, baked fresh every morning just for you.
            </p>
        </header>

        <div class="max-w-4xl mx-auto w-full flex flex-col gap-4 my-2">

            <div class="rounded-3xl overflow-hidden shadow-2xl border border-[#352C27] bg-[#201B18] w-full h-[240px] md:h-[300px] animate-fade-in-smooth delay-3">
                <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&q=80&w=1200" alt="Luxury Croissants" class="w-full h-full object-cover hover:scale-105 transition duration-700">
            </div>

            <div class="bg-[#201B18] border border-[#352C27] rounded-2xl px-6 py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 animate-fade-in-smooth delay-4">
                <div>
                    <h2 class="text-base font-medium text-[#E8DCC4]">Something fresh is always in the oven.</h2>
                    <p class="mt-1 text-sm text-[#A89F95]">See the pastries and baked goods currently on our menu.</p>
                </div>
                <a href="{{ route('pages.catalogue') }}" class="inline-flex items-center rounded-md bg-[#E8DCC4] px-5 py-2.5 text-sm font-semibold text-[#171412] transition hover:bg-white">
                    Browse the menu
                </a>
            </div>

        </div>

        <div class="h-2"></div>

    </div>

</body>
</html>