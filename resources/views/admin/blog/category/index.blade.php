@extends('admin.layouts.master')
@section('title', 'Blog Categories')
@section('adminContent')
<main class="pf-admin-page" style="max-width:1320px">
  <div style="margin-bottom:23px"><div style="color:#f46226;font-weight:800;font-size:11px;letter-spacing:.12em">CONTENT MANAGEMENT / BLOGS</div><h1 style="font-size:28px;font-weight:800;color:#16163f;margin:8px 0">Blog Categories</h1><p style="font-size:13px;color:#7b8290">Organise articles into topics and control visibility.</p></div>
  @if(session('status'))<div role="status" style="background:#ebfaf1;color:#257550;border-radius:8px;padding:13px;margin-bottom:16px">{{ session('status') }}</div>@endif
  @if($errors->any())<div role="alert" style="background:#fff1ed;color:#a73524;border-radius:8px;padding:13px;margin-bottom:16px">{{ $errors->first() }}</div>@endif
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,370px),1fr));align-items:start;gap:18px">
    @can('blog-category-create')
    <form method="POST" action="{{ route('admin.category.store') }}" style="background:white;border:1px solid #e9eaf0;border-radius:12px;padding:23px">
      @csrf
      <h2 style="font-weight:800;color:#16163f;font-size:17px;margin:0 0 20px">Add Category</h2>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Category Name *
        <input name="title" value="{{ old('title') }}" required maxlength="255" style="display:block;width:100%;border:1px solid #e3e6ec;padding:11px;border-radius:8px;margin-top:6px">
      </label>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70;margin-top:15px">Description
        <textarea name="description" rows="4" style="display:block;width:100%;border:1px solid #e3e6ec;padding:11px;border-radius:8px;margin-top:6px">{{ old('description') }}</textarea>
      </label>
      <button type="submit" style="background:#f46226;color:white;font-weight:800;font-size:12px;padding:12px 21px;border-radius:8px;margin-top:18px;border:0">Create Category</button>
    </form>
    @endcan
    <section style="background:white;border:1px solid #e9eaf0;border-radius:12px;overflow:hidden">
      <h2 style="font-size:17px;font-weight:800;padding:22px;margin:0;color:#16163f;border-bottom:1px solid #eef0f4">Categories ({{ $blogCategories->count() }})</h2>
      @forelse($blogCategories as $category)
        <div style="padding:18px 22px;border-bottom:1px solid #eef0f4">
          <form id="category-{{ $category->id }}" method="POST" action="{{ route('admin.category.update',$category->id) }}">
            @csrf @method('PUT')
            <label style="font-size:12px;font-weight:700;color:#555d70">Name
              <input name="title" value="{{ $category->title }}" required style="width:100%;display:block;border:1px solid #e3e6ec;padding:10px;border-radius:8px;margin:6px 0">
            </label>
            <label style="font-size:12px;font-weight:700;color:#555d70">Description
              <textarea name="description" rows="2" style="width:100%;display:block;border:1px solid #e3e6ec;padding:10px;border-radius:8px;margin:6px 0">{{ $category->description }}</textarea>
            </label>
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:10px">
              <select name="status" aria-label="Category status" style="border:1px solid #e3e6ec;padding:8px;border-radius:7px">
                <option value="1" @selected($category->status == 1)>Active</option>
                <option value="0" @selected($category->status == 0)>Hidden</option>
              </select>
              <span style="font-size:11px;color:#8b93a2">{{ $category->blogs_count }} articles</span>
              @can('blog-category-edit')<button type="submit" style="border:0;background:#16163f;color:white;padding:10px 13px;border-radius:7px;font-size:12px">Save</button>@endcan
            </div>
          </form>
          @can('blog-category-delete')
            @if($category->blogs_count === 0)
              <form method="POST" action="{{ route('admin.category.destroy',$category->id) }}" onsubmit="return confirm('Delete this category?')" style="margin-top:9px">
                @csrf @method('DELETE')
                <button type="submit" style="border:0;background:none;color:#b6443a;font-size:11px;cursor:pointer">Delete category</button>
              </form>
            @endif
          @endcan
        </div>
      @empty
        <p style="padding:23px;color:#8891a0;font-size:12px">No categories yet. Add one to begin publishing.</p>
      @endforelse
    </section>
  </div>
</main>
@endsection
