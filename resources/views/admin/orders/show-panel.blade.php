<div style="position:sticky;top:0;background:#fff;z-index:10;border-bottom:1px solid #e5e7eb">
    <div style="padding:18px 20px;display:flex;align-items:center;justify-content:space-between">
        <div>
            <h3 style="font-size:16px;font-weight:700;color:#0f172a">Order Details</h3>
            <p style="font-size:12px;color:#94a3b8">{{ $order->order_number }}</p>
        </div>
        <button onclick="closeSp()" style="width:36px;height:36px;border-radius:10px;border:none;background:#f1f5f9;cursor:pointer;display:flex;align-items:center;justify-content:center"><i class="fas fa-times" style="color:#64748b;font-size:13px"></i></button>
    </div>
</div>

<div style="padding:20px;display:flex;flex-direction:column;gap:18px">
    <div style="display:flex;gap:10px">
        <div style="flex:1;background:#f8fafc;border-radius:12px;padding:12px;text-align:center"><p style="font-size:10px;color:#94a3b8;margin-bottom:4px">Status</p><span class="bdg bdg-{{ $order->status }}">{{ ucfirst($order->status) }}</span></div>
        <div style="flex:1;background:#f8fafc;border-radius:12px;padding:12px;text-align:center"><p style="font-size:10px;color:#94a3b8;margin-bottom:4px">Payment</p><span class="bdg bdg-{{ $order->payment_status }}">{{ ucfirst($order->payment_status) }}</span></div>
        <div style="flex:1;background:#f8fafc;border-radius:12px;padding:12px;text-align:center"><p style="font-size:10px;color:#94a3b8;margin-bottom:4px">Date</p><p style="font-size:12.5px;font-weight:600;color:#0f172a">{{ $order->created_at->format('d M Y') }}</p></div>
    </div>

    <div>
        <h4 style="font-weight:700;color:#0f172a;font-size:13px;margin-bottom:10px;display:flex;align-items:center;gap:6px"><i class="fas fa-shopping-cart" style="color:#6366f1;font-size:12px"></i> Items ({{ $order->items->count() }})</h4>
        <div style="display:flex;flex-direction:column;gap:8px">
            @foreach($order->items as $item)
            <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:12px">
                <div style="width:44px;height:44px;background:#fff;border-radius:10px;overflow:hidden;flex-shrink:0;box-shadow:0 1px 3px rgba(0,0,0,.06)">
                    @if($item->product && $item->product->image)
                        <img src="{{ $item->product->image_url }}" data-fallback-src="{{ $item->product->image_fallback_url }}" onerror="imgFallback(this)" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center"><i class="fas fa-image" style="color:#cbd5e1;font-size:12px"></i></div>
                    @endif
                </div>
                <div style="flex:1;min-width:0">
                    <p style="font-size:12.5px;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $item->product_name }}</p>
                    <p style="font-size:10px;color:#94a3b8">&#8377;{{ number_format($item->price, 2) }} x {{ $item->quantity }}</p>
                </div>
                <p style="font-size:12.5px;font-weight:700;color:#0f172a">&#8377;{{ number_format($item->subtotal, 2) }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <div style="background:#f8fafc;border-radius:12px;padding:14px;display:flex;flex-direction:column;gap:6px">
        <div style="display:flex;justify-content:space-between;font-size:12px"><span style="color:#94a3b8">Subtotal</span><span style="font-weight:600;color:#1e293b">&#8377;{{ number_format($order->subtotal, 2) }}</span></div>
        <div style="display:flex;justify-content:space-between;font-size:12px"><span style="color:#94a3b8">Shipping</span><span style="font-weight:600;{{ $order->shipping == 0 ? 'color:#059669' : 'color:#1e293b' }}">{{ $order->shipping == 0 ? 'FREE' : '&#8377;' . number_format($order->shipping, 2) }}</span></div>
        <div style="display:flex;justify-content:space-between;font-size:12px"><span style="color:#94a3b8">Tax (GST 18%)</span><span style="font-weight:600;color:#1e293b">&#8377;{{ number_format($order->tax, 2) }}</span></div>
        <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:700;border-top:1px solid #e5e7eb;padding-top:8px;margin-top:4px"><span>Total</span><span style="color:#6366f1">&#8377;{{ number_format($order->total, 2) }}</span></div>
    </div>

    <div>
        <h4 style="font-weight:700;color:#0f172a;font-size:13px;margin-bottom:10px;display:flex;align-items:center;gap:6px"><i class="fas fa-user" style="color:#6366f1;font-size:12px"></i> Customer</h4>
        <div style="display:flex;flex-direction:column;gap:6px">
            <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-user" style="color:#94a3b8;width:16px;font-size:12px"></i><div><p style="font-size:10px;color:#94a3b8">Name</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ $order->name }}</p></div></div>
            <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-envelope" style="color:#94a3b8;width:16px;font-size:12px"></i><div><p style="font-size:10px;color:#94a3b8">Email</p><p style="font-size:12.5px;font-weight:600;color:#1e293b;word-break:break-all">{{ $order->email }}</p></div></div>
            <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-phone" style="color:#94a3b8;width:16px;font-size:12px"></i><div><p style="font-size:10px;color:#94a3b8">Phone</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ $order->phone }}</p></div></div>
            <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-map-marker-alt" style="color:#94a3b8;width:16px;font-size:12px"></i><div><p style="font-size:10px;color:#94a3b8">Address</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ $order->address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->zip_code }}</p></div></div>
            <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-credit-card" style="color:#94a3b8;width:16px;font-size:12px"></i><div><p style="font-size:10px;color:#94a3b8">Payment</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ strtoupper($order->payment_method) }}</p></div></div>
            @if($order->notes)
            <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-sticky-note" style="color:#94a3b8;width:16px;font-size:12px"></i><div><p style="font-size:10px;color:#94a3b8">Notes</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ $order->notes }}</p></div></div>
            @endif
        </div>
    </div>

    <div style="background:#eef2ff;border-radius:12px;padding:14px">
        <h4 style="font-weight:700;color:#0f172a;font-size:12.5px;margin-bottom:10px">Quick Actions</h4>
        <div style="display:flex;flex-wrap:wrap;gap:8px">
            @if($order->status !== 'processing')
            <button onclick="qSt({{ $order->id }},'processing')" style="padding:8px 14px;background:#3b82f6;color:#fff;border:none;border-radius:8px;font-size:11px;font-weight:600;cursor:pointer"><i class="fas fa-cog" style="margin-right:4px"></i>Processing</button>
            @endif
            @if($order->status !== 'shipped')
            <button onclick="qSt({{ $order->id }},'shipped')" style="padding:8px 14px;background:#8b5cf6;color:#fff;border:none;border-radius:8px;font-size:11px;font-weight:600;cursor:pointer"><i class="fas fa-truck" style="margin-right:4px"></i>Shipped</button>
            @endif
            @if($order->status !== 'delivered')
            <button onclick="qSt({{ $order->id }},'delivered')" style="padding:8px 14px;background:#10b981;color:#fff;border:none;border-radius:8px;font-size:11px;font-weight:600;cursor:pointer"><i class="fas fa-check-circle" style="margin-right:4px"></i>Delivered</button>
            @endif
            @if($order->status !== 'cancelled')
            <button onclick="qSt({{ $order->id }},'cancelled')" style="padding:8px 14px;background:#ef4444;color:#fff;border:none;border-radius:8px;font-size:11px;font-weight:600;cursor:pointer"><i class="fas fa-times-circle" style="margin-right:4px"></i>Cancel</button>
            @endif
        </div>
    </div>
</div>

<script>
function qSt(id,s){var b=event.target,o=b.innerHTML;b.innerHTML='<i class="fas fa-spinner fa-spin" style="margin-right:4px"></i>Updating...';b.disabled=true;
$.ajax({url:'/admin/orders/'+id+'/status',type:'PATCH',data:{status:s,_token:'{{ csrf_token() }}'},success:function(){toast('Order updated to '+s,'success');closeSp();$('#oT').DataTable().draw()},error:function(){toast('Failed','error');b.innerHTML=o;b.disabled=false}})}
</script>
