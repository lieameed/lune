<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomOrderRequest;
use Illuminate\Http\RedirectResponse;

class CustomOrderController extends Controller
{
    public function store(CustomOrderRequest $request): RedirectResponse
    {
        return redirect()
            ->route('pages.reserve')
            ->with('custom_order_sent_to', $request->validated('email'));
    }
}
