@extends('admin.layout')
@section('page-title', 'Products')

@section('content')
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-bottom:20px;gap:12px">
    <div>
        <h2 style="font-size:22px;font-weight:800;color:#0f172a">Products</h2>
        <p style="font-size:12px;color:#94a3b8">Manage your product inventory</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="gbtn"><i class="fas fa-plus" style="font-size:12px"></i> Add Product</a>
</div>

<div class="card dt-wrap" style="padding:16px;overflow:hidden">
    <div style="display:flex;gap:10px;margin-bottom:12px">
        <div style="display:flex;align-items:center;gap:6px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px;padding:7px 12px">
            <i class="fas fa-layer-group" style="color:#94a3b8;font-size:12px"></i>
            <select id="fCat" style="border:none;background:transparent;font-size:12px;outline:none;color:#334155"><option value="">All Categories</option></select>
        </div>
        <div style="display:flex;align-items:center;gap:6px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px;padding:7px 12px">
            <i class="fas fa-toggle-on" style="color:#94a3b8;font-size:12px"></i>
            <select id="fSt" style="border:none;background:transparent;font-size:12px;outline:none;color:#334155"><option value="">All Status</option><option value="1">Active</option><option value="0">Inactive</option></select>
        </div>
    </div>
    <table id="pT" class="dt">
        <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th style="text-align:center">Actions</th></tr></thead>
        <tbody></tbody>
    </table>
</div>

@endsection

@push('scripts')
<script>
$(function(){
    var cats=@json(\App\Models\Category::where('status',true)->get(['id','name']));
    cats.forEach(function(c){$('#fCat').append('<option value="'+c.id+'">'+c.name+'</option>')});

    var t=$('#pT').DataTable({
        processing:true,serverSide:true,
        ajax:{url:'{{ route("admin.products.data") }}',data:function(d){d.category_id=$('#fCat').val();d.status=$('#fSt').val()}},
        columns:[
            {data:null,render:function(d){
                var img=d.image_url?'<img src="'+d.image_url+'" data-fallback-src="'+d.image_fallback_url+'" onerror="imgFallback(this)" style="width:40px;height:40px;border-radius:10px;object-fit:cover">':'<div style="width:40px;height:40px;background:#f1f5f9;border-radius:10px;display:flex;align-items:center;justify-content:center"><i class="fas fa-image" style="color:#cbd5e1;font-size:12px"></i></div>';
                var b='';if(d.is_featured)b+='<span style="font-size:9px;background:#dbeafe;color:#1e40af;padding:1px 6px;border-radius:20px;margin-left:3px;font-weight:600">Featured</span>';if(d.is_trending)b+='<span style="font-size:9px;background:#fef3c7;color:#92400e;padding:1px 6px;border-radius:20px;margin-left:3px;font-weight:600">Trending</span>';
                return'<div style="display:flex;align-items:center;gap:10px">'+img+'<div><p style="font-weight:600;color:#1e293b;font-size:12.5px">'+d.name+'</p><p style="font-size:10px;color:#94a3b8">'+(d.brand||'')+b+'</p></div></div>';
            }},
            {data:'category',render:function(d){return'<span style="font-size:12.5px;color:#64748b">'+d+'</span>'}},
            {data:null,render:function(d){
                var html='<div style="display:flex;flex-direction:column;gap:3px"><span style="font-weight:700;color:#0f172a">&#8377;'+d.price+'</span>';
                if(d.compare_price&&d.discount_percent){
                    html+='<div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap"><span style="font-size:11px;color:#94a3b8;text-decoration:line-through">&#8377;'+d.compare_price+'</span><span style="font-size:10px;background:#fee2e2;color:#b91c1c;padding:2px 6px;border-radius:20px;font-weight:700">-'+d.discount_percent+'%</span></div>';
                }
                html+='</div>';
                return html;
            }},
            {data:'stock',render:function(d){var c=d>0?'#ecfdf5,#065f46':'#fef2f2,#991b1b';return'<span style="padding:3px 10px;font-size:11px;border-radius:20px;font-weight:600;background:'+c.split(',')[0]+';color:'+c.split(',')[1]+'">'+d+'</span>'}},
            {data:'status',render:function(d){var c=d?'#ecfdf5,#065f46':'#f1f5f9,#64748b';return'<span style="padding:3px 10px;font-size:11px;border-radius:20px;font-weight:600;background:'+c.split(',')[0]+';color:'+c.split(',')[1]+'">'+(d?'Active':'Inactive')+'</span>'}},
            {data:null,orderable:false,render:function(d){return'<div style="display:flex;align-items:center;justify-content:center;gap:6px"><a href="'+d.edit_url+'" class="abtn abtn-v tip" data-t="Edit"><i class="fas fa-pen" style="font-size:12px"></i></a><button class="abtn abtn-r tip" data-t="Delete" onclick="delP(\''+d.delete_url+'\')"><i class="fas fa-trash" style="font-size:12px"></i></button></div>'}}
        ],
        order:[[0,'desc']]
    });
    $('#fCat,#fSt').on('change',function(){t.draw()});
});
function delP(u){if(!confirm('Delete this product?'))return;var f=document.createElement('form');f.method='POST';f.action=u;f.innerHTML='<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">';document.body.appendChild(f);f.submit()}
</script>
@endpush
