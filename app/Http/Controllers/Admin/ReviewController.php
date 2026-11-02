<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

/**
 * CRUD ULASAN  ->  menggunakan ELOQUENT (Model Review).
 */
class ReviewController extends Controller
{
    private function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,customer_id',
            'product_id'  => 'required|exists:products,product_id',
            'rating'      => 'required|integer|between:1,5',
            'comment'     => 'nullable|string|max:500',
        ];
    }

    private function messages(): array
    {
        return [
            'customer_id.required' => 'Customer wajib dipilih.',
            'product_id.required'  => 'Produk wajib dipilih.',
            'rating.required'      => 'Rating wajib diisi.',
            'rating.between'       => 'Rating harus antara 1 sampai 5.',
            'comment.max'          => 'Komentar maksimal 500 karakter.',
        ];
    }

    // READ (semua data) - with() = eager loading relasi agar tidak N+1 query
    public function index()
    {
        $data['dataReview'] = Review::with(['customer', 'product'])->latest()->get();
        return view('admin.review.index', $data);
    }

    public function create()
    {
        $data['dataCustomer'] = Customer::orderBy('first_name')->get();
        $data['dataProduct']  = Product::orderBy('name')->get();
        return view('admin.review.create', $data);
    }

    // CREATE - Model::create() memakai $fillable (mass assignment)
    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        Review::create($request->only(['customer_id', 'product_id', 'rating', 'comment']));

        return redirect()->route('review.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function edit(string $id)
    {
        $data['dataReview']   = Review::findOrFail($id);
        $data['dataCustomer'] = Customer::orderBy('first_name')->get();
        $data['dataProduct']  = Product::orderBy('name')->get();
        return view('admin.review.edit', $data);
    }

    // UPDATE - ambil model lalu ->update()
    public function update(Request $request, string $id)
    {
        $review = Review::findOrFail($id);

        $request->validate($this->rules(), $this->messages());

        $review->update($request->only(['customer_id', 'product_id', 'rating', 'comment']));

        return redirect()->route('review.index')->with('success', 'Perubahan Data Berhasil!');
    }

    // DELETE
    public function destroy(string $id)
    {
        Review::findOrFail($id)->delete();

        return redirect()->route('review.index')->with('success', 'Data berhasil dihapus');
    }
}
