<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CouponController extends Controller
{
    public function index()
    {
        return view('admin.coupons.index');
    }

    public function data(Request $request)
    {
        $query = Coupon::query();
        $totalRecords = $query->count();

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where('code', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $totalFiltered = $query->count();

        $columns = ['id', 'code', 'type', 'value', 'used_count', 'status', 'created_at'];
        $orderColumn = $columns[$request->input('order.0.column', 0)] ?? 'id';
        $orderDir = $request->input('order.0.dir', 'desc');
        $query->orderBy($orderColumn, $orderDir);

        $coupons = $query->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get();

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalFiltered,
            'data' => $coupons->map(function ($coupon) {
                return [
                    'id' => $coupon->id,
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'value' => $coupon->value,
                    'label' => $coupon->label,
                    'min_order' => $coupon->min_order,
                    'max_discount' => $coupon->max_discount,
                    'usage_limit' => $coupon->usage_limit,
                    'used_count' => $coupon->used_count,
                    'starts_at' => $coupon->starts_at ? $coupon->starts_at->format('d M Y') : '-',
                    'expires_at' => $coupon->expires_at ? $coupon->expires_at->format('d M Y') : '-',
                    'is_valid' => $coupon->isValid(),
                    'status' => $coupon->status,
                    'edit_url' => route('admin.coupons.edit', $coupon->id),
                    'delete_url' => route('admin.coupons.destroy', $coupon->id),
                ];
            }),
        ]);
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'type' => 'required|in:percentage,fixed,buy_x_get_y',
            'value' => 'required|numeric|min:0.01',
            'free_quantity' => 'nullable|integer|min:1',
            'min_order' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
            'status' => 'boolean',
        ]);

        Coupon::create([
            'code' => strtoupper(Str::trim($request->code)),
            'type' => $request->type,
            'value' => $request->value,
            'free_quantity' => $request->free_quantity,
            'min_order' => $request->min_order ?? 0,
            'max_discount' => $request->max_discount,
            'usage_limit' => $request->usage_limit,
            'starts_at' => $request->starts_at,
            'expires_at' => $request->expires_at,
            'status' => $request->boolean('status', true),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully!');
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $id,
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0.01',
            'min_order' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after_or_equal:starts_at',
            'status' => 'boolean',
        ]);

        $coupon->update([
            'code' => strtoupper(Str::trim($request->code)),
            'type' => $request->type,
            'value' => $request->value,
            'free_quantity' => $request->free_quantity,
            'min_order' => $request->min_order ?? 0,
            'max_discount' => $request->max_discount,
            'usage_limit' => $request->usage_limit,
            'starts_at' => $request->starts_at,
            'expires_at' => $request->expires_at,
            'status' => $request->boolean('status'),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated successfully!');
    }

    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted successfully!');
    }
}
