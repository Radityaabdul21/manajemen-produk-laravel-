<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $data_kategori = CategoryProduct::paginate(5);

        return view('pages.category.show', [
            'data_kategori' => $data_kategori,
        ]);
    }

    public function edit(string $id): View
    {
        $kategori = CategoryProduct::findOrFail($id);

        return view('pages.category.editCategory', [
            'kategori' => $kategori,
        ]);
    }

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

    public function destroy(string $id): RedirectResponse
    {
        $kategori = CategoryProduct::findOrFail($id);
        $kategori->delete();

        return redirect('/category')->with('message', 'Data kategori berhasil dihapus!');
    }
}