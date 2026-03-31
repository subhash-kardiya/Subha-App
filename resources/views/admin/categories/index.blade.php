@extends('admin.layout')
@section('page-title', 'Categories')

@section('content')
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-bottom:20px;gap:12px">
    <div>
        <h2 style="font-size:22px;font-weight:800;color:#0f172a">Categories</h2>
        <p style="font-size:12px;color:#94a3b8">Organize your product categories</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="gbtn"><i class="fas fa-plus" style="font-size:12px"></i> Add Category</a>
</div>

<div class="card dt-wrap" style="padding:16px;overflow:hidden">
    <table id="cT" class="dt">
        <thead><tr><th>Name</th><th>Slug</th><th>Parent</th><th>Products</th><th>Status</th><th style="text-align:center">Actions</th></tr></thead>
        <tbody></tbody>
    </table>
</div>

@endsection

@push('scripts')
<script>
$(function(){
    $('#cT').DataTable({
        processing:true,serverSide:true,
        ajax:'{{ route("admin.categories.data") }}',
        columns:[
            {data:null,render:function(d){
                var img=d.image_url?'<img src="'+d.image_url+'" data-fallback-src="'+d.image_fallback_url+'" onerror="imgFallback(this)" style="width:36px;height:36px;border-radius:10px;object-fit:cover">':'<div style="width:36px;height:36px;background:#f1f5f9;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="fas fa-layer-group" style="color:#cbd5e1;font-size:12px"></i></div>';
                return'<div style="display:flex;align-items:center;gap:10px">'+img+'<span style="font-weight:600;color:#1e293b;font-size:12.5px">'+d.name+'</span></div>';
            }},
            {data:'slug',render:function(d){return'<code style="font-size:10px;background:#f1f5f9;padding:2px 7px;border-radius:5px;color:#64748b">'+d+'</code>'}},
            {data:'parent',render:function(d){return'<span style="font-size:12.5px;color:#64748b">'+d+'</span>'}},
            {data:'products_count',render:function(d){return'<span style="font-weight:600;color:#1e293b;font-size:12.5px"><i class="fas fa-box" style="font-size:10px;color:#94a3b8;margin-right:3px"></i>'+d+'</span>'}},
            {data:'status',render:function(d){var c=d?'#ecfdf5,#065f46':'#f1f5f9,#64748b';return'<span style="padding:3px 10px;font-size:11px;border-radius:20px;font-weight:600;background:'+c.split(',')[0]+';color:'+c.split(',')[1]+'">'+(d?'Active':'Inactive')+'</span>'}},
            {data:null,orderable:false,render:function(d){return'<div style="display:flex;align-items:center;justify-content:center;gap:6px"><a href="'+d.edit_url+'" class="abtn abtn-v tip" data-t="Edit"><i class="fas fa-pen" style="font-size:12px"></i></a><button class="abtn abtn-r tip" data-t="Delete" onclick="delC(\''+d.delete_url+'\')"><i class="fas fa-trash" style="font-size:12px"></i></button></div>'}}
        ],
        order:[[0,'asc']]
    });
});
function delC(u){if(!confirm('Delete this category?'))return;var f=document.createElement('form');f.method='POST';f.action=u;f.innerHTML='<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">';document.body.appendChild(f);f.submit()}
</script>
@endpush
