@extends('admin.layout')
@section('page-title', 'Order Details')

@section('content')
<div style="margin-bottom:20px">
    <a href="{{ route('admin.orders.index') }}" style="display:inline-flex;align-items:center;gap:6px;color:#6366f1;font-weight:600;font-size:13px;text-decoration:none"><i class="fas fa-arrow-left" style="font-size:11px"></i> Back to Orders</a>
</div>

<div style="background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:16px;padding:24px;margin-bottom:20px;color:#fff;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px">
    <div>
        <p style="font-size:11px;color:rgba(255,255,255,.7);margin-bottom:4px">Order Number</p>
        <h2 style="font-size:20px;font-weight:800">{{ $order->order_number }}</h2>
        <p style="font-size:11px;color:rgba(255,255,255,.7);margin-top:4px"><i class="far fa-calendar-alt" style="margin-right:4px"></i>{{ $order->created_at->format('d M Y, h:i A') }}</p>
    </div>
    <div style="display:flex;gap:10px">
        <div style="background:rgba(255,255,255,.15);border-radius:12px;padding:10px 16px;text-align:center"><p style="font-size:10px;color:rgba(255,255,255,.7)">Status</p><p style="font-weight:700;font-size:12.5px">{{ ucfirst($order->status) }}</p></div>
        <div style="background:rgba(255,255,255,.15);border-radius:12px;padding:10px 16px;text-align:center"><p style="font-size:10px;color:rgba(255,255,255,.7)">Payment</p><p style="font-weight:700;font-size:12.5px">{{ ucfirst($order->payment_status) }}</p></div>
        <div style="background:rgba(255,255,255,.15);border-radius:12px;padding:10px 16px;text-align:center"><p style="font-size:10px;color:rgba(255,255,255,.7)">Total</p><p style="font-weight:700;font-size:12.5px">&#8377;{{ number_format($order->total, 2) }}</p></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px">
    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="card" style="overflow:hidden">
            <div style="padding:18px 20px;border-bottom:1px solid #f1f5f9;background:#f8fafc"><h3 style="font-weight:700;color:#0f172a;font-size:14px;display:flex;align-items:center;gap:8px"><i class="fas fa-shopping-cart" style="color:#6366f1;font-size:13px"></i> Items ({{ $order->items->count() }})</h3></div>
            @foreach($order->items as $item)
            <div style="padding:14px 20px;border-bottom:1px solid #f8fafc;display:flex;align-items:center;gap:12px">
                <div style="width:48px;height:48px;background:#f1f5f9;border-radius:12px;overflow:hidden;flex-shrink:0">
                    @if($item->product && $item->product->image)
                        <img src="{{ $item->product->image_url }}" data-fallback-src="{{ $item->product->image_fallback_url }}" onerror="imgFallback(this)" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center"><i class="fas fa-image" style="color:#cbd5e1"></i></div>
                    @endif
                </div>
                <div style="flex:1"><p style="font-weight:600;color:#1e293b;font-size:13px">{{ $item->product_name }}</p><p style="font-size:11px;color:#94a3b8">&#8377;{{ number_format($item->price, 2) }} x {{ $item->quantity }}</p></div>
                <p style="font-weight:700;color:#0f172a">&#8377;{{ number_format($item->subtotal, 2) }}</p>
            </div>
            @endforeach
            <div style="background:#f8fafc;padding:16px 20px;display:flex;flex-direction:column;gap:6px">
                <div style="display:flex;justify-content:space-between;font-size:12.5px"><span style="color:#94a3b8">Subtotal</span><span style="font-weight:600">&#8377;{{ number_format($order->subtotal, 2) }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:12.5px"><span style="color:#94a3b8">Shipping</span><span style="font-weight:600;{{ $order->shipping == 0 ? 'color:#059669' : '' }}">{{ $order->shipping == 0 ? 'FREE' : '&#8377;' . number_format($order->shipping, 2) }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:12.5px"><span style="color:#94a3b8">Tax (GST 18%)</span><span style="font-weight:600">&#8377;{{ number_format($order->tax, 2) }}</span></div>
                <div style="display:flex;justify-content:space-between;font-size:17px;font-weight:800;border-top:1px solid #e5e7eb;padding-top:8px;margin-top:4px"><span>Total</span><span style="color:#6366f1">&#8377;{{ number_format($order->total, 2) }}</span></div>
            </div>
        </div>
    </div>
    <div style="display:flex;flex-direction:column;gap:20px">
        <div class="card" style="padding:20px">
            <h3 style="font-weight:700;color:#0f172a;font-size:14px;margin-bottom:14px;display:flex;align-items:center;gap:8px"><i class="fas fa-cog" style="color:#64748b;font-size:12px"></i> Update Status</h3>
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" style="display:flex;flex-direction:column;gap:12px">
                @csrf @method('PATCH')
                <div>
                    <label style="font-size:10px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:6px">Order Status</label>
                    <select name="status" class="fi">
                        @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                            <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:10px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:6px">Payment Status</label>
                    <select name="payment_status" class="fi">
                        @foreach(['pending','paid','failed'] as $p)
                            <option value="{{ $p }}" {{ $order->payment_status == $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="gbtn" style="width:100%;justify-content:center"><i class="fas fa-sync-alt" style="font-size:12px"></i> Update</button>
            </form>
        </div>
        <div class="card" style="padding:20px">
            <h3 style="font-weight:700;color:#0f172a;font-size:14px;margin-bottom:14px;display:flex;align-items:center;gap:8px"><i class="fas fa-user" style="color:#6366f1;font-size:12px"></i> Customer</h3>
            <div style="display:flex;flex-direction:column;gap:8px">
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-user" style="color:#94a3b8;width:16px;font-size:11px"></i><div><p style="font-size:10px;color:#94a3b8">Name</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ $order->name }}</p></div></div>
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-envelope" style="color:#94a3b8;width:16px;font-size:11px"></i><div><p style="font-size:10px;color:#94a3b8">Email</p><p style="font-size:12.5px;font-weight:600;color:#1e293b;word-break:break-all">{{ $order->email }}</p></div></div>
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-phone" style="color:#94a3b8;width:16px;font-size:11px"></i><div><p style="font-size:10px;color:#94a3b8">Phone</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ $order->phone }}</p></div></div>
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-map-marker-alt" style="color:#94a3b8;width:16px;font-size:11px"></i><div><p style="font-size:10px;color:#94a3b8">Address</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ $order->address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->zip_code }}</p></div></div>
                <div style="display:flex;align-items:center;gap:10px;padding:10px;background:#f8fafc;border-radius:10px"><i class="fas fa-credit-card" style="color:#94a3b8;width:16px;font-size:11px"></i><div><p style="font-size:10px;color:#94a3b8">Payment</p><p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ strtoupper($order->payment_method) }}</p></div></div>
            </div>
        </div>
    </div>
</div>
@endsection
