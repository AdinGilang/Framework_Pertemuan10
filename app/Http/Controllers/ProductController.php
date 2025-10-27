<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 🧩 Gabungan: fitur pencarian + sorting + pagination

        // Ambil nilai search dan sorting dari query string
        $search = $request->input('search');
        $sortField = $request->input('sort', 'id'); // default urut berdasarkan ID
        $sortOrder = $request->input('order', 'asc'); // default urutan ascending

        // Query dasar
        $query = Product::query();

        // Filter pencarian (kalau ada input search)
        if (!empty($search)) {
            $query->where('product_name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('producer', 'like', "%{$search}%");
        }

        // Sorting berdasarkan kolom & urutan
        $query->orderBy($sortField, $sortOrder);

        // Pagination + simpan parameter query di URL
        $data = $query->paginate(5)->appends([
            'search' => $search,
            'sort' => $sortField,
            'order' => $sortOrder
        ]);

        // Kirim data ke view
        return view('master-data.product-master.index-product', compact('data', 'sortField', 'sortOrder'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("master-data.product-master.create-product");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input data
        $validatedData = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer',
            'producer' => 'required|string|max:255',
        ]);

        // Simpan data ke database
        Product::create($validatedData);

        return redirect()->route('product-index')->with('success', 'Product berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.show-product', compact('product'));
    }

    /**
     * 🟢 Langkah 3: Menampilkan detail produk (untuk halaman detail-product.blade.php)
     */
    public function detail($id)
    {
        // Ambil data produk berdasarkan ID
        $product = Product::findOrFail($id);

        // Kirim data produk ke view detail-product.blade.php
        return view('master-data.product-master.detail-product', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi input data
        $validatedData = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer',
            'producer' => 'required|string|max:255',
        ]);

        // Temukan produk berdasarkan ID
        $product = Product::findOrFail($id);

        // Update data produk
        $product->update($validatedData);

        return redirect()->route('product-index')->with('success', 'Product berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('product-index')->with('success', 'Product berhasil dihapus!');
    }
}
