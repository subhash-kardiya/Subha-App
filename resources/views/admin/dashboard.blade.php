@extends('admin.layout')
@section('page-title', 'Dashboard')

@section('content')
<!-- STAT CARDS -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px" class="sg">
    <div class="card stat" style="padding:14px 16px">
        <div style="display:flex;align-items:center;gap:12px">
            <div style="width:38px;height:38px;background:#eef2ff;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-shopping-bag" style="color:#6366f1;font-size:14px"></i></div>
            <div style="flex:1;min-width:0">
                <p style="font-size:10px;color:#94a3b8;margin-bottom:2px">Total Orders</p>
                <p class="ct" data-n="{{ $stats['totalOrders'] }}" style="font-size:22px;font-weight:800;color:#0f172a;line-height:1">0</p>
            </div>
            <span style="font-size:9px;color:#059669;background:#ecfdf5;padding:2px 6px;border-radius:20px;font-weight:600;flex-shrink:0"><i class="fas fa-arrow-up" style="font-size:7px;margin-right:1px"></i>12%</span>
        </div>
    </div>
    <div class="card stat" style="padding:14px 16px">
        <div style="display:flex;align-items:center;gap:12px">
            <div style="width:38px;height:38px;background:#ecfdf5;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-rupee-sign" style="color:#10b981;font-size:14px"></i></div>
            <div style="flex:1;min-width:0">
                <p style="font-size:10px;color:#94a3b8;margin-bottom:2px">Total Revenue</p>
                <p class="ct" data-n="{{ $stats['totalRevenue'] }}" style="font-size:22px;font-weight:800;color:#0f172a;line-height:1">0</p>
            </div>
            <span style="font-size:9px;color:#059669;background:#ecfdf5;padding:2px 6px;border-radius:20px;font-weight:600;flex-shrink:0"><i class="fas fa-arrow-up" style="font-size:7px;margin-right:1px"></i>8%</span>
        </div>
    </div>
    <div class="card stat" style="padding:14px 16px">
        <div style="display:flex;align-items:center;gap:12px">
            <div style="width:38px;height:38px;background:#ede9fe;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-users" style="color:#8b5cf6;font-size:14px"></i></div>
            <div style="flex:1;min-width:0">
                <p style="font-size:10px;color:#94a3b8;margin-bottom:2px">Customers</p>
                <p class="ct" data-n="{{ $stats['totalUsers'] }}" style="font-size:22px;font-weight:800;color:#0f172a;line-height:1">0</p>
            </div>
            <span style="font-size:9px;color:#059669;background:#ecfdf5;padding:2px 6px;border-radius:20px;font-weight:600;flex-shrink:0"><i class="fas fa-arrow-up" style="font-size:7px;margin-right:1px"></i>5%</span>
        </div>
    </div>
    <div class="card stat" style="padding:14px 16px">
        <div style="display:flex;align-items:center;gap:12px">
            <div style="width:38px;height:38px;background:#fef3c7;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-clock" style="color:#f59e0b;font-size:14px"></i></div>
            <div style="flex:1;min-width:0">
                <p style="font-size:10px;color:#94a3b8;margin-bottom:2px">Pending</p>
                <p class="ct" data-n="{{ $stats['pendingOrders'] }}" style="font-size:22px;font-weight:800;color:#0f172a;line-height:1">0</p>
            </div>
            <span style="font-size:9px;color:#d97706;background:#fef3c7;padding:2px 6px;border-radius:20px;font-weight:600;flex-shrink:0">Pending</span>
        </div>
    </div>
</div>

<!-- CHARTS -->
<div style="display:grid;grid-template-columns:1.6fr 1fr;gap:16px;margin-bottom:20px">
    <div class="card" style="padding:18px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
            <div>
                <h3 style="font-size:14px;font-weight:700;color:#0f172a">Revenue Overview</h3>
                <p style="font-size:11px;color:#94a3b8">Last 7 days</p>
            </div>
            <div style="display:flex;align-items:center;gap:5px"><span class="pulse" style="width:6px;height:6px;background:#10b981;border-radius:50%"></span><span style="font-size:10px;color:#94a3b8">Live</span></div>
        </div>
        <div style="position:relative;width:100%;height:260px">
            <canvas id="revChart"></canvas>
        </div>
    </div>
    <div class="card" style="padding:18px">
        <h3 style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:14px">Order Status</h3>
        <div style="position:relative;width:100%;height:260px;display:flex;align-items:center;justify-content:center">
            <canvas id="stChart"></canvas>
        </div>
    </div>
</div>

<!-- RECENT -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
    <div class="card" style="overflow:hidden">
        <div style="padding:18px 20px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
            <h3 style="font-weight:700;color:#0f172a;font-size:14px">Recent Orders</h3>
            <a href="{{ route('admin.orders.index') }}" style="font-size:12px;color:#6366f1;font-weight:600;text-decoration:none">View All</a>
        </div>
        @foreach($recentOrders as $o)
        <div style="padding:14px 20px;border-bottom:1px solid #f8fafc;display:flex;justify-content:space-between;align-items:center">
            <div>
                <p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ $o->order_number }}</p>
                <p style="font-size:10px;color:#94a3b8">{{ $o->user->name ?? 'Guest' }}</p>
            </div>
            <div style="text-align:right">
                <p style="font-size:12.5px;font-weight:700;color:#0f172a">&#8377;{{ number_format($o->total, 2) }}</p>
                <span class="bdg bdg-{{ $o->status }}">{{ ucfirst($o->status) }}</span>
            </div>
        </div>
        @endforeach
    </div>
    <div class="card" style="overflow:hidden">
        <div style="padding:18px 20px;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
            <h3 style="font-weight:700;color:#0f172a;font-size:14px">Latest Products</h3>
            <a href="{{ route('admin.products.index') }}" style="font-size:12px;color:#6366f1;font-weight:600;text-decoration:none">View All</a>
        </div>
        @foreach($latestProducts as $p)
        <div style="padding:14px 20px;border-bottom:1px solid #f8fafc;display:flex;justify-content:space-between;align-items:center">
            <div>
                <p style="font-size:12.5px;font-weight:600;color:#1e293b">{{ Str::limit($p->name, 28) }}</p>
                <p style="font-size:10px;color:#94a3b8">{{ $p->category->name ?? 'N/A' }}</p>
            </div>
            <div style="text-align:right">
                <p style="font-size:12.5px;font-weight:700;color:#0f172a">&#8377;{{ number_format($p->price, 2) }}</p>
                @if($p->discount_percent)
                <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;margin-top:4px;flex-wrap:wrap">
                    <span style="font-size:10px;color:#94a3b8;text-decoration:line-through">&#8377;{{ number_format($p->compare_price, 2) }}</span>
                    <span style="font-size:10px;background:#fee2e2;color:#b91c1c;padding:2px 6px;border-radius:20px;font-weight:700">-{{ $p->discount_percent }}%</span>
                </div>
                @endif
                <span style="font-size:10px;padding:2px 8px;border-radius:20px;font-weight:600;{{ $p->stock > 0 ? 'background:#ecfdf5;color:#065f46' : 'background:#fef2f2;color:#991b1b' }}">Stock: {{ $p->stock }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>.sg{grid-template-columns:repeat(4,1fr)}@media(max-width:1024px){.sg{grid-template-columns:repeat(2,1fr)}}@media(max-width:640px){.sg{grid-template-columns:1fr}}</style>

@endsection

@push('scripts')
<script>
$(function(){
    document.querySelectorAll('.ct').forEach(function(el){countUp(el,parseFloat(el.dataset.n))});

    $.get('{{ route("admin.chartData") }}',function(d){
        var ctx=document.getElementById('revChart').getContext('2d');
        var g=ctx.createLinearGradient(0,0,0,260);
        g.addColorStop(0,'rgba(99,102,241,.15)');g.addColorStop(1,'rgba(99,102,241,0)');

        new Chart(ctx,{
            type:'line',
            data:{labels:d.labels,datasets:[
                {label:'Revenue',data:d.revenue,borderColor:'#6366f1',backgroundColor:g,fill:true,tension:.4,pointBackgroundColor:'#6366f1',pointBorderColor:'#fff',pointBorderWidth:2,pointRadius:4,pointHoverRadius:6,borderWidth:2.5},
                {label:'Orders',data:d.orders,borderColor:'#10b981',backgroundColor:'rgba(16,185,129,.05)',fill:true,tension:.4,pointBackgroundColor:'#10b981',pointBorderColor:'#fff',pointBorderWidth:2,pointRadius:4,pointHoverRadius:6,borderWidth:2.5,yAxisID:'y1'}
            ]},
            options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},plugins:{legend:{position:'top',labels:{usePointStyle:true,pointStyle:'circle',padding:16,font:{size:11}}}},scales:{y:{beginAtZero:true,grid:{color:'#f1f5f9'},ticks:{font:{size:10}}},y1:{beginAtZero:true,position:'right',grid:{drawOnChartArea:false},ticks:{font:{size:10}}},x:{grid:{display:false},ticks:{font:{size:10}}}}}
        });

        new Chart(document.getElementById('stChart'),{
            type:'doughnut',
            data:{labels:['Pending','Processing','Shipped','Delivered','Cancelled'],datasets:[{data:Object.values(d.statusCounts),backgroundColor:['#f59e0b','#3b82f6','#8b5cf6','#10b981','#ef4444'],borderWidth:0,hoverOffset:8,borderRadius:4}]},
            options:{responsive:true,maintainAspectRatio:false,cutout:'68%',plugins:{legend:{position:'bottom',labels:{padding:12,usePointStyle:true,pointStyle:'circle',font:{size:11}}}}}
        });
    });
});
</script>
@endpush
