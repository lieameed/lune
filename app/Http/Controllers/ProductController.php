<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $productData = $request->safe()->except(['image', 'is_new']);

        if ($request->hasFile('image')) {
            $productData['image_path'] = $request->file('image')->store('products', 'public');
        }

        $productData['is_new'] = $request->boolean('is_new');
        $request->user()->products()->create($productData);

        return redirect()
            ->route('pages.catalogue')
            ->with('status', 'Your menu item has been published.');
    }
}
