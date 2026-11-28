<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use App\Traits\FileUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    use FileUploader;

    private string $route = 'admin.blog';
    private string $view = 'admin.web.blog';
    private string $path = 'blog';

    public function __construct()
    {
        $this->middleware('permission:blog-view|blog-create|blog-edit|blog-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:blog-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:blog-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:blog-delete', ['only' => ['destroy']]);
    }

    private function data(): array
    {
        return [
            'title' => trans_choice('module_blog', 1),
            'route' => $this->route,
            'view' => $this->view,
            'path' => $this->path,
            'access' => 'blog',
        ];
    }

    private function canPublish(): bool
    {
        return Auth::user()->hasAnyRole(['Super Admin', 'Admin', 'Manager'])
            || Auth::user()->can('blog-edit');
    }

    public function index(Request $request)
    {
        $data = $this->data();
        $data['blogCategories'] = BlogCategory::orderBy('title')->get();
        $data['selected_blog_category'] = $request->input('blog_category', '');
        $data['selected_status'] = $request->input('status', '');
        $data['selected_created_date'] = $request->input('created_date', '');
        $data['canPublish'] = $this->canPublish();

        $query = Blog::with(['author', 'blogCategory']);
        if (!$data['canPublish']) {
            $query->where('user_id', Auth::id());
        }
        if ($request->filled('blog_category')) {
            $query->where('blog_category_id', $request->input('blog_category'));
        }
        if ($request->filled('status') && in_array((string) $request->status, ['0', '1'], true)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('created_date')) {
            $request->validate(['created_date' => 'date_format:Y-m-d']);
            $query->whereDate('created_date', '<=', $request->created_date);
        }
        $data['blogs'] = $query->latest('id')->get();

        return view($this->view.'.index', $data);
    }

    public function create()
    {
        $data = $this->data();
        $data['blogCategories'] = BlogCategory::where('status', 1)->orderBy('title')->get();
        $data['users'] = User::where('status', 'active')->orderBy('name')->get();
        return view($this->view.'.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $this->validateBlog($request);
        $blog = new Blog();
        $this->saveBlog($blog, $validated, $request);
        return redirect()->route($this->route.'.index')->with('status', 'Blog created successfully.');
    }

    public function show(string $id)
    {
        return redirect()->route($this->route.'.edit', $id);
    }

    public function edit(string $id)
    {
        $data = $this->data();
        $data['blog'] = Blog::findOrFail($id);
        abort_unless($this->canPublish() || $data['blog']->user_id === Auth::id(), 403);
        $data['canPublish'] = $this->canPublish();
        $data['blogCategories'] = BlogCategory::orderBy('title')->get();
        $data['users'] = User::where('status', 'active')->orderBy('name')->get();
        return view($this->view.'.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $blog = Blog::findOrFail($id);
        abort_unless($this->canPublish() || $blog->user_id === Auth::id(), 403);
        $validated = $this->validateBlog($request, $blog);
        $this->saveBlog($blog, $validated, $request);
        return redirect()->route($this->route.'.index')->with('status', 'Blog updated successfully.');
    }

    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);
        abort_unless($this->canPublish() || $blog->user_id === Auth::id(), 403);
        if (!empty($blog->attach)) {
            $this->deleteMedia($this->path, $blog);
        }
        $blog->delete();
        return redirect()->route($this->route.'.index')->with('status', 'Blog deleted.');
    }

    private function validateBlog(Request $request, ?Blog $blog = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('blogs', 'title')->ignore($blog?->id)],
            'sub_title' => ['nullable', 'string', 'max:255'],
            'blog_category' => ['required', 'integer', Rule::exists('blog_categories', 'id')],
            'author' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'button_more' => ['nullable', 'string', 'max:255'],
            'button_link' => ['nullable', 'string', 'max:255'],
            'created_date' => ['nullable', 'date_format:Y-m-d'],
            'description' => ['nullable', 'string'],
            'attach' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
            'status' => ['nullable', 'in:0,1'],
        ]);
    }

    private function saveBlog(Blog $blog, array $validated, Request $request): void
    {
        $blog->title = $validated['title'];
        $blog->slug = Str::slug($validated['title']) ?: 'post-'.Str::random(8);
        $blog->sub_title = $validated['sub_title'] ?? null;
        $blog->blog_category_id = $validated['blog_category'];
        $blog->user_id = $this->canPublish() ? ($validated['author'] ?? Auth::id()) : Auth::id();
        $blog->button_more = $validated['button_more'] ?? 'Read More';
        $blog->button_link = $validated['button_link'] ?? null;
        $blog->created_date = $validated['created_date'] ?? ($blog->created_date ?: now()->toDateString());
        $blog->updated_date = now()->toDateString();
        $blog->description = $validated['description'] ?? null;
        $blog->status = $this->canPublish() ? ($validated['status'] ?? ($blog->exists ? $blog->status : 1)) : 0;
        if ($request->hasFile('attach')) {
            $blog->attach = $blog->exists
                ? $this->updateImage($request, 'attach', $this->path, 450, 320, $blog, 'attach')
                : $this->uploadImage($request, 'attach', $this->path, 450, 320);
        }
        $blog->save();
    }
}
