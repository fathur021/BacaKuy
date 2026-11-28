<?php

// Namespace = "alamat" kelas ini di dalam project Laravel.
// File controller harus ditaruh sesuai namespace-nya: app/Http/Controllers/

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;

// Import model Post, supaya bisa dipakai tanpa menulis App\Models\Post setiap saat
use App\Models\Category;
// Import model Category, untuk mengirim daftar kategori ke form (dropdown).
use App\Models\Post;
// Import class Request, untuk menerima data dari form (mis. isian title & content)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Controller = tempat logika CRUD. Route akan memanggil method di kelas ini.
class PostController extends Controller
{
    /**
     * INDEX — Menampilkan daftar semua post.
     * Dipanggil saat membuka URL: GET /posts
     */
    public function index()
    {
        // Ambil semua post, urutkan dari yang terbaru (latest), lalu bagi per halaman (10 data/halaman)
        // >>> [TAMBAH] hanya tampilkan post milik user yang sedang login
        $posts = Post::where('user_id', auth()->id())->latest()->paginate(10);
        // <<< [TAMBAH]

        // Kirim data $posts ke view, lalu tampilkan halaman posts/index.blade.php
        // compact('posts') = singkatan dari ['posts' => $posts]
        return view('posts.index', compact('posts'));
    }

    /**
     * CREATE — Menampilkan form tambah post.
     * Dipanggil saat membuka URL: GET /posts/create
     */
    public function create()
    {
        // Ambil semua kategori, supaya bisa diisi ke dropdown "Category" di form.
        $categories = Category::all();

        return view('posts.create', compact('categories'));
    }

    /**
     * STORE — Menyimpan post baru ke database.
     * Dipanggil saat form create di-submit: POST /posts
     */
    public function store(Request $request)
    {
        // Validasi data dari form sebelum disimpan.
        // title: wajib (required) dan maksimal 255 karakter.
        // content: wajib (required).
        // Kalau gagal, Laravel otomatis kembali ke form + menampilkan error.
        $validate = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'nullable|unique:posts,slug',
            'content' => 'required',
            'image' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
            'status' => 'required|in:draft,publish',
            'published_at' => 'nullable|date',
            'category_id' => 'required|exists:categories,id',
        ]);

        // >>> [TAMBAH] isi user_id dengan id user yang login (penulis post)
        $validate['user_id'] = auth()->id();
        // <<< [TAMBAH]

        $validate['slug'] = $validate['slug'] ?? Str::slug($validate['title']);

        if ($request->hasFile('image')) {
            $validate['image'] = $request->file('image')->store('posts', 'public');
        }

        // Simpan data yang sudah tervalidasi ke tabel posts.
        // Post::create() membaca kolom yang terdaftar di $fillable pada model.
        Post::create($validate);

        // Setelah tersimpan, arahkan kembali ke halaman daftar posts
        // dan bawa pesan sukses lewat session ('success').
        return redirect()->route('posts.index')->with('success', 'Post Created Successfully');
    }

    /**
     * SHOW — Menampilkan detail satu post.
     * Dipanggil saat membuka URL: GET /posts/{post} (mis. /posts/1)
     */
    public function show(Post $post)
    {
        // >>> [TAMBAH] admin hanya boleh lihat post miliknya sendiri, selain itu 403 Forbidden
        abort_unless($post->user_id === auth()->id(), 403);
        // <<< [TAMBAH]

        // $post sudah otomatis terisi data dari database
        // (route model binding: ID di URL dipakai untuk mencari Post).
        // Kirim $post ke view, lalu tampilkan halaman posts/show.blade.php
        return view('posts.show', compact('post'));
    }

    /**
     * EDIT — Menampilkan form edit post.
     * Dipanggil saat membuka URL: GET /posts/{post}/edit
     */
    public function edit(Post $post)
    {
        // >>> [TAMBAH] hanya pemilik post yang bisa membuka form edit
        abort_unless($post->user_id === auth()->id(), 403);
        // <<< [TAMBAH]

        // Sama seperti show: $post otomatis terisi data post yang akan diedit.
        // Ambil semua kategori untuk dropdown di form edit.
        $categories = Category::all();

        // Kirim ke view edit supaya form bisa diisi dengan data lama.
        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * UPDATE — Menyimpan perubahan post ke database.
     * Dipanggil saat form edit di-submit: PUT /posts/{post}
     */
    public function update(Request $request, Post $post)
    {
        // >>> [TAMBAH] hanya pemilik post yang bisa menyimpan perubahan
        abort_unless($post->user_id === auth()->id(), 403);
        // <<< [TAMBAH]

        // Validasi data dari form edit sebelum disimpan
        $validate = $request->validate([
            'title' => 'required',
            'slug' => 'nullable|unique:posts,slug,'.$post->id,
            'content' => 'required',
            'image' => ['nullable', 'image', 'mimetypes:image/jpeg,image/png,image/webp', 'max:2048'],
            'status' => 'required|in:draft,publish',
            'published_at' => 'nullable|date',
            'category_id' => 'required|exists:categories,id',
        ]);

        $validate['slug'] = $validate['slug'] ?? Str::slug($validate['title']);

        // Jika ada gambar baru yang diupload saat edit:
        if ($request->hasFile('image')) {
            // Hapus gambar lama (kalau ada) dari storage, agar tidak menumpuk file.
            // exists('posts/' . $post->image) = cek file lama masih ada di disk.
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }

            // Simpan gambar baru, lalu masukkan path-nya ke data validasi.
            $validate['image'] = $request->file('image')->store('posts', 'public');
        }

        // Update data $post dengan nilai baru yang sudah tervalidasi.
        // $post->update() = menyimpan perubahan ke baris yang sama (sesuai ID).
        $post->update($validate);

        // Setelah berhasil, kembali ke daftar posts + pesan sukses
        return redirect()->route('posts.index')->with('success', 'Post updated Successfully');
    }

    /**
     * DESTROY — Menghapus post dari database.
     * Dipanggil saat tombol Delete di-submit: DELETE /posts/{post}
     */
    public function destroy(Post $post)
    {
        // >>> [TAMBAH] hanya pemilik post yang bisa menghapus
        abort_unless($post->user_id === auth()->id(), 403);
        // <<< [TAMBAH]

        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }
        // Hapus baris post yang bersangkutan dari database
        $post->delete();

        // Setelah terhapus, kembali ke daftar posts + pesan sukses
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully');
    }
}
