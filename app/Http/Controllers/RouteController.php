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
        $filters = $request->validate([
            'category' => ['sometimes', 'string', 'max:80'],
            'search' => ['sometimes', 'string', 'max:100'],
        ]);
        $selectedCategory = $filters['category'] ?? '';
        $searchTerm = trim($filters['search'] ?? '');
        $products = Product::query()
            ->when($selectedCategory !== '', fn (Builder $query): Builder => $query->where('category', $selectedCategory))
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): Builder {
                return $query->where(function (Builder $query) use ($searchTerm): void {
                    $query->where('name', 'like', "%{$searchTerm}%")
                        ->orWhere('category', 'like', "%{$searchTerm}%")
                        ->orWhere('description', 'like', "%{$searchTerm}%");
                });
            })
            ->latest()
            ->get();

        return view('pages.catalogue', [
            'products' => $products,
            'categories' => Product::query()->distinct()->orderBy('category')->pluck('category'),
            'selectedCategory' => $selectedCategory !== '' ? $selectedCategory : null,
            'searchTerm' => $searchTerm,
        ]);
    }

    public function aboutUs(): View
    {
        return view('pages.about-us');
    }

    public function detail(Product $product): View
    {
        $relatedProducts = Product::query()
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->latest()
            ->limit(3)
            ->get();

        return view('pages.detail', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function reserve(): View
    {
        return view('pages.reserve');
    }

    public function history(): View
    {
        $orders = session('order_history', []);

        return view('pages.history', [
            'orders' => is_array($orders) ? $orders : [],
        ]);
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
}
