<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUNE - Custom Request</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes fadeInSlideSlow {
            0% { opacity: 0; transform: translateY(15px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-smooth {
            animation: fadeInSlideSlow 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
    </style>
</head>
<body class="lune-page bg-[#1C1613] text-[#F3EFEA] font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-[#6A4A3A] selection:text-white relative overflow-x-hidden">

    <div class="absolute top-10 left-10 w-[400px] h-[400px] border border-[#2D231E]/20 rounded-full pointer-events-none -z-10"></div>
    <div class="absolute bottom-10 right-10 w-[500px] h-[500px] border border-[#2D231E]/20 rounded-full pointer-events-none -z-10"></div>

    <div class="lune-shell mx-auto flex w-full max-w-6xl flex-grow flex-col justify-between px-5 pt-5 pb-6 relative z-10 md:px-8">

        @include('components.storefront-navigation')

        <header class="text-center mb-8 animate-fade-in-smooth delay-1">
            <h1 class="lune-title text-2xl md:text-4xl font-light tracking-wide text-[#F3EFEA] font-serif">
                Design Your Dream Masterpiece
            </h1>
        </header>

        <main class="bg-[#201B18] border border-[#3A2E28] rounded-2xl p-6 md:p-10 shadow-2xl mb-10 animate-fade-in-smooth delay-2">
            
            <div class="mb-6 pb-4 border-b border-[#3A2E28]">
                <h2 class="text-sm font-semibold tracking-wide text-white">Event & Contact Details</h2>
            </div>

            @if (session('custom_order_sent_to'))
                <div role="status" class="mb-6 rounded-lg border border-[#5C4335] bg-[#201B18] px-4 py-3 text-sm text-[#E8DCC4]">
                    <p>Your custom order has been sent to {{ session('custom_order_sent_to') }}.</p>
                    <p class="mt-1 text-xs text-[#A89F95]">This is a confirmation preview; no email was actually sent.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('pages.reserve.submit') }}" class="space-y-6" novalidate>
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="full_name" class="block text-xs font-semibold text-white mb-2">Full Name</label>
                        <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" maxlength="120" required placeholder="e.g Charlotte Windsor" class="w-full bg-[#16110E] border border-[#16110E] rounded-lg px-4 py-3 text-xs text-white placeholder-[#A09893] focus:outline-none focus:border-[#6A4A3A] transition shadow-inner">
                        @error('full_name') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-white mb-2">Phone Number</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="30" required placeholder="e.g +62 812-xxxx-xxxx" class="w-full bg-[#16110E] border border-[#16110E] rounded-lg px-4 py-3 text-xs text-white placeholder-[#A09893] focus:outline-none focus:border-[#6A4A3A] transition shadow-inner">
                        @error('phone') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="email" class="block text-xs font-semibold text-white mb-2">Email Address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" required autocomplete="email" placeholder="e.g charlotte@example.com" class="w-full bg-[#16110E] border border-[#16110E] rounded-lg px-4 py-3 text-xs text-white placeholder-[#A09893] focus:outline-none focus:border-[#6A4A3A] transition shadow-inner">
                        @error('email') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="event_type" class="block text-xs font-semibold text-white mb-2">Event Type</label>
                        <div class="relative">
                            <select id="event_type" name="event_type" required class="w-full bg-[#16110E] border border-[#16110E] rounded-lg px-4 py-3 text-xs text-white focus:outline-none focus:border-[#6A4A3A] transition appearance-none">
                                <option value="" class="text-[#A09893]" disabled @selected(old('event_type') === null)>Pilih Jenis Acara</option>
                                <option value="wedding" class="text-white" @selected(old('event_type') === 'wedding')>Wedding Cake</option>
                                <option value="birthday" class="text-white" @selected(old('event_type') === 'birthday')>Birthday Cake</option>
                                <option value="custom_hamper" class="text-white" @selected(old('event_type') === 'custom_hamper')>Custom Hamper</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#A09893]">
                                <i data-feather="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                        @error('event_type') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="target_date" class="block text-xs font-semibold text-white mb-2">Target Date (Required H-3)</label>
                        <div class="relative">
                            <input id="target_date" name="target_date" type="date" value="{{ old('target_date') }}" min="{{ today()->addDays(3)->toDateString() }}" required class="w-full bg-[#16110E] border border-[#16110E] rounded-lg px-4 py-3 text-xs text-white placeholder-[#A09893] focus:outline-none focus:border-[#6A4A3A] transition shadow-inner">
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#A09893]">
                                <i data-feather="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                        @error('target_date') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-[#3A2E28]">
                    <div>
                        <label for="flavor" class="block text-xs font-semibold text-white mb-2">Base Flavor Preference</label>
                        <div class="relative">
                            <select id="flavor" name="flavor" required class="w-full bg-[#16110E] border border-[#16110E] rounded-lg px-4 py-3 text-xs text-white focus:outline-none focus:border-[#6A4A3A] transition appearance-none">
                                <option value="" class="text-[#A09893]" disabled @selected(old('flavor') === null)>Pilih Rasa Utama</option>
                                <option value="dark_chocolate" class="text-white" @selected(old('flavor') === 'dark_chocolate')>Valrhona Dark Chocolate</option>
                                <option value="vanilla" class="text-white" @selected(old('flavor') === 'vanilla')>French Vanilla Bean</option>
                                <option value="matcha" class="text-white" @selected(old('flavor') === 'matcha')>Matcha Green Tea</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#A09893]">
                                <i data-feather="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                        @error('flavor') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="portions" class="block text-xs font-semibold text-white mb-2">Estimated Portions / Size</label>
                        <input id="portions" name="portions" type="text" value="{{ old('portions') }}" maxlength="120" required placeholder="e.g Untuk 20-30 orang / 3 Tiers" class="w-full bg-[#16110E] border border-[#16110E] rounded-lg px-4 py-3 text-xs text-white placeholder-[#A09893] focus:outline-none focus:border-[#6A4A3A] transition shadow-inner">
                        @error('portions') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                    <div>
                        <label for="description" class="block text-xs font-semibold text-white mb-2">Description</label>
                        <textarea id="description" name="description" rows="5" maxlength="2000" required class="w-full bg-[#16110E] border border-[#16110E] rounded-lg p-4 text-xs text-white placeholder-[#A09893] focus:outline-none focus:border-[#6A4A3A] transition shadow-inner resize-none">{{ old('description') }}</textarea>
                        @error('description') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-white mb-2">Reference Image</label>
                        <div class="w-full h-[132px] bg-[#16110E] border border-dashed border-[#4A3D36] rounded-lg flex items-center justify-center cursor-pointer hover:border-[#6A4A3A] transition group">
                            <span class="text-2xl text-[#A09893] group-hover:text-white transition">+</span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end border-t border-[#3A2E28] pt-5">
                    <button type="submit" class="rounded-lg bg-[#E8DCC4] px-5 py-3 text-sm font-semibold text-[#171412] transition hover:bg-white">Send Request</button>
                </div>
            </form>
        </main>

    </div>

</body>
</html>