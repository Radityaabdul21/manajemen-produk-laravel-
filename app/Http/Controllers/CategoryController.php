<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori dengan pagination 5 data per halaman.
     */
    public function index(): View
    {
        $data_kategori = CategoryProduct::paginate(5);

        return view('pages.category.show', [
            'data_kategori' => $data_kategori,
        ]);
    }

    /**
     * Menampilkan halaman form tambah kategori.
     */
    public function create(): View
    {
        return view('pages.category.addCategory');
    }

    /**
     * Menyimpan data kategori baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_name' => 'required|min:3|max:50',
            'description'   => 'required',
        ]);

        CategoryProduct::create([
            'category_name' => $request->category_name,
            'description'   => $request->description,
        ]);

        return redirect('/category')->with('message', 'Data kategori berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail kategori tertentu.
     */
    public function show(string $id): RedirectResponse
    {
        return redirect('/category');
    }

    /**
     * Menampilkan halaman form edit kategori.
     */
    public function edit(string $id): View
    {
        $kategori = CategoryProduct::findOrFail($id);

        return view('pages.category.editCategory', [
            'kategori' => $kategori,
        ]);
    }

    /**
     * Memperbarui data kategori di database.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'category_name' => 'required|min:3|max:50',
            'description'   => 'required',
        ]);

        $kategori = CategoryProduct::findOrFail($id);
        $kategori->update([
            'category_name' => $request->category_name,
            'description'   => $request->description,
        ]);

        return redirect('/category')->with('message', 'Data kategori berhasil diperbarui!');
    }

    /**
     * Menghapus data kategori dari database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $kategori = CategoryProduct::findOrFail($id);
        $kategori->delete();

        return redirect('/category')->with('message', 'Data kategori berhasil dihapus!');
    }
}