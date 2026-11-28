@extends('admin.layouts.master')
@section('title', isset($blog) ? 'Edit Blog' : 'Create Blog')
@section('adminContent')
<main class="pf-admin-page" style="max-width:1150px">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:22px;flex-wrap:wrap">
    <div><div style="color:#f46226;font-size:11px;font-weight:800;letter-spacing:.12em">CONTENT MANAGEMENT / BLOGS</div>
    <h1 style="font-size:27px;color:#16163f;font-weight:800;margin:8px 0">{{ isset($blog) ? 'Edit Blog Article' : 'Create Blog Article' }}</h1></div>
    <a href="{{ route('admin.blog.index') }}" style="text-decoration:none;color:#555e77;font-size:13px;font-weight:700">Back to blogs</a>
  </div>
  @if($errors->any())<div role="alert" style="background:#fff1ed;color:#a73524;padding:15px;border-radius:9px;margin-bottom:19px"><strong>Please correct:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  @if($blogCategories->isEmpty())
    <div style="padding:15px 18px;border:1px solid #efd9ab;background:#fffaee;border-radius:9px;margin-bottom:18px;color:#70531c">
      Create a blog category before publishing an article. <a href="{{ route('admin.category.index') }}" style="font-weight:800;color:#9d5f18">Manage categories</a>
    </div>
  @endif
  <form method="POST" action="{{ isset($blog) ? route('admin.blog.update',$blog->id) : route('admin.blog.store') }}" enctype="multipart/form-data" style="padding:clamp(18px,3vw,31px);background:white;border:1px solid #e9eaf0;border-radius:13px;box-shadow:0 5px 25px #20234009">
    @csrf
    @if(isset($blog)) @method('PUT') @endif
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:19px">
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Title *
        <input name="title" type="text" maxlength="255" required value="{{ old('title',$blog->title ?? '') }}" placeholder="Enter article title" style="display:block;width:100%;margin-top:7px;padding:12px;border:1px solid #e2e5ed;border-radius:8px">
      </label>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Subtitle
        <input name="sub_title" type="text" maxlength="255" value="{{ old('sub_title',$blog->sub_title ?? '') }}" placeholder="Short summary" style="display:block;width:100%;margin-top:7px;padding:12px;border:1px solid #e2e5ed;border-radius:8px">
      </label>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Category *
        <select name="blog_category" required style="display:block;width:100%;margin-top:7px;padding:12px;border:1px solid #e2e5ed;border-radius:8px">
          <option value="">Choose category</option>
          @foreach($blogCategories as $category)
            <option value="{{ $category->id }}" @selected((string)old('blog_category',$blog->blog_category_id ?? '') === (string)$category->id)>{{ $category->title }}</option>
          @endforeach
        </select>
      </label>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Author
        <select name="author" style="display:block;width:100%;margin-top:7px;padding:12px;border:1px solid #e2e5ed;border-radius:8px">
          <option value="">Current administrator</option>
          @foreach($users as $user)
            <option value="{{ $user->id }}" @selected((string)old('author',$blog->user_id ?? '') === (string)$user->id)>{{ $user->name }}</option>
          @endforeach
        </select>
      </label>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Publication date
        <input name="created_date" type="date" value="{{ old('created_date',$blog->created_date ?? now()->toDateString()) }}" style="display:block;width:100%;margin-top:7px;padding:12px;border:1px solid #e2e5ed;border-radius:8px">
      </label>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Featured image (JPG, PNG, WEBP, max 4 MB)
        <input name="attach" type="file" accept="image/jpeg,image/png,image/webp" style="display:block;width:100%;margin-top:7px;padding:10px;border:1px solid #e2e5ed;border-radius:8px">
        @if(!empty($blog?->attach))<img src="{{ asset('uploads/blog/'.$blog->attach) }}" alt="Current featured image" style="width:160px;height:95px;object-fit:cover;border-radius:8px;margin-top:10px">@endif
      </label>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Button label (optional)
        <input name="button_more" type="text" maxlength="255" value="{{ old('button_more',$blog->button_more ?? 'Read More') }}" style="display:block;width:100%;margin-top:7px;padding:12px;border:1px solid #e2e5ed;border-radius:8px">
      </label>
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70">Button link (optional)
        <input name="button_link" type="text" maxlength="255" value="{{ old('button_link',$blog->button_link ?? '') }}" style="display:block;width:100%;margin-top:7px;padding:12px;border:1px solid #e2e5ed;border-radius:8px">
      </label>
    </div>
    @if(auth()->user()->hasAnyRole(['Super Admin', 'Admin', 'Manager']) || auth()->user()->can('blog-edit'))
      <label style="display:block;font-size:12px;font-weight:700;color:#555d70;margin-top:19px">Publication status
        <select name="status" style="display:block;width:100%;max-width:320px;margin-top:7px;padding:12px;border:1px solid #e2e5ed;border-radius:8px">
          <option value="1" @selected((string)old('status',$blog->status ?? '1') === '1')>Published</option>
          <option value="0" @selected((string)old('status',$blog->status ?? '1') === '0')>Draft</option>
        </select>
      </label>
    @endif
    <label style="display:block;font-size:12px;font-weight:700;color:#555d70;margin-top:19px">Article content
      <textarea name="description" id="texteditor" rows="14" style="display:block;width:100%;margin-top:7px;padding:14px;border:1px solid #e2e5ed;border-radius:8px" placeholder="Write article content here...">{{ old('description',$blog->description ?? '') }}</textarea>
    </label>
    <div style="display:flex;justify-content:end;gap:14px;align-items:center;margin-top:25px">
      <a href="{{ route('admin.blog.index') }}" style="text-decoration:none;font-size:12px;font-weight:800;color:#626979">Cancel</a>
      <button type="submit" @disabled($blogCategories->isEmpty()) style="border:0;background:#f46226;color:white;padding:12px 21px;border-radius:8px;font-size:12px;font-weight:800;cursor:pointer">{{ isset($blog) ? 'Save Changes' : 'Create Blog' }}</button>
    </div>
  </form>
</main>
@endsection
