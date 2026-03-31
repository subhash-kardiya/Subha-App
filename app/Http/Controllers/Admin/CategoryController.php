<?php

namespace App\Http\Controllers\Admin;

use App\ImagePath;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index');
    }

    public function data(Request $request)
    {
        $query = Category::withCount('products');

        $totalRecords = $query->count();

        if ($request->filled('search.value')) {
            $search = $request->input('search.value');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $totalFiltered = $query->count();

        $columns = ['id', 'name', 'slug', 'products_count', 'status', 'created_at'];
        $orderColumn = $columns[$request->input('order.0.column', 0)] ?? 'id';
        $orderDir = $request->input('order.0.dir', 'desc');
        $query->orderBy($orderColumn, $orderDir);

        $categories = $query->skip($request->input('start', 0))
            ->take($request->input('length', 10))
            ->get();

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalFiltered,
            'data' => $categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'image_url' => $category->image ? $category->image_url : null,
                    'image_fallback_url' => $category->image_fallback_url,
                    'slug' => $category->slug,
                    'parent' => $category->parent?->name ?? '-',
                    'products_count' => $category->products_count,
                    'status' => $category->status,
                    'edit_url' => route('admin.categories.edit', $category->id),
                    'delete_url' => route('admin.categories.destroy', $category->id),
                ];
            }),
        ]);
    }

    public function create()
    {
        $categories = Category::where('status', true)->whereNull('parent_id')->get();
        return view('admin.categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url|max:2048',
            'status' => 'boolean',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'status' => $request->boolean('status', true),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        } elseif ($request->filled('image_url')) {
            $data['image'] = trim($request->image_url);
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::where('status', true)->whereNull('parent_id')->where('id', '!=', $id)->get();
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'status' => $request->boolean('status'),
        ];

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($category->image);
            $data['image'] = $request->file('image')->store('categories', 'public');
        } elseif ($request->filled('image_url')) {
            $this->deleteStoredImage($category->image);
            $data['image'] = trim($request->image_url);
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Cannot delete category with products!');
        }

        $this->deleteStoredImage($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
    }

    private function deleteStoredImage(?string $image): void
    {
        $storagePath = ImagePath::storagePath($image);
        if ($storagePath) {
            Storage::disk('public')->delete($storagePath);
        }
    }
}
