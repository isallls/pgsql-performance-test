<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    // Menampilkan Data Table (Read)
public function index(Request $request): View
{
    // Ambil nilai per_page, default 5
    $perPage = $request->input('per_page', 5);

    if(!is_numeric($perPage)) {
        $perPage = 5;
    }

    $products = Product::query()
        ->when($request->search, function ($query) use ($request) {
            // 1. Pecah kalimat pencarian menjadi array kata per kata
            // Contoh: "Laptop Asus" menjadi ['Laptop', 'Asus']
            $keywords = explode(' ', $request->search);

            // 2. Lakukan looping untuk mencari SETIAP kata tersebut
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->where(function ($subQuery) use ($word) {
                        $subQuery->where('name', 'like', "%{$word}%")
                                 ->orWhere('description', 'like', "%{$word}%");
                    });
                }
            });
        })
        ->latest()
        ->with('category')
        ->paginate($perPage)
        ->withQueryString();

    return view('products.index', compact('products'));
}

    // Menampilkan Form Tambah (Create - View)
    public function create(): View
    {
        return view('products.create');
    }

    // Menyimpan Data (Create - Logic)
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|min:3',
            'price' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan Form Edit (Update - View)
    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    // Mengupdate Data (Update - Logic)
    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'name' => 'required|min:3',
            'price' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diupdate!');
    }

    // Menghapus Data (Delete)
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}
