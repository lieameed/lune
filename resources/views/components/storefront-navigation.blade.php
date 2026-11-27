<nav class="lune-nav relative left-1/2 mb-10 flex w-screen max-w-6xl -translate-x-1/2 flex-wrap items-center justify-between gap-5 border-b border-[#3A302B] px-5 py-5 md:px-8">
    @php($cartCount = array_sum(session('cart', [])))

    <a href="{{ route('pages.index') }}" class="flex items-center gap-3 text-[#F3EFEA] no-underline">
        <img src="{{ asset('img/lune-icon.png') }}" alt="" class="h-10 w-10 object-contain">
        <span class="text-sm font-medium uppercase tracking-[0.2em]">LUNE</span>
    </a>

    <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-[#A89F95]">
        <a href="{{ route('pages.index') }}" @class(['text-[#F3EFEA]' => request()->routeIs('pages.index'), 'hover:text-white'])>Home</a>
        <a href="{{ route('pages.catalogue') }}" @class(['text-[#F3EFEA]' => request()->routeIs('pages.catalogue'), 'hover:text-white'])>Menu</a>
        <a href="{{ route('pages.about-us') }}" @class(['text-[#F3EFEA]' => request()->routeIs('pages.about-us'), 'hover:text-white'])>Our story</a>
        <a href="{{ route('pages.reserve') }}" @class(['text-[#F3EFEA]' => request()->routeIs('pages.reserve'), 'hover:text-white'])>Custom orders</a>
        <a href="{{ route('pages.history') }}" @class(['text-[#F3EFEA]' => request()->routeIs('pages.history'), 'hover:text-white'])>Orders</a>
        <a href="{{ route('pages.cart') }}" @class(['text-[#F3EFEA]' => request()->routeIs('pages.cart'), 'hover:text-white'])>
            Cart
            @if ($cartCount > 0)
                <span class="ml-1 rounded-full bg-[#E8DCC4] px-2 py-0.5 text-xs font-semibold text-[#171412]" aria-label="{{ $cartCount }} items">{{ $cartCount }}</span>
            @endif
        </a>
        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('pages.add') }}" @class(['text-[#F3EFEA]' => request()->routeIs('pages.add'), 'hover:text-white'])>Add menu item</a>
            @endif
        @endauth
    </div>

    <div class="flex items-center gap-3">
        @auth
            <span class="hidden text-sm text-[#A89F95] sm:inline">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-md border border-[#5C4335] px-4 py-2 text-sm text-[#F3EFEA] transition hover:bg-[#2A211C]">Log out</button>
            </form>
        @else
            <a href="{{ route('pages.login') }}" class="rounded-md border border-[#5C4335] px-4 py-2 text-sm text-[#F3EFEA] transition hover:bg-[#2A211C]">Log in</a>
            <a href="{{ route('pages.signup') }}" class="rounded-md bg-[#E8DCC4] px-4 py-2 text-sm font-medium text-[#171412] transition hover:bg-white">Sign up</a>
        @endauth
    </div>
</nav>
