<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Material;
use App\Models\ProductMaterial;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products  = Product::with('materials')->orderBy('ProductID', 'desc')->paginate(10);
        $materials = Material::orderBy('MaterialName')->get();

        return view('admin.products.index', compact('products', 'materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_type' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
        ]);

        Product::create([
            'ProductName' => $request->product_name,
            'ProductType' => $request->product_type,
            'Price'       => $request->price,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_type' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
        ]);

        Product::findOrFail($id)->update([
            'ProductName' => $request->product_name,
            'ProductType' => $request->product_type,
            'Price'       => $request->price,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }

    public function updateMaterials(Request $request, $id)
    {
        $request->validate([
            'materials'    => 'nullable|array',
            'materials.*'  => 'exists:material,MaterialID',
            'quantities'   => 'nullable|array',
            'quantities.*' => 'integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        $sync = [];
        if ($request->materials) {
            foreach ($request->materials as $index => $materialId) {
                $qty = $request->quantities[$index] ?? 1;
                $sync[$materialId] = ['QuantityRequired' => $qty];
            }
        }

        $product->materials()->sync($sync);

        return redirect()->route('admin.products.index')->with('success', 'Materials updated successfully!');
    }
}