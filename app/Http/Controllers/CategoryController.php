<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $data_kategori = CategoryProduct::paginate(5);

        return view('pages.category.show', [
            'data_kategori' => $data_kategori,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('pages.category.addCategory');
    }

    /**
     * Store a newly created resource in storage.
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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $kategori = CategoryProduct::findOrFail($id);

        return view('pages.category.editCategory', [
            'kategori' => $kategori,
        ]);
    }

    /**
     * Update the specified resource in storage.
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
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $kategori = CategoryProduct::findOrFail($id);
        $kategori->delete();

        return redirect('/category')->with('message', 'Data kategori berhasil dihapus!');
    }
}