<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Data ringkas pesanan untuk notifikasi langsung (dicek berkala oleh browser). */
class OrderFeedController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return response()->json(DB::table('orders')
            ->join('products', 'orders.product_id', '=', 'products.product_id')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('orders.customer_id', $user->customerProfile()->customer_id))
            ->orderByDesc('orders.order_id')
            ->limit(30)
            ->get(['orders.order_id as id', 'orders.status', 'products.name']));
    }
}
