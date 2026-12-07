<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::ordered()->withCount('posts')->get();
        $nextOrder = (int) BlogCategory::max('order') + 1;

        return view('backend.admin.blog.categories', compact('categories', 'nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'description' => 'nullable|string|max:255',
            'order' => 'required|integer|min:0|max:999',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        BlogCategory::create([
            'name' => trim($validated['name']),
            'slug' => BlogCategory::generateUniqueSlug($validated['name']),
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'order' => (int) $validated['order'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
            ->route('backend.admin.blog.categories.index')
            ->with('success', 'Kategori blog berhasil ditambahkan.');
    }

    public function update(Request $request, BlogCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'description' => 'nullable|string|max:255',
            'order' => 'required|integer|min:0|max:999',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        $newName = trim($validated['name']);
        $data = [
            'name' => $newName,
            'description' => $validated['description'] ? trim($validated['description']) : null,
            'order' => (int) $validated['order'],
            'is_active' => $request->has('is_active'),
        ];

        if ($category->name !== $newName) {
            $data['slug'] = BlogCategory::generateUniqueSlug($newName, $category->id);
        }

        $category->update($data);

        return redirect()
            ->route('backend.admin.blog.categories.index')
            ->with('success', 'Kategori blog berhasil diperbarui.');
    }

    public function destroy(BlogCategory $category)
    {
        if ($category->posts()->exists()) {
            return back()->with('error', "Kategori \"{$category->name}\" masih memiliki postingan. Pindahkan atau hapus postingannya terlebih dahulu.");
        }

        $category->delete();

        return redirect()
            ->route('backend.admin.blog.categories.index')
            ->with('success', 'Kategori blog berhasil dihapus.');
    }
}

