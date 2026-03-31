@extends('admin.layout')
@section('page-title', 'Orders')

@section('content')
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;margin-bottom:20px;gap:12px">
    <div>
        <h2 style="font-size:22px;font-weight:800;color:#0f172a">Orders</h2>
        <p style="font-size:12px;color:#94a3b8">Manage all customer orders</p>
    </div>
    <div style="display:flex;gap:10px">
        <div style="display:flex;align-items:center;gap:6px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:7px 12px">
            <i class="fas fa-filter" style="color:#94a3b8;font-size:12px"></i>
            <select id="fSt" style="border:none;background:transparent;font-size:12px;outline:none;color:#334155">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <div style="display:flex;align-items:center;gap:6px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:7px 12px">
            <i class="fas fa-credit-card" style="color:#94a3b8;font-size:12px"></i>
            <select id="fPay" style="border:none;background:transparent;font-size:12px;outline:none;color:#334155">
                <option value="">All Payment</option>
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="failed">Failed</option>
            </select>
        </div>
    </div>
</div>

<div class="card dt-wrap" style="padding:16px;overflow:hidden">
    <table id="oT" class="dt">
        <thead><tr><th>Order</th><th>Customer</th><th>Amount</th><th>Status</th><th>Payment</th><th>Date</th><th style="text-align:center">Actions</th></tr></thead>
        <tbody></tbody>
    </table>
</div>

@endsection

@push('scripts')
<script>
$(function(){
    var t=$('#oT').DataTable({
        processing:true,serverSide:true,
        ajax:{url:'{{ route("admin.orders.data") }}',data:function(d){d.status=$('#fSt').val();d.payment_status=$('#fPay').val()}},
        columns:[
            {data:'order_number',render:function(d){return'<span style="font-weight:700;color:#0f172a;font-size:12.5px">'+d+'</span>'}},
            {data:null,render:function(d){return'<div><p style="font-weight:600;color:#1e293b;font-size:12.5px">'+d.customer_name+'</p><p style="font-size:10px;color:#94a3b8">'+d.customer_email+'</p></div>'}},
            {data:'total',render:function(d){return'<span style="font-weight:700;color:#0f172a">&#8377;'+d+'</span>'}},
            {data:'status',render:function(d){return'<span class="bdg bdg-'+d+'">'+d.charAt(0).toUpperCase()+d.slice(1)+'</span>'}},
            {data:'payment_status',render:function(d){return'<span class="bdg bdg-'+d+'">'+d.charAt(0).toUpperCase()+d.slice(1)+'</span>'}},
            {data:'date',render:function(d){return'<span style="font-size:12.5px;color:#64748b">'+d+'</span>'}},
            {data:null,orderable:false,render:function(d){return'<div style="display:flex;align-items:center;justify-content:center;gap:6px"><button class="abtn abtn-v tip" data-t="View" onclick="viewO('+d.id+')"><i class="fas fa-eye" style="font-size:12px"></i></button><button class="abtn abtn-g tip" data-t="Approve" onclick="updO('+d.id+',\'processing\')"><i class="fas fa-check" style="font-size:12px"></i></button><button class="abtn abtn-g tip" data-t="Complete" onclick="updO('+d.id+',\'delivered\')"><i class="fas fa-check-double" style="font-size:12px"></i></button></div>'}}
        ],
        order:[[0,'desc']]
    });
    $('#fSt,#fPay').on('change',function(){t.draw()});
});

function viewO(id){$.get('/admin/orders/'+id,function(h){openSp(h)})}
function updO(id,s){var b=event.target.closest('.abtn'),o=b.innerHTML;b.innerHTML='<i class="fas fa-spinner fa-spin" style="font-size:12px"></i>';b.disabled=true;
$.ajax({url:'/admin/orders/'+id+'/status',type:'PATCH',data:{status:s,_token:'{{ csrf_token() }}'},success:function(){toast('Order updated to '+s,'success');$('#oT').DataTable().draw()},error:function(){toast('Failed','error');b.innerHTML=o;b.disabled=false}})}
</script>
@endpush
