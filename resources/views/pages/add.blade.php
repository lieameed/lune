<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUNE - Add menu item</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lune-page min-h-screen bg-[#171412] text-[#F3EFEA] antialiased">
    <div class="lune-shell mx-auto w-full max-w-6xl px-5 py-5 md:px-8">
        @include('components.storefront-navigation')

        <header class="mb-8 max-w-2xl">
            <p class="mb-2 text-xs font-medium uppercase tracking-[0.2em] text-[#A89F95]">Owner workspace</p>
            <h1 class="lune-title mb-3 font-serif text-3xl font-medium md:text-4xl">Publish a menu item</h1>
            <p class="text-sm leading-6 text-[#A89F95]">Add a product to the public catalogue. It will be visible as soon as it is published.</p>
        </header>

        <main class="mb-12 rounded-2xl border border-[#3A302B] bg-[#201B18] p-5 md:p-8">
            <form action="{{ route('pages.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 md:grid-cols-2" novalidate>
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-[#F3EFEA]">Product name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="120" required
                        class="w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 py-3 text-sm text-[#F3EFEA] placeholder-[#81766F] focus:border-[#A8907D] focus:outline-none"
                        placeholder="e.g. Almond croissant">
                    @error('name') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category" class="mb-2 block text-sm font-medium text-[#F3EFEA]">Category</label>
                    <input id="category" name="category" type="text" value="{{ old('category') }}" maxlength="80" required
                        class="w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 py-3 text-sm text-[#F3EFEA] placeholder-[#81766F] focus:border-[#A8907D] focus:outline-none"
                        placeholder="e.g. Croissants">
                    @error('category') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="price" class="mb-2 block text-sm font-medium text-[#F3EFEA]">Price (IDR)</label>
                    <input id="price" name="price" type="number" value="{{ old('price') }}" min="0" max="99999999.99" step="0.01" required
                        class="w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 py-3 text-sm text-[#F3EFEA] placeholder-[#81766F] focus:border-[#A8907D] focus:outline-none"
                        placeholder="45000">
                    @error('price') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="image" class="mb-2 block text-sm font-medium text-[#F3EFEA]">Product photo <span class="font-normal text-[#A89F95]">(required)</span></label>
                    <div class="flex flex-wrap items-center gap-3">
                        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp" aria-describedby="image-hint" required
                            class="peer sr-only">
                        <label for="image" class="inline-flex cursor-pointer items-center rounded-lg border border-[#5C4335] bg-[#2A211C] px-4 py-3 text-sm font-medium text-[#F3EFEA] transition hover:border-[#A8907D] hover:bg-[#342922] peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#E8DCC4]">
                            Choose a photo
                        </label>
                        <span id="image-name" aria-live="polite" class="text-sm text-[#A89F95]">No photo selected</span>
                    </div>
                    <p id="image-hint" class="mt-2 text-xs text-[#81766F]">Choose a required JPG, PNG, or WebP image.</p>
                    <img id="image-preview" alt="Selected product photo preview" class="mt-3 hidden max-h-56 rounded-lg border border-[#3A302B] object-contain">
                    @error('image') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-medium text-[#F3EFEA]">Description</label>
                    <textarea id="description" name="description" rows="4" maxlength="2000" required
                        class="w-full rounded-lg border border-[#493C35] bg-[#171412] px-4 py-3 text-sm text-[#F3EFEA] placeholder-[#81766F] focus:border-[#A8907D] focus:outline-none"
                        placeholder="Describe the flavour, ingredients, or serving size.">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-2 text-sm text-red-300">{{ $message }}</p> @enderror
                </div>

                <label for="is_new" class="flex items-start gap-3 text-sm text-[#D4C5B9] md:col-span-2">
                    <input id="is_new" name="is_new" type="checkbox" value="1" @checked(old('is_new')) class="mt-0.5 accent-[#A8907D]">
                    <span>Mark this as a new menu item</span>
                </label>

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#3A302B] pt-5 md:col-span-2">
                    <a href="{{ route('pages.catalogue') }}" class="rounded-md border border-[#5C4335] px-5 py-2.5 text-sm text-[#F3EFEA] transition hover:bg-[#2A211C]">Cancel</a>
                    <button type="submit" class="rounded-md bg-[#E8DCC4] px-5 py-2.5 text-sm font-semibold text-[#171412] transition hover:bg-white">Publish to catalogue</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
