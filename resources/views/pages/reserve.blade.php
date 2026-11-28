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

            <form method="POST" action="{{ route('pages.reserve.submit') }}" enctype="multipart/form-data" class="space-y-6" novalidate>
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
                        <label id="event_type-label" for="event_type" class="block text-xs font-semibold text-white mb-2">Event Type</label>
                        <div class="relative" data-custom-select>
                            <select id="event_type" name="event_type" data-select-native required class="h-11 w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 text-sm text-white transition focus:border-[#A8907D] focus:outline-none">
                                <option value="" class="text-[#A09893]" disabled @selected(old('event_type') === null)>Pilih Jenis Acara</option>
                                <option value="wedding" class="text-white" @selected(old('event_type') === 'wedding')>Wedding Cake</option>
                                <option value="birthday" class="text-white" @selected(old('event_type') === 'birthday')>Birthday Cake</option>
                                <option value="custom_hamper" class="text-white" @selected(old('event_type') === 'custom_hamper')>Custom Hamper</option>
                            </select>
                            <button id="event_type-trigger" type="button" data-select-trigger role="combobox" aria-labelledby="event_type-label event_type-value" aria-haspopup="listbox" aria-controls="event_type-options" aria-expanded="false" aria-required="true"
                                class="hidden h-11 w-full items-center justify-between rounded-lg border border-[#493C35] bg-[#171412] px-4 text-left text-sm text-[#F3EFEA] transition hover:border-[#6A4A3A] focus:border-[#A8907D] focus:outline-none focus:ring-2 focus:ring-[#A8907D]/30">
                                <span id="event_type-value" data-select-value class="text-[#A09893]">Pilih Jenis Acara</span>
                                <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" class="size-4 shrink-0 text-[#A89F95]">
                                    <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                </svg>
                            </button>
                            <div id="event_type-options" data-select-options role="listbox" aria-labelledby="event_type-label"
                                class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-60 overflow-y-auto rounded-xl border border-[#493C35] bg-[#201B18] p-1.5 shadow-2xl"></div>
                        </div>
                        @error('event_type') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label id="target-date-label" for="target_date" class="block text-xs font-semibold text-white mb-2">Target Date (Required H-3)</label>
                        <div class="relative" data-date-picker>
                            <input id="target_date" name="target_date" type="date" data-date-native value="{{ old('target_date') }}" min="{{ today()->addDays(3)->toDateString() }}" required class="h-11 w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 text-sm text-white transition focus:border-[#A8907D] focus:outline-none">
                            <button id="target-date-trigger" type="button" data-date-trigger aria-labelledby="target-date-label target-date-value" aria-haspopup="dialog" aria-controls="target-date-calendar" aria-expanded="false"
                                class="hidden h-11 w-full items-center justify-between rounded-lg border border-[#493C35] bg-[#171412] px-4 text-left text-sm text-[#F3EFEA] transition hover:border-[#6A4A3A] focus:border-[#A8907D] focus:outline-none focus:ring-2 focus:ring-[#A8907D]/30">
                                <span id="target-date-value" data-date-value class="text-[#A09893]">Choose a date</span>
                                <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" class="size-4 shrink-0 text-[#A89F95]">
                                    <rect x="2.5" y="3.5" width="11" height="10" rx="1.5" stroke="currentColor" stroke-width="1.3" />
                                    <path d="M5 2v3M11 2v3M2.5 6.5h11" stroke="currentColor" stroke-linecap="round" stroke-width="1.3" />
                                </svg>
                            </button>
                            <div id="target-date-calendar" data-date-calendar role="dialog" aria-label="Choose a target date"
                                class="absolute left-0 top-full z-30 mt-2 hidden w-80 max-w-[calc(100vw-2.5rem)] rounded-2xl border border-[#493C35] bg-[#201B18] p-4 shadow-2xl">
                                <div class="mb-4 flex items-center justify-between gap-3">
                                    <button type="button" data-calendar-prev aria-label="Previous month" class="flex size-9 items-center justify-center rounded-lg text-[#D4C5B9] transition hover:bg-[#2A211C] hover:text-[#F3EFEA] focus-visible:outline-2 focus-visible:outline-[#E8DCC4] disabled:cursor-not-allowed disabled:opacity-40">
                                        <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" class="size-4">
                                            <path d="m10 3-5 5 5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                        </svg>
                                    </button>
                                    <p data-calendar-month class="text-sm font-semibold text-[#F3EFEA]" aria-live="polite"></p>
                                    <button type="button" data-calendar-next aria-label="Next month" class="flex size-9 items-center justify-center rounded-lg text-[#D4C5B9] transition hover:bg-[#2A211C] hover:text-[#F3EFEA] focus-visible:outline-2 focus-visible:outline-[#E8DCC4]">
                                        <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" class="size-4">
                                            <path d="m6 3 5 5-5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                        </svg>
                                    </button>
                                </div>
                                <div aria-hidden="true" class="mb-1 grid grid-cols-7 text-center text-[11px] font-medium text-[#81766F]">
                                    <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                                </div>
                                <div data-calendar-days role="group" aria-label="Calendar days" class="grid grid-cols-7 gap-1"></div>
                                <p class="mt-3 border-t border-[#3A302B] pt-3 text-xs text-[#A89F95]">
                                    Earliest available: <span data-calendar-min-date class="font-medium text-[#D4C5B9]"></span>
                                </p>
                            </div>
                        </div>
                        @error('target_date') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-[#3A2E28]">
                    <div>
                        <label id="flavor-label" for="flavor" class="block text-xs font-semibold text-white mb-2">Base Flavor Preference</label>
                        <div class="relative" data-custom-select>
                            <select id="flavor" name="flavor" data-select-native required class="h-11 w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 text-sm text-white transition focus:border-[#A8907D] focus:outline-none">
                                <option value="" class="text-[#A09893]" disabled @selected(old('flavor') === null)>Pilih Rasa Utama</option>
                                <option value="dark_chocolate" class="text-white" @selected(old('flavor') === 'dark_chocolate')>Valrhona Dark Chocolate</option>
                                <option value="vanilla" class="text-white" @selected(old('flavor') === 'vanilla')>French Vanilla Bean</option>
                                <option value="matcha" class="text-white" @selected(old('flavor') === 'matcha')>Matcha Green Tea</option>
                            </select>
                            <button id="flavor-trigger" type="button" data-select-trigger role="combobox" aria-labelledby="flavor-label flavor-value" aria-haspopup="listbox" aria-controls="flavor-options" aria-expanded="false" aria-required="true"
                                class="hidden h-11 w-full items-center justify-between rounded-lg border border-[#493C35] bg-[#171412] px-4 text-left text-sm text-[#F3EFEA] transition hover:border-[#6A4A3A] focus:border-[#A8907D] focus:outline-none focus:ring-2 focus:ring-[#A8907D]/30">
                                <span id="flavor-value" data-select-value class="text-[#A09893]">Pilih Rasa Utama</span>
                                <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" class="size-4 shrink-0 text-[#A89F95]">
                                    <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" />
                                </svg>
                            </button>
                            <div id="flavor-options" data-select-options role="listbox" aria-labelledby="flavor-label"
                                class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-60 overflow-y-auto rounded-xl border border-[#493C35] bg-[#201B18] p-1.5 shadow-2xl"></div>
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
                        <label for="reference_image" class="block text-xs font-semibold text-white mb-2">Reference Image (Optional)</label>
                        <input id="reference_image" name="reference_image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="reference-image-help"
                            class="sr-only" data-reference-image>
                        <label for="reference_image" class="group flex min-h-[132px] w-full cursor-pointer items-center justify-center rounded-xl border border-dashed border-[#493C35] bg-[#171412] p-4 text-center transition hover:border-[#A8907D] focus-within:ring-2 focus-within:ring-[#A8907D]/40">
                            <span id="reference-image-prompt" class="flex flex-col items-center gap-2">
                                <span class="flex size-10 items-center justify-center rounded-full bg-[#2A211C] text-[#D4C5B9] transition group-hover:text-[#F3EFEA]">
                                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" class="size-5">
                                        <path d="M10 13V3m0 0L6.5 6.5M10 3l3.5 3.5M4 12.5v3A1.5 1.5 0 0 0 5.5 17h9a1.5 1.5 0 0 0 1.5-1.5v-3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" />
                                    </svg>
                                </span>
                                <span class="text-sm font-medium text-[#D4C5B9] transition group-hover:text-[#F3EFEA]">Choose a reference image</span>
                                <span id="reference-image-help" class="text-xs text-[#81766F]">JPG, PNG, or WebP · up to 4 MB</span>
                            </span>
                            <span id="reference-image-selected" class="hidden items-center gap-4 text-left">
                                <img id="reference-image-preview" alt="Selected reference image preview" class="hidden size-20 rounded-lg border border-[#493C35] object-cover">
                                <span class="min-w-0">
                                    <span id="reference-image-name" role="status" aria-live="polite" class="block max-w-48 truncate text-sm font-medium text-[#F3EFEA]"></span>
                                    <span class="mt-1 block text-xs text-[#A89F95]">Click to change image</span>
                                </span>
                            </span>
                        </label>
                        @error('reference_image') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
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