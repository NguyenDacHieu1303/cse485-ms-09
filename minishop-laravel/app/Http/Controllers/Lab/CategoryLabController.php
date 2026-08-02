<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryLabController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string'
        ]);

        return response()->json(Category::create($validated), 201);
    }

    public function show($id)
    {
        return response()->json(Category::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $validated = $request->validate([
            // Bỏ qua ID hiện tại khi check unique name
            'name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category->id)],
            'description' => 'nullable|string'
        ]);

        $category->update($validated);
        return response()->json($category);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Logic Nghiệp vụ: Cấm xóa nếu còn sản phẩm
        if (Product::where('category_id', $id)->exists()) {
            return response()->json([
                'message' => 'Không thể xóa danh mục vì vẫn còn sản phẩm phụ thuộc.',
                'errors' => ['category_id' => ['Danh mục đang có sản phẩm.']]
            ], 422);
        }

        $category->delete();
        return response()->json(null, 204); // Trả về 204 No Content
    }
}