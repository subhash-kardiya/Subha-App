@extends('admin.layout')
@section('page-title', 'Add Coupon')

@section('content')
<div style="margin-bottom:20px">
    <a href="{{ route('admin.coupons.index') }}" style="display:inline-flex;align-items:center;gap:6px;color:#6366f1;font-weight:600;font-size:13px;text-decoration:none"><i class="fas fa-arrow-left" style="font-size:11px"></i> Back</a>
</div>

<form action="{{ route('admin.coupons.store') }}" method="POST">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 300px;gap:20px">
        <div style="display:flex;flex-direction:column;gap:20px">
            <div class="card" style="padding:24px">
                <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:16px;display:flex;align-items:center;gap:8px"><i class="fas fa-tag" style="color:#6366f1;font-size:14px"></i> Coupon Details</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Coupon Code *</label>
                        <input type="text" name="code" value="{{ old('code') }}" required placeholder="e.g. SAVE20" class="fi" style="text-transform:uppercase;letter-spacing:1px;font-weight:700">
                        @error('code') <p style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Discount Type *</label>
                        <select name="type" required class="fi" id="discType">
                            <option value="percentage" {{ old('type')=='percentage'?'selected':'' }}>Percentage (%)</option>
                            <option value="fixed" {{ old('type')=='fixed'?'selected':'' }}>Fixed Amount (₹)</option>
                            <option value="buy_x_get_y" {{ old('type')=='buy_x_get_y'?'selected':'' }}>Buy X Get Y Free</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px" id="valLabel">Discount Value *</label>
                        <input type="number" name="value" value="{{ old('value') }}" step="0.01" min="0.01" required placeholder="0" class="fi">
                        @error('value') <p style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</p> @enderror
                    </div>
                    
                    <!-- Free Quantity Field (shown only for Buy X Get Y) -->
                    <div id="freeQtyDiv" @if(old('type') != 'buy_x_get_y') style="display:none;" @endif>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Free Quantity</label>
                        <input type="number" name="free_quantity" value="{{ old('free_quantity') }}" step="1" min="1" placeholder="1" class="fi">
                    </div>
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Minimum Order (₹)</label>
                        <input type="number" name="min_order" value="{{ old('min_order', 0) }}" step="0.01" min="0" placeholder="0" class="fi">
                    </div>
                    <div id="maxDiscDiv">
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Max Discount (₹)</label>
                        <input type="number" name="max_discount" value="{{ old('max_discount') }}" step="0.01" min="0" placeholder="No limit" class="fi">
                    </div>
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Usage Limit</label>
                        <input type="number" name="usage_limit" value="{{ old('usage_limit') }}" min="1" placeholder="Unlimited" class="fi">
                    </div>
                </div>
            </div>
            <div class="card" style="padding:24px">
                <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:16px;display:flex;align-items:center;gap:8px"><i class="fas fa-calendar-alt" style="color:#8b5cf6;font-size:14px"></i> Validity Period</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Start Date</label>
                        <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="fi">
                    </div>
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Expiry Date</label>
                        <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" class="fi">
                    </div>
                </div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:20px">
            <div class="card" style="padding:20px">
                <h3 style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:12px;display:flex;align-items:center;gap:8px"><i class="fas fa-cog" style="color:#64748b;font-size:13px"></i> Settings</h3>
                <label style="display:flex;align-items:center;justify-content:space-between;padding:10px;background:#f8fafc;border-radius:10px;cursor:pointer">
                    <span style="font-size:12.5px;font-weight:500;color:#334155"><i class="fas fa-check-circle" style="color:#10b981;margin-right:6px;font-size:11px"></i>Active</span>
                    <input type="hidden" name="status" value="0">
                    <input type="checkbox" name="status" value="1" {{ old('status',true)?'checked':'' }}>
                </label>
            </div>

            <!-- Preview Card -->
            <div class="card" style="padding:20px;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff">
                <p style="font-size:10px;color:rgba(255,255,255,.7);margin-bottom:6px">COUPON PREVIEW</p>
                <p id="previewCode" style="font-size:20px;font-weight:800;letter-spacing:2px;margin-bottom:4px">YOUR CODE</p>
                <p id="previewDisc" style="font-size:14px;font-weight:600">0% OFF</p>
                <p id="previewMin" style="font-size:11px;color:rgba(255,255,255,.7);margin-top:6px">Min order: ₹0</p>
            </div>

            <button type="submit" class="gbtn" style="width:100%;justify-content:center;padding:12px"><i class="fas fa-save" style="font-size:12px"></i> Create Coupon</button>
        </div>
    </div>
</form>

@push('scripts')
<script>
$('input[name="code"]').on('input',function(){$('#previewCode').text($(this).val().toUpperCase()||'YOUR CODE')});
$('input[name="value"]').on('input',updatePreview);
$('select[name="type"]').on('change',function(){
    updatePreview();
    // Show/hide free quantity field based on discount type
    if($(this).val() === 'buy_x_get_y'){
        $('#freeQtyDiv').show();
    } else {
        $('#freeQtyDiv').hide();
    }
});
$('input[name="min_order"]').on('input',function(){$('#previewMin').text('Min order: ₹'+($(this).val()||0))});
$('input[name="free_quantity"]').on('input',updatePreview);

function updatePreview(){
    var v=$('input[name="value"]').val()||0;
    var t=$('select[name="type"]').val();
    var fq=$('input[name="free_quantity"]').val()||0;
    
    if(t==='percentage'){
        $('#previewDisc').text(v+'% OFF');
    } else if(t==='fixed'){
        $('#previewDisc').text('₹'+v+' OFF');
    } else if(t==='buy_x_get_y'){
        $('#previewDisc').text('Buy '+v+' Get '+fq+' Free');
    } else {
        $('#previewDisc').text('');
    }
    
    // Show/hide max discount field
    if(t==='percentage'){$('#maxDiscDiv').show()}else{$('#maxDiscDiv').hide()}
}
</script>
@endpush
@endsection
