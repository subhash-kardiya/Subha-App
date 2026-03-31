@extends('admin.layout')
@section('page-title', 'Edit Category')

@section('content')
<div style="margin-bottom:20px">
    <a href="{{ route('admin.categories.index') }}" style="display:inline-flex;align-items:center;gap:6px;color:#6366f1;font-weight:600;font-size:13px;text-decoration:none"><i class="fas fa-arrow-left" style="font-size:11px"></i> Back</a>
</div>

<form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div style="display:grid;grid-template-columns:1fr 300px;gap:20px">
        <div class="card" style="padding:24px">
            <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:16px;display:flex;align-items:center;gap:8px"><i class="fas fa-tag" style="color:#6366f1;font-size:14px"></i> Category Details</h3>
            <div style="display:flex;flex-direction:column;gap:14px">
                <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Category Name *</label><input type="text" name="name" value="{{ old('name', $category->name) }}" required class="fi"></div>
                <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Parent Category</label><select name="parent_id" class="fi"><option value="">None (Top Level)</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('parent_id', $category->parent_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
                <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Description</label><textarea name="description" rows="3" class="fi" style="resize:vertical">{{ old('description', $category->description) }}</textarea></div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:20px">
            <div class="card" style="padding:20px">
                <h3 style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:12px;display:flex;align-items:center;gap:8px"><i class="fas fa-image" style="color:#3b82f6;font-size:13px"></i> Image</h3>
                <div id="imgPrev" style="border:2px dashed #e5e7eb;border-radius:14px;height:140px;display:flex;align-items:center;justify-content:center;background:#f8fafc;margin-bottom:12px;overflow:hidden">
                    @if($category->image)
                        <img src="{{ $category->image_url }}" data-fallback-src="{{ $category->image_fallback_url }}" onerror="imgFallback(this)" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <div style="text-align:center;color:#94a3b8"><i class="fas fa-cloud-upload-alt" style="font-size:24px;margin-bottom:4px"></i><p style="font-size:11px">Preview</p></div>
                    @endif
                </div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <input type="url" name="image_url" value="{{ old('image_url', \App\ImagePath::isRemote($category->image) ? $category->image : '') }}" placeholder="Image URL..." class="fi" style="font-size:12px" id="imgUrl">
                    <div style="text-align:center;font-size:10px;color:#94a3b8">— OR —</div>
                    <input type="file" name="image" accept="image/*" style="font-size:12px" id="imgFile">
                </div>
            </div>
            <div class="card" style="padding:20px">
                <h3 style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:12px;display:flex;align-items:center;gap:8px"><i class="fas fa-cog" style="color:#64748b;font-size:13px"></i> Settings</h3>
                <label style="display:flex;align-items:center;justify-content:space-between;padding:10px;background:#f8fafc;border-radius:10px;cursor:pointer"><span style="font-size:12.5px;font-weight:500;color:#334155"><i class="fas fa-check-circle" style="color:#10b981;margin-right:6px;font-size:11px"></i>Active</span><input type="checkbox" name="status" value="1" {{ old('status', $category->status)?'checked':'' }}></label>
            </div>
            <button type="submit" class="gbtn" style="width:100%;justify-content:center;padding:12px"><i class="fas fa-save" style="font-size:12px"></i> Update Category</button>
        </div>
    </div>
</form>

@push('scripts')
<script>
$('#imgUrl').on('input',function(){var u=$(this).val();if(u)$('#imgPrev').html('<img src="'+u+'" style="width:100%;height:100%;object-fit:cover">')});
$('#imgFile').on('change',function(){if(this.files&&this.files[0]){var r=new FileReader();r.onload=function(e){$('#imgPrev').html('<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:cover">')};r.readAsDataURL(this.files[0])}});
</script>
@endpush
@endsection
