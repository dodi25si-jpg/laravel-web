<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Pesanan milik pelanggan yang sedang login.
 * Pelanggan hanya bisa melihat & membatalkan pesanannya sendiri.
 */
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $customer = $request->user()->customerProfile();

        $base = DB::table('orders')->where('customer_id', $customer->customer_id);

        $data['stat'] = [
            'total'  => (clone $base)->count(),
            'active' => (clone $base)->whereIn('status', ['Pending', 'Diproses'])->count(),
            'done'   => (clone $base)->where('status', 'Selesai')->count(),
        ];

        $data['dataOrder'] = DB::table('orders')
            ->join('products', 'orders.product_id', '=', 'products.product_id')
            ->where('orders.customer_id', $customer->customer_id)
            ->select(
                'orders.order_id', 'orders.product_id', 'orders.quantity', 'orders.total_price',
                'orders.status', 'orders.order_date', 'products.name as product_name'
            )
            ->orderByDesc('orders.order_id')
            ->paginate(6);

        // Produk yang sudah diulas pelanggan ini (untuk menyembunyikan tombol "Beri ulasan")
        $data['reviewed'] = Review::where('customer_id', $customer->customer_id)
            ->pluck('product_id')
            ->all();

        return view('customer.orders', $data);
    }

    /** Buat pesanan baru (POST /pesan). */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,product_id',
            'quantity'   => 'required|integer|min:1|max:20',
        ], [
            'product_id.required' => 'Menu belum dipilih.',
            'product_id.exists'   => 'Menu tidak ditemukan.',
            'quantity.required'   => 'Jumlah pesanan wajib diisi.',
            'quantity.integer'    => 'Jumlah pesanan harus berupa angka.',
            'quantity.min'        => 'Jumlah pesanan minimal 1.',
            'quantity.max'        => 'Jumlah pesanan maksimal 20 per transaksi.',
        ]);

        $customer = $request->user()->customerProfile();
        $qty      = (int) $request->quantity;

        try {
            DB::transaction(function () use ($request, $customer, $qty) {
                // lockForUpdate: cegah stok dipakai dua pesanan sekaligus
                $product = Product::lockForUpdate()->findOrFail($request->product_id);

                if ($product->stock < $qty) {
                    throw new RuntimeException(
                        $product->stock > 0
                            ? "Stok {$product->name} hanya tersisa {$product->stock}."
                            : "Maaf, {$product->name} sedang habis."
                    );
                }

                $product->decrement('stock', $qty);

                DB::table('orders')->insert([
                    'customer_id' => $customer->customer_id,
                    'product_id'  => $product->product_id,
                    'quantity'    => $qty,
                    'total_price' => $product->price * $qty,
                    'status'      => 'Pending',
                    'order_date'  => now()->toDateString(),
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('customer.orders')
            ->with('success', 'Pesanan berhasil dibuat! Admin akan segera memprosesnya.');
    }

    /** Batalkan pesanan (hanya status Pending, hanya milik sendiri). */
    public function cancel(Request $request, string $id)
    {
        $customer = $request->user()->customerProfile();

        $order = DB::table('orders')
            ->where('order_id', $id)
            ->where('customer_id', $customer->customer_id)
            ->first();

        abort_if(! $order, 404);

        if ($order->status !== 'Pending') {
            return back()->with('error', 'Hanya pesanan berstatus Pending yang bisa dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            DB::table('orders')->where('order_id', $order->order_id)
                ->update(['status' => 'Dibatalkan', 'updated_at' => now()]);

            // Kembalikan stok
            DB::table('products')->where('product_id', $order->product_id)
                ->increment('stock', $order->quantity);
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
