<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductController extends Controller
{
    /** Batas jumlah gambar per produk. */
    private const MAX_IMAGES = 5;

    private function messages(): array
    {
        return [
            'images.array'    => 'Format upload gambar tidak valid.',
            'images.max'      => 'Maksimal '.self::MAX_IMAGES.' gambar per upload.',
            'images.*.image'  => 'Setiap file harus berupa gambar.',
            'images.*.mimes'  => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'images.*.max'    => 'Ukuran tiap gambar maksimal 2 MB.',
        ];
    }

    public function index()
    {
        $data['dataProduct'] = Product::with(['category', 'images'])->get();
        return view('admin.product.index', $data);
    }

    public function create()
    {
        $data['dataCategory'] = Category::orderBy('name')->get();
        return view('admin.product.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'name'        => 'required|string|max:150',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            // MULTIPLE UPLOAD: 'images' berupa array, setiap elemen divalidasi dengan 'images.*'
            'images'      => 'nullable|array|max:'.self::MAX_IMAGES,
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ], $this->messages());

        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, &$storedPaths) {
                $product = Product::create([
                    'category_id' => $request->category_id,
                    'name'        => $request->name,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                ]);

                // Loop semua file: file -> storage, path -> 1 baris product_images
                foreach ($request->file('images', []) as $file) {
                    $path = $file->store('product-images', 'public');
                    $storedPaths[] = $path;

                    $product->images()->create(['path' => $path]);
                }
            });
        } catch (Throwable $e) {
            report($e);

            // Rollback DB tidak menghapus file fisik, jadi dibersihkan manual
            Storage::disk('public')->delete($storedPaths);

            return back()->withInput()->with('error', 'Data produk gagal disimpan, silakan coba lagi.');
        }

        return redirect()->route('product.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function edit(string $id)
    {
        $data['dataProduct'] = Product::with('images')->findOrFail($id);
        $data['dataCategory'] = Category::orderBy('name')->get();
        return view('admin.product.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::with('images')->findOrFail($id);

        $request->validate([
            'category_id'     => 'required|exists:categories,category_id',
            'name'            => 'required|string|max:150',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'images'          => 'nullable|array|max:'.self::MAX_IMAGES,
            'images.*'        => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_images'   => 'nullable|array',
            'delete_images.*' => 'integer',
        ], $this->messages());

        // Gambar yang dicentang "hapus" (hanya milik produk ini)
        $toDelete = $product->images->whereIn('image_id', $request->input('delete_images', []));
        $newFiles = $request->file('images', []);

        if (($product->images->count() - $toDelete->count() + count($newFiles)) > self::MAX_IMAGES) {
            return back()->withInput()
                ->with('error', 'Total gambar satu produk maksimal '.self::MAX_IMAGES.'.');
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $product, $newFiles, &$storedPaths) {
                $product->category_id = $request->category_id;
                $product->name = $request->name;
                $product->price = $request->price;
                $product->stock = $request->stock;
                $product->save();

                foreach ($newFiles as $file) {
                    $path = $file->store('product-images', 'public');
                    $storedPaths[] = $path;

                    $product->images()->create(['path' => $path]);
                }
            });
        } catch (Throwable $e) {
            report($e);
            Storage::disk('public')->delete($storedPaths);

            return back()->withInput()->with('error', 'Perubahan produk gagal disimpan, silakan coba lagi.');
        }

        // Setelah DB sukses, hapus gambar lama yang dicentang (baris DB + file fisik)
        foreach ($toDelete as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }

        return redirect()->route('product.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $product = Product::with('images')->findOrFail($id);

        if (DB::table('orders')->where('product_id', $product->product_id)->exists()) {
            return redirect()->route('product.index')
                ->with('error', 'Produk tidak bisa dihapus karena sudah dipakai di data pesanan.');
        }

        // Baris product_images ikut terhapus oleh FK cascade, file fisiknya dihapus manual
        $paths = $product->images->pluck('path')->all();

        $product->delete();

        Storage::disk('public')->delete($paths);

        return redirect()->route('product.index')->with('success', 'Data berhasil dihapus');
    }
}
