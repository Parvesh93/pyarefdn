<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:blog-category-view|blog-category-create|blog-category-edit|blog-category-delete', ['only' => ['index']]);
        $this->middleware('permission:blog-category-create', ['only' => ['store']]);
        $this->middleware('permission:blog-category-edit', ['only' => ['update']]);
        $this->middleware('permission:blog-category-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        return view('admin.blog.category.index', [
            'title' => trans_choice('module_blog_category', 1),
            'route' => 'admin.category',
            'view' => 'admin.blog.category',
            'access' => 'blog-category',
            'blogCategories' => BlogCategory::withCount('blogs')->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('blog_categories', 'title')],
            'description' => ['nullable', 'string'],
        ]);
        BlogCategory::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) ?: Str::random(10),
            'description' => $data['description'] ?? null,
            'status' => 1,
        ]);
        return redirect()->route('admin.category.index')->with('status', 'Category created.');
    }

    public function update(Request $request, string $id)
    {
        $category = BlogCategory::findOrFail($id);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('blog_categories', 'title')->ignore($category->id)],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:0,1'],
        ]);
        $category->update([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) ?: 'category-'.$category->id,
            'description' => $data['description'] ?? null,
            'status' => (int) $data['status'],
        ]);
        return redirect()->route('admin.category.index')->with('status', 'Category updated.');
    }

    public function destroy(string $id)
    {
        $category = BlogCategory::findOrFail($id);
        if ($category->blogs()->exists()) {
            return redirect()->route('admin.category.index')->withErrors(['category' => 'Reassign or delete articles in this category first.']);
        }
        $category->delete();
        return redirect()->route('admin.category.index')->with('status', 'Category deleted.');
    }
}
