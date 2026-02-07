<?php

namespace App\Http\Controllers;

use App\Domain\Admin\Content\Product\Product;
use App\Domain\Admin\Content\Subscription\SubscriptionRequest;
use App\Domain\Admin\Content\Subscription\Request\StoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Show subscription form
     */
    public function create($productId)
    {
        $product = Product::find($productId);

        if (!$product) {
            abort(404, 'Paket tidak ditemukan');
        }

        $user = Auth::user();

        return view('subscription.create', [
            'product' => $product,
            'user' => $user,
        ]);
    }

    /**
     * Store subscription request
     */
    public function store(StoreRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        SubscriptionRequest::create($validated);

        return redirect()->route('subscription.success')->with('success', 'Pengajuan langganan berhasil dikirim!');
    }

    /**
     * Show success page
     */
    public function success()
    {
        return view('subscription.success');
    }
}
