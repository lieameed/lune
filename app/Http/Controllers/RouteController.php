<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function index(): View
    {
        return view('pages.index');
    }

    public function catalogue(Request $request): View
    {
        $selectedCategory = $request->validate([
            'category' => ['sometimes', 'string', 'max:80'],
        ])['category'] ?? '';
        $products = Product::query()
            ->when($selectedCategory !== '', fn (Builder $query): Builder => $query->where('category', $selectedCategory))
            ->latest()
            ->get();

        return view('pages.catalogue', [
            'products' => $products,
            'categories' => Product::query()->distinct()->orderBy('category')->pluck('category'),
            'selectedCategory' => $selectedCategory !== '' ? $selectedCategory : null,
        ]);
    }

    public function aboutUs(): View
    {
        return view('pages.about-us');
    }

    public function detail(Product $product): View
    {
        return view('pages.detail', [
            'product' => $product,
        ]);
    }

    public function checkout(): View
    {
        return view('pages.check-out');
    }

    public function reserve(): View
    {
        return view('pages.reserve');
    }

    public function history(): View
    {
        return view('pages.history');
    }

    public function add(): View
    {
        return view('pages.add');
    }

    public function login(): View
    {
        return view('pages.login');
    }

    public function signUp(): View
    {
        return view('pages.sign-up');
    }

    public function cart(): View
    {
        return view('pages.cart');
    }
}
