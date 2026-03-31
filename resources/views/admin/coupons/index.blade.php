@extends('admin.layout')
@section('page-title', 'Coupons')

@section('content')
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-bottom:20px;gap:12px">
    <div>
        <h2 style="font-size:22px;font-weight:800;color:#0f172a">Coupons</h2>
        <p style="font-size:12px;color:#94a3b8">Manage discount coupons and offers</p>
    </div>
    <a href="{{ route('admin.coupons.create') }}" class="gbtn"><i class="fas fa-plus" style="font-size:12px"></i> Add Coupon</a>
</div>

<div class="card dt-wrap" style="padding:16px;overflow:hidden">
    <div style="display:flex;gap:10px;margin-bottom:12px">
        <div style="display:flex;align-items:center;gap:6px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px;padding:7px 12px">
            <i class="fas fa-tag" style="color:#94a3b8;font-size:12px"></i>
            <select id="fType" style="border:none;background:transparent;font-size:12px;outline:none;color:#334155">
                <option value="">All Types</option>
                <option value="percentage">Percentage</option>
                <option value="fixed">Fixed Amount</option>
            </select>
        </div>
        <div style="display:flex;align-items:center;gap:6px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:10px;padding:7px 12px">
            <i class="fas fa-toggle-on" style="color:#94a3b8;font-size:12px"></i>
            <select id="fSt" style="border:none;background:transparent;font-size:12px;outline:none;color:#334155">
                <option value="">All Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
    </div>
    <table id="cT" class="dt">
        <thead>
            <tr>
                <th>Code</th>
                <th>Discount</th>
                <th>Min Order</th>
                <th>Usage</th>
                <th>Expires</th>
                <th>Status</th>
                <th style="text-align:center">Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

@endsection

@push('scripts')
<script>
$(function(){
    var t=$('#cT').DataTable({
        processing:true,serverSide:true,
        ajax:{url:'{{ route("admin.coupons.data") }}',data:function(d){d.type=$('#fType').val();d.status=$('#fSt').val()}},
        columns:[
            {data:'code',render:function(d){return'<span style="font-weight:700;color:#0f172a;font-size:13px;background:#f1f5f9;padding:3px 10px;border-radius:6px;letter-spacing:.5px">'+d+'</span>'}},
            {data:null,render:function(d){
                var color=d.type==='percentage'?'#6366f1':'#10b981';
                var bg=d.type==='percentage'?'#eef2ff':'#ecfdf5';
                return'<span style="font-weight:700;font-size:13px;color:'+color+';background:'+bg+';padding:4px 10px;border-radius:20px">'+d.label+'</span>';
            }},
            {data:'min_order',render:function(d){return'<span style="font-size:12.5px;color:#64748b">'+(d>0?'₹'+parseFloat(d).toLocaleString('en-IN'):'None')+'</span>'}},
            {data:null,render:function(d){
                var limit=d.usage_limit?d.usage_limit:'∞';
                return'<span style="font-size:12.5px;color:#1e293b;font-weight:600">'+d.used_count+' / '+limit+'</span>';
            }},
            {data:'expires_at',render:function(d){return'<span style="font-size:12px;color:#64748b">'+d+'</span>'}},
            {data:null,render:function(d){
                var valid=d.is_valid;
                var bg=valid?'#ecfdf5':'#fef2f2';
                var tc=valid?'#065f46':'#991b1b';
                var txt=valid?'Active':'Inactive';
                return'<span style="padding:3px 10px;font-size:11px;border-radius:20px;font-weight:600;background:'+bg+';color:'+tc+'">'+txt+'</span>';
            }},
            {data:null,orderable:false,render:function(d){
                return'<div style="display:flex;align-items:center;justify-content:center;gap:6px">'+
                    '<a href="'+d.edit_url+'" class="abtn abtn-v tip" data-t="Edit"><i class="fas fa-pen" style="font-size:12px"></i></a>'+
                    '<button class="abtn abtn-r tip" data-t="Delete" onclick="delC(\''+d.delete_url+'\')"><i class="fas fa-trash" style="font-size:12px"></i></button>'+
                '</div>';
            }}
        ],
        order:[[0,'desc']]
    });
    $('#fType,#fSt').on('change',function(){t.draw()});
});

function delC(u){if(!confirm('Delete this coupon?'))return;var f=document.createElement('form');f.method='POST';f.action=u;f.innerHTML='<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">';document.body.appendChild(f);f.submit()}
</script>
@endpush
