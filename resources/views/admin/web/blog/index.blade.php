@extends('admin.layouts.master')
@section('title', 'All Blogs')
@section('adminContent')
<main class="pf-admin-page" style="max-width:1500px">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-bottom:20px">
    <div><div style="font-size:11px;color:#f46226;font-weight:800;letter-spacing:.12em">CONTENT MANAGEMENT</div>
      <h1 style="font-size:28px;font-weight:800;color:#16163f;margin:7px 0">All Blogs</h1>
      <p style="font-size:13px;color:#777f91;margin:0">Manage articles, publication status and authors.</p>
    </div>
    @can('blog-create')
      <a href="{{ route('admin.blog.create') }}" style="background:#f46226;color:white;border-radius:8px;padding:12px 18px;text-decoration:none;font-size:12px;font-weight:800">+ Create Blog</a>
    @endcan
  </div>
  @if(session('status'))<p role="status" style="padding:12px 16px;background:#ecfbf4;color:#176c4c;border-radius:8px">{{ session('status') }}</p>@endif
  @if($errors->any())<p role="alert" style="padding:12px 16px;background:#fff1ed;color:#af4230;border-radius:8px">{{ $errors->first() }}</p>@endif
  <form method="GET" action="{{ route('admin.blog.index') }}" style="display:flex;align-items:end;gap:13px;flex-wrap:wrap;padding:20px;border:1px solid #e9eaf0;background:white;border-radius:12px;margin-bottom:19px">
    <label style="font-size:12px;font-weight:700;color:#626a7b">Category
      <select name="blog_category" style="display:block;margin-top:6px;padding:9px;border:1px solid #e3e5ec;border-radius:7px;min-width:160px">
        <option value="">All categories</option>
        @foreach($blogCategories as $category)
          <option value="{{ $category->id }}" @selected((string)$selected_blog_category === (string)$category->id)>{{ $category->title }}</option>
        @endforeach
      </select>
    </label>
    <label style="font-size:12px;font-weight:700;color:#626a7b">Status
      <select name="status" style="display:block;margin-top:6px;padding:9px;border:1px solid #e3e5ec;border-radius:7px;min-width:140px">
        <option value="">All</option><option value="1" @selected((string)$selected_status === '1')>Published</option><option value="0" @selected((string)$selected_status === '0')>Draft</option>
      </select>
    </label>
    <label style="font-size:12px;font-weight:700;color:#626a7b">Created before
      <input name="created_date" type="date" value="{{ $selected_created_date }}" style="display:block;margin-top:6px;padding:9px;border:1px solid #e3e5ec;border-radius:7px">
    </label>
    <button type="submit" style="background:#16163f;color:white;border:0;border-radius:7px;padding:11px 17px;font-size:12px;font-weight:700">Filter</button>
    <a href="{{ route('admin.blog.index') }}" style="color:#555f73;text-decoration:none;font-size:12px;padding:10px">Reset</a>
  </form>
  <section style="background:white;border:1px solid #e9eaf0;border-radius:12px;overflow:hidden">
    <div style="padding:18px 21px;border-bottom:1px solid #eef0f4;font-size:15px;font-weight:800;color:#16163f">{{ $blogs->count() }} articles</div>
    <div style="overflow-x:auto">
      <table style="width:100%;min-width:760px;border-collapse:collapse;font-size:12px">
        <thead style="background:#f8f9fc;color:#71798a"><tr><th style="padding:14px;text-align:left">Article</th><th style="text-align:left;padding:14px">Category</th><th style="text-align:left;padding:14px">Author</th><th style="text-align:left;padding:14px">Date</th><th style="text-align:left;padding:14px">Status</th><th style="text-align:left;padding:14px">Actions</th></tr></thead>
        <tbody>
          @forelse($blogs as $blog)
            <tr style="border-top:1px solid #eef0f3">
              <td style="padding:12px 14px;min-width:230px">
                <div style="display:flex;align-items:center;gap:11px">
                  @if($blog->attach)<img src="{{ asset('uploads/blog/'.$blog->attach) }}" alt="" style="height:45px;width:68px;border-radius:6px;object-fit:cover">@endif
                  <div><strong style="display:block;color:#232746">{{ $blog->title }}</strong><small style="color:#8891a1">{{ \Illuminate\Support\Str::limit($blog->sub_title, 60) }}</small></div>
                </div>
              </td>
              <td style="padding:12px 14px">{{ $blog->blogCategory?->title ?? 'Uncategorized' }}</td>
              <td style="padding:12px 14px">{{ $blog->author?->name ?? 'Pyare Foundation' }}</td>
              <td style="padding:12px 14px">{{ $blog->created_date ? \Carbon\Carbon::parse($blog->created_date)->format('d M Y') : $blog->created_at?->format('d M Y') }}</td>
              <td style="padding:12px 14px"><span style="font-weight:700;color:{{ $blog->status ? '#23865b' : '#b56526' }}">{{ $blog->status ? 'Published' : 'Draft' }}</span></td>
              <td style="padding:12px 14px">
                <div style="display:flex;gap:9px;align-items:center">
                  @if($blog->status && $blog->slug)<a href="{{ route('blog.details',['id'=>$blog->id,'slug'=>$blog->slug]) }}" target="_blank" rel="noopener" style="color:#344279">View</a>@endif
                  @can('blog-edit')<a href="{{ route('admin.blog.edit',$blog->id) }}" style="color:#f46226;font-weight:800">Edit</a>@endcan
                  @can('blog-delete')
                  <form method="POST" action="{{ route('admin.blog.destroy',$blog->id) }}" onsubmit="return confirm('Delete this blog?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="border:0;background:none;color:#b74439;font-weight:800;cursor:pointer">Delete</button>
                  </form>
                  @endcan
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="padding:38px;text-align:center;color:#858c9a">No blogs found. Create your first article to get started.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</main>
@endsection
