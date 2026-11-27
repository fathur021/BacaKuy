<?php

// Namespace = "alamat" kelas ini di dalam project Laravel.

namespace App\Http\Controllers;

// Import model Category, supaya bisa dipakai di seluruh method
use App\Models\Category;
// Import class Request, untuk menerima data dari form
use Illuminate\Http\Request;

// Controller CRUD untuk kategori, polanya sama seperti PostController.
class CategoryController extends Controller
{
    /**
     * INDEX — Menampilkan daftar semua kategori.
     * URL: GET /categories
     */
    public function index()
    {
        // Ambil semua kategori, urutkan dari yang terbaru, lalu bagi per halaman (10 data/halaman)
        $categories = Category::withCount('posts')->latest()->paginate(10);

        // Kirim data $categories ke view categories/index.blade.php
        return view('categories.index', compact('categories'));
    }

    /**
     * CREATE — Menampilkan form tambah kategori.
     * URL: GET /categories/create
     */
    public function create()
    {
        // Tampilkan halaman form tambah (categories/create.blade.php)
        return view('categories.create');
    }

    /**
     * STORE — Menyimpan kategori baru ke database.
     * URL: POST /categories
     */
    public function store(Request $request)
    {
        // Validasi data sebelum disimpan.
        // name: wajib, maksimal 255 karakter.
        // slug: wajib, harus unik (tidak boleh sama dengan kategori lain) — kolom slug di tabel punya constraint unique.
        $validate = $request->validate([
            'name' => 'required|max:255',
            'slug' => 'required|unique:categories',
        ]);

        // Simpan data yang sudah tervalidasi ke tabel categories
        Category::create($validate);

        // Kembali ke daftar kategori + pesan sukses lewat session
        return redirect()->route('categories.index')->with('success', 'Category Created Successfully');
    }

    /**
     * SHOW — Menampilkan detail satu kategori untuk publik.
     * URL: GET /categories/{category}
     */
    public function show(Category $category)
    {
        $posts = $category->posts()
            ->where('status', 'publish')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();

        return view('categories.show', compact('category', 'posts'));
    }

    /**
     * EDIT — Menampilkan form edit kategori.
     * URL: GET /categories/{category}/edit
     */
    public function edit(Category $category)
    {
        // Kirim data kategori ke view edit supaya form terisi data lama
        return view('categories.edit', compact('category'));
    }

    /**
     * UPDATE — Menyimpan perubahan kategori ke database.
     * URL: PUT /categories/{category}
     */
    public function update(Request $request, Category $category)
    {
        // Validasi data dari form edit.
        // ignore($category->id) artinya aturan unique tidak berlaku untuk
        // kategori yang sedang diedit ini (supaya tidak error saat slug tidak diubah).
        $validate = $request->validate([
            'name' => 'required|max:255',
            'slug' => 'required|unique:categories,slug,'.$category->id,
        ]);

        // Simpan perubahan ke baris kategori yang sama
        $category->update($validate);

        // Kembali ke daftar kategori + pesan sukses
        return redirect()->route('categories.index')->with('success', 'Category Updated Successfully');
    }

    /**
     * DESTROY — Menghapus kategori dari database.
     * URL: DELETE /categories/{category}
     */
    public function destroy(Category $category)
    {
        // Hapus baris kategori dari database
        $category->delete();

        // Kembali ke daftar kategori + pesan sukses
        return redirect()->route('categories.index')->with('success', 'Category Deleted Successfully');
    }
}
