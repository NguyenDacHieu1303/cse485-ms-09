<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductLabController extends Controller
{
    public function index()
    {
        // Phân trang theo yêu cầu
        return response()->json(Product::paginate(10));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sku' => 'required|string|max:30|unique:products,sku',
            'name' => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            'qty' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        return response()->json(Product::create($validated), 201);
    }

    public function show($id)
    {
        return response()->json(Product::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            // Rule unique: ignore ID hiện tại
            'sku' => ['required', 'string', 'max:30', Rule::unique('products')->ignore($product->id)],
            'name' => 'required|string|max:150',
            'price' => 'required|integer|min:0',
            'qty' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        $product->update($validated);
        return response()->json($product);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(null, 204);
    }
}