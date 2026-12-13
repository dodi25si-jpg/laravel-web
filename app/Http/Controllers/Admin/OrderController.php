<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderStatusUpdated;
use Throwable;

/**
 * CRUD PESANAN  ->  menggunakan QUERY BUILDER (DB::table), TANPA Model.
 */
class OrderController extends Controller
{
    private const STATUSES = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];

    private function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,customer_id',
            'product_id'  => 'required|exists:products,product_id',
            'quantity'    => 'required|integer|min:1',
            'order_date'  => 'required|date',
            'status'      => 'required|in:' . implode(',', self::STATUSES),
        ];
    }

    private function messages(): array
    {
        return [
            'customer_id.required' => 'Customer wajib dipilih.',
            'product_id.required'  => 'Produk wajib dipilih.',
            'quantity.required'    => 'Jumlah wajib diisi.',
            'quantity.min'         => 'Jumlah minimal 1.',
            'order_date.required'  => 'Tanggal pesanan wajib diisi.',
            'status.in'            => 'Status tidak valid.',
        ];
    }

    // Data untuk dropdown di form create/edit
    private function formData(): array
    {
        return [
            'dataCustomer' => DB::table('customers')->orderBy('first_name')->get(),
            'dataProduct'  => DB::table('products')->orderBy('name')->get(),
            'statuses'     => self::STATUSES,
        ];
    }

    // READ - JOIN 3 tabel (orders, customers, products) dengan Query Builder
    public function index()
    {
        $data['dataOrder'] = DB::table('orders')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->join('products', 'orders.product_id', '=', 'products.product_id')
            ->select(
                'orders.*',
                'customers.first_name',
                'customers.last_name',
                'products.name as product_name'
            )
            ->orderByDesc('orders.order_id')
            ->get();

        return view('admin.order.index', $data);
    }

    public function create()
    {
        return view('admin.order.create', $this->formData());
    }

    // CREATE - insert() ; total_price dihitung di server (harga produk x jumlah)
    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        $product = DB::table('products')->where('product_id', $request->product_id)->first();

        DB::table('orders')->insert([
            'customer_id' => $request->customer_id,
            'product_id'  => $request->product_id,
            'quantity'    => $request->quantity,
            'total_price' => $product->price * $request->quantity,
            'status'      => $request->status,
            'order_date'  => $request->order_date,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->route('order.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function edit(string $id)
    {
        $order = DB::table('orders')->where('order_id', $id)->first();
        abort_if(! $order, 404);

        return view('admin.order.edit', $this->formData() + ['dataOrder' => $order]);
    }

    // UPDATE - where()->update()
    public function update(Request $request, string $id)
    {
        $oldOrder = DB::table('orders')->where('order_id', $id)->first();
        abort_if(! $oldOrder, 404);

        $request->validate($this->rules(), $this->messages());

        $product = DB::table('products')->where('product_id', $request->product_id)->first();

        DB::table('orders')->where('order_id', $id)->update([
            'customer_id' => $request->customer_id,
            'product_id'  => $request->product_id,
            'quantity'    => $request->quantity,
            'total_price' => $product->price * $request->quantity,
            'status'      => $request->status,
            'order_date'  => $request->order_date,
            'updated_at'  => now(),
        ]);

        // EMAIL #2 (kondisi custom): kirim email ke pelanggan HANYA jika status pesanan berubah.
        if ($oldOrder->status !== $request->status) {
            $this->notifyStatusChanged($id, $oldOrder->status, $request->status);
        }

        return redirect()->route('order.index')->with('success', 'Perubahan Data Berhasil!');
    }

    // Kirim email perubahan status ke pelanggan pemilik pesanan.
    // Kegagalan SMTP hanya dicatat di log, update pesanan tetap berhasil.
    private function notifyStatusChanged(string $id, string $oldStatus, string $newStatus): void
    {
        try {
            $order = DB::table('orders')
                ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
                ->join('products', 'orders.product_id', '=', 'products.product_id')
                ->where('orders.order_id', $id)
                ->select('orders.*', 'customers.first_name', 'customers.last_name',
                         'customers.email', 'products.name as product_name')
                ->first();

            Notification::route('mail', [$order->email => trim($order->first_name.' '.$order->last_name)])
                ->notify(new OrderStatusUpdated(
                    trim($order->first_name.' '.$order->last_name),
                    $order->order_id,
                    $order->product_name,
                    $order->quantity,
                    $order->total_price,
                    $oldStatus,
                    $newStatus,
                ));
        } catch (Throwable $e) {
            report($e);
        }
    }

    // DELETE - where()->delete()
    public function destroy(string $id)
    {
        $deleted = DB::table('orders')->where('order_id', $id)->delete();
        abort_if(! $deleted, 404);

        return redirect()->route('order.index')->with('success', 'Data berhasil dihapus');
    }
}
