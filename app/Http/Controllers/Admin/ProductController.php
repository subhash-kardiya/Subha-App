<?php

namespace App\Http\Controllers\Admin;

use App\ImagePath;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products.index');
    }

    public function data(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $totalFiltered = $query->count();

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $totalFiltered = $query->count();

        $columns = ['id', 'name', 'category_id', 'price', 'stock', 'status', 'created_at'];
        $orderColumn = $columns[$request->input('order.0.column', 0)] ?? 'id';
        $orderDir = $request->input('order.0.dir', 'desc');
        $query->orderBy($orderColumn, $orderDir);

        $products = $query->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get();

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => Product::count(),
            'recordsFiltered' => $totalFiltered,
            'data' => $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'image_url' => $product->image ? $product->image_url : null,
                    'image_fallback_url' => $product->image_fallback_url,
                    'brand' => $product->brand,
                    'category' => $product->category->name ?? 'N/A',
                    'price' => number_format($product->price, 2),
                    'compare_price' => $product->compare_price ? number_format($product->compare_price, 2) : null,
                    'discount_percent' => $product->discount_percent,
                    'stock' => $product->stock,
                    'status' => $product->status,
                    'is_featured' => $product->is_featured,
                    'is_trending' => $product->is_trending,
                    'edit_url' => route('admin.products.edit', $product->id),
                    'delete_url' => route('admin.products.destroy', $product->id),
                ];
            }),
        ]);
    }

    public function create()
    {
        $categories = Category::where('status', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
            'compare_price' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|numeric|min:0|max:99.99',
            'stock' => 'required|integer|min:0',
            'brand' => 'nullable|string|max:255',
            'sku' => 'nullable|string|unique:products,sku',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url|max:2048',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'status' => 'boolean',
        ]);

        $data = $request->except(['image', 'image_url', 'price', 'compare_price', 'discount_percent', '_token']);
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_trending'] = $request->boolean('is_trending');
        $data['status'] = $request->boolean('status', true);
        $data = $this->syncPricingData($data, $request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $data['image'] = trim($request->image_url);
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::where('status', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
            'compare_price' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|numeric|min:0|max:99.99',
            'stock' => 'required|integer|min:0',
            'brand' => 'nullable|string|max:255',
            'sku' => 'nullable|string|unique:products,sku,' . $id,
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url|max:2048',
        ]);

        $data = $request->except(['image', 'image_url', 'price', 'compare_price', 'discount_percent', '_token', '_method']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_trending'] = $request->boolean('is_trending');
        $data['status'] = $request->boolean('status');
        $data = $this->syncPricingData($data, $request, $product);

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $this->deleteStoredImage($product->image);
            $data['image'] = trim($request->image_url);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $this->deleteStoredImage($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }

    private function deleteStoredImage(?string $image): void
    {
        $storagePath = ImagePath::storagePath($image);
        if ($storagePath) {
            Storage::disk('public')->delete($storagePath);
        }
    }

    private function syncPricingData(array $data, Request $request, ?Product $product = null): array
    {
        $originalPrice = round((float) $request->input('compare_price', 0), 2);
        $discount = round((float) $request->input('discount_percent', 0), 2);

        $data['price'] = $this->resolveSellingPrice($originalPrice, $discount, $product);
        $data['compare_price'] = $discount > 0 ? $originalPrice : null;

        return $data;
    }

    private function resolveSellingPrice(float $originalPrice, float $discount, ?Product $product = null): float
    {
        $normalizedDiscount = round($discount, 2);

        if ($product) {
            $currentOriginalPrice = round((float) ($product->compare_price ?? $product->price), 2);
            $sameOriginalPrice = $currentOriginalPrice === round($originalPrice, 2);
            $currentDiscount = round((float) ($product->discount_percent ?? 0), 2);

            if ($sameOriginalPrice && $currentDiscount === $normalizedDiscount) {
                return round((float) $product->price, 2);
            }
        }

        if ($normalizedDiscount <= 0 || $normalizedDiscount >= 100) {
            return $originalPrice;
        }

        return round($originalPrice * (1 - ($normalizedDiscount / 100)), 2);
    }
}
