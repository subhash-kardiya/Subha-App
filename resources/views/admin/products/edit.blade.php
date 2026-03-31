@extends('admin.layout')
@section('page-title', 'Edit Product')

@section('content')
<div style="margin-bottom:20px">
    <a href="{{ route('admin.products.index') }}" style="display:inline-flex;align-items:center;gap:6px;color:#6366f1;font-weight:600;font-size:13px;text-decoration:none"><i class="fas fa-arrow-left" style="font-size:11px"></i> Back</a>
</div>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div style="display:grid;grid-template-columns:1fr 300px;gap:20px">
        <div style="display:flex;flex-direction:column;gap:20px">
            <div class="card" style="padding:24px">
                <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:16px;display:flex;align-items:center;gap:8px"><i class="fas fa-info-circle" style="color:#6366f1;font-size:14px"></i> Basic Info</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                    <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Product Name *</label><input type="text" name="name" value="{{ old('name', $product->name) }}" required class="fi"></div>
                    <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Category *</label><select name="category_id" required class="fi"><option value="">Select</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id', $product->category_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
                    <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Brand</label><input type="text" name="brand" value="{{ old('brand', $product->brand) }}" class="fi"></div>
                    <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">SKU</label><input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="fi"></div>
                </div>
            </div>
            <div class="card" style="padding:24px">
                <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:16px;display:flex;align-items:center;gap:8px"><i class="fas fa-rupee-sign" style="color:#10b981;font-size:14px"></i> Pricing</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Original Price (₹) *</label>
                        <input type="number" name="compare_price" value="{{ old('compare_price', $product->compare_price ?? $product->price) }}" step="0.01" min="0" required class="fi">
                    </div>
                    <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Discount (%)</label><input type="number" name="discount_percent" value="{{ old('discount_percent', $product->discount_percent) }}" step="0.01" min="0" max="99.99" placeholder="0.00" class="fi"></div>
                    <div>
                        <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Selling Price (₹)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" class="fi" readonly>
                        <p style="font-size:10px;color:#94a3b8;margin-top:6px">Auto-calculated from original price and discount.</p>
                    </div>
                    <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Stock *</label><input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="fi"></div>
                </div>
            </div>
            <div class="card" style="padding:24px">
                <h3 style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:16px;display:flex;align-items:center;gap:8px"><i class="fas fa-align-left" style="color:#8b5cf6;font-size:14px"></i> Description</h3>
                <div style="display:flex;flex-direction:column;gap:12px">
                    <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Short Description</label><textarea name="short_description" rows="2" class="fi" style="resize:vertical">{{ old('short_description', $product->short_description) }}</textarea></div>
                    <div><label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:6px">Full Description</label><textarea name="description" rows="4" class="fi" style="resize:vertical">{{ old('description', $product->description) }}</textarea></div>
                </div>
            </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:20px">
            <div class="card" style="padding:20px">
                <h3 style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:12px;display:flex;align-items:center;gap:8px"><i class="fas fa-image" style="color:#3b82f6;font-size:13px"></i> Image</h3>
                <div id="imgPrev" style="border:2px dashed #e5e7eb;border-radius:14px;height:160px;display:flex;align-items:center;justify-content:center;background:#f8fafc;margin-bottom:12px;overflow:hidden">
                    @if($product->image)
                        <img src="{{ $product->image_url }}" data-fallback-src="{{ $product->image_fallback_url }}" onerror="imgFallback(this)" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <div style="text-align:center;color:#94a3b8"><i class="fas fa-cloud-upload-alt" style="font-size:28px;margin-bottom:6px"></i><p style="font-size:12px">Preview</p></div>
                    @endif
                </div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <input type="url" name="image_url" value="{{ old('image_url', \App\ImagePath::isRemote($product->image) ? $product->image : '') }}" placeholder="Image URL..." class="fi" style="font-size:12px" id="imgUrl">
                    <div style="text-align:center;font-size:10px;color:#94a3b8">— OR —</div>
                    <input type="file" name="image" accept="image/*" style="font-size:12px" id="imgFile">
                </div>
            </div>
            <div class="card" style="padding:20px">
                <h3 style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:12px;display:flex;align-items:center;gap:8px"><i class="fas fa-cog" style="color:#64748b;font-size:13px"></i> Settings</h3>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px;background:#f8fafc;border-radius:10px;cursor:pointer"><span style="font-size:12.5px;font-weight:500;color:#334155"><i class="fas fa-star" style="color:#f59e0b;margin-right:6px;font-size:11px"></i>Featured</span><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured)?'checked':'' }}></label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px;background:#f8fafc;border-radius:10px;cursor:pointer"><span style="font-size:12.5px;font-weight:500;color:#334155"><i class="fas fa-fire" style="color:#f97316;margin-right:6px;font-size:11px"></i>Trending</span><input type="hidden" name="is_trending" value="0"><input type="checkbox" name="is_trending" value="1" {{ old('is_trending', $product->is_trending)?'checked':'' }}></label>
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:10px;background:#f8fafc;border-radius:10px;cursor:pointer"><span style="font-size:12.5px;font-weight:500;color:#334155"><i class="fas fa-check-circle" style="color:#10b981;margin-right:6px;font-size:11px"></i>Active</span><input type="hidden" name="status" value="0"><input type="checkbox" name="status" value="1" {{ old('status', $product->status)?'checked':'' }}></label>
                </div>
            </div>
            <button type="submit" class="gbtn" style="width:100%;justify-content:center;padding:12px"><i class="fas fa-save" style="font-size:12px"></i> Update Product</button>
        </div>
    </div>
</form>

@push('scripts')
<script>
$('#imgUrl').on('input',function(){var u=$(this).val();if(u)$('#imgPrev').html('<img src="'+u+'" style="width:100%;height:100%;object-fit:cover">')});
$('#imgFile').on('change',function(){if(this.files&&this.files[0]){var r=new FileReader();r.onload=function(e){$('#imgPrev').html('<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:cover">')};r.readAsDataURL(this.files[0])}});

function normalizeDiscount(value) {
    var discount = parseFloat(value);
    if (isNaN(discount) || discount <= 0) {
        return 0;
    }
    return Math.min(discount, 99.99);
}

function updatePricingPreview() {
    var originalPrice = parseFloat($('input[name="compare_price"]').val()) || 0;
    var discount = normalizeDiscount($('input[name="discount_percent"]').val());
    var sellingPrice = '';

    if (originalPrice > 0) {
        sellingPrice = originalPrice.toFixed(2);
        if (discount > 0) {
            sellingPrice = (originalPrice * (1 - (discount / 100))).toFixed(2);
        }
    }

    $('input[name="price"]').val(sellingPrice);
}

$('input[name="compare_price"], input[name="discount_percent"]').on('input', updatePricingPreview);
$('input[name="discount_percent"]').on('blur', function() {
    var discount = normalizeDiscount($(this).val());
    $(this).val(discount ? discount.toFixed(2) : '');
    updatePricingPreview();
});

updatePricingPreview();
</script>
@endpush
@endsection
