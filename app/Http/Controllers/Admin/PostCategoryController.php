<?php
// Lokasi file: app/Http/Controllers/Admin/PostCategoryController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostCategoryController extends Controller
{
    public function index()
    {
        $categories = PostCategory::latest()->paginate(10);
        return view('admin.post-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.post-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:post_categories',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        PostCategory::create($validated);

        return redirect()->route('admin.post-categories.index')->with('success', 'Kategori blog baru berhasil ditambahkan.');
    }

    public function edit(PostCategory $postCategory)
    {
        return view('admin.post-categories.edit', compact('postCategory'));
    }

    public function update(Request $request, PostCategory $postCategory)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('post_categories')->ignore($postCategory->id)],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $postCategory->update($validated);

        return redirect()->route('admin.post-categories.index')->with('success', 'Kategori blog berhasil diperbarui.');
    }

    public function destroy(PostCategory $postCategory)
    {
        $postCategory->delete();
        return redirect()->route('admin.post-categories.index')->with('success', 'Kategori blog berhasil dihapus.');
    }
}
