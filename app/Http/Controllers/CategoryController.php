<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Import Str untuk generate slug

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar category.
     */
    public function index(Request $request)
    {
        // 1. Ambil input search dan per_page dari URL
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10); // Default 10 jika tidak ada

        // 2. Query dengan filter logic
        $categories = Category::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate($perPage);

        return view('categories.index', compact('categories'));
    }

    /**
     * Menampilkan form pembuatan category.
     */
    public function create()
    {
        // return inertia('Categories/Create');
        return view('categories.create');
    }

    /**
     * Menyimpan category baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // 2. Buat Slug otomatis dari Name
        $slug = Str::slug($request->name);

        // 3. Simpan
        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(Category $category)
    {
        // return inertia('Categories/Edit', ['category' => $category]);
        return view('categories.edit', compact('category'));
    }

    /**
     * Update data category.
     */
    public function update(Request $request, Category $category)
    {
        // 1. Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // 2. Cek apakah nama berubah untuk update slug
        $slug = $category->slug;
        if ($request->name !== $category->name) {
            $slug = Str::slug($request->name);
        }

        // 3. Update
        $category->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Hapus category.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->back()
            ->with('success', 'Category deleted successfully.');
    }
}
