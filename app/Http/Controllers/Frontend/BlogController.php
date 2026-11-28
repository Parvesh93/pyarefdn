<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Comment;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private function listingData($blogs): array
    {
        return [
            'blogs' => $blogs,
            'categories' => BlogCategory::where('status', 1)->orderBy('title')->get(),
            'years' => range((int)now()->year, 2000),
            'months' => [
                '01'=>'January','02'=>'February','03'=>'March','04'=>'April',
                '05'=>'May','06'=>'June','07'=>'July','08'=>'August',
                '09'=>'September','10'=>'October','11'=>'November','12'=>'December',
            ],
        ];
    }

    public function blog()
    {
        $blogs = Blog::with('blogCategory')->where('status', 1)
            ->orderByDesc('created_date')->orderByDesc('id')->get();

        return view('frontend.pages.blog', $this->listingData($blogs));
    }

    public function blogDetails($id, $slug)
    {
        $blog = Blog::with(['author', 'blogCategory'])
            ->where('status', 1)->whereKey($id)->where('slug', $slug)->firstOrFail();

        $relatedBlogs = Blog::where('status', 1)->where('id', '!=', $blog->id)
            ->when($blog->blog_category_id, fn ($query) => $query->where('blog_category_id', $blog->blog_category_id))
            ->latest('id')->take(3)->get();

        $recentComments = Comment::where('blog_id', $blog->id)->where('status', 1)
            ->latest('id')->get();

        return view('frontend.pages.single_blog', compact('blog','relatedBlogs','recentComments'));
    }

    public function filterBlog(Request $request)
    {
        $request->validate([
            'year' => ['nullable', 'regex:/^(All|[0-9]{4})$/'],
            'month' => ['nullable', 'regex:/^(All|0[1-9]|1[0-2])$/'],
            'category' => ['nullable', 'regex:/^(All|[0-9]+)$/'],
        ]);

        $query = Blog::with('blogCategory')->where('status', 1);
        if ($request->filled('year') && $request->year !== 'All') {
            $query->whereYear('created_date', $request->year);
        }
        if ($request->filled('month') && $request->month !== 'All') {
            $query->whereMonth('created_date', $request->month);
        }
        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('blog_category_id', $request->category);
        }

        $blogs = $query->orderByDesc('created_date')->orderByDesc('id')->get();
        return view('frontend.pages.blog', $this->listingData($blogs));
    }
}
