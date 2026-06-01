<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\StockIn;
use Illuminate\Http\Request;

class InventoryController extends Controller {

    public function index(Request $request) {
        $search = $request->get('search', '');
        $filter = $request->get('filter', 'all');

        $materials = Material::when($search, function($q) use ($search) {
                $q->where('MaterialName', 'like', "%$search%")
                  ->orWhere('Color', 'like', "%$search%");
            })
            ->when($filter === 'low', function($q) {
                $q->whereColumn('StockQuantity', '<=', 'ReorderLevel');
            })
            ->orderBy('MaterialName')
            ->paginate(100);

        $low_stock_count = Material::whereColumn('StockQuantity', '<=', 'ReorderLevel')->count();

        $stockIns = StockIn::latest()->get();
        $stockOuts = collect(); // placeholder until you build stock-out

        return view('admin.inventory.index', compact(
            'materials', 'search', 'filter', 'low_stock_count', 'stockIns', 'stockOuts'
        ));
    }

    public function store(Request $request) {
        $request->validate([
            'material_name' => 'required|string|max:255',
            'stock_quantity' => 'required|integer|min:0',
            'reorder_level'  => 'required|integer|min:0',
        ]);

        Material::create([
            'MaterialName'  => $request->material_name,
            'Color'         => $request->color,
            'StockQuantity' => $request->stock_quantity,
            'ReorderLevel'  => $request->reorder_level,
        ]);

        return redirect()->route('admin.inventory.index')->with('success', 'Material added successfully!');
    }

    public function storeStockIn(Request $request) {
        $request->validate([
            'material_id' => 'required|exists:material,MaterialID',
            'quantity'    => 'required|integer|min:1',
            'note'        => 'nullable|string|max:500',
        ]);

        $material = Material::findOrFail($request->material_id);

        // Log the stock-in record
        StockIn::create([
            'material_id'   => $material->MaterialID,
            'material_name' => $material->MaterialName,
            'quantity'      => $request->quantity,
            'note'          => $request->note,
        ]);

        // Directly update the material's stock quantity
        $material->increment('StockQuantity', $request->quantity);

        return redirect()->route('admin.inventory.index')
            ->with('success', "Stock in recorded! Added {$request->quantity} units to {$material->MaterialName}.");
    }

    public function update(Request $request, $id) {
        $material = Material::findOrFail($id);

        // Restock only (add to existing qty)
        if ($request->has('restock_only')) {
            $request->validate(['add_quantity' => 'required|integer|min:1']);
            $material->update([
                'StockQuantity' => $material->StockQuantity + $request->add_quantity
            ]);
            return redirect()->route('admin.inventory.index')->with('success', 'Material restocked successfully!');
        }

        // Full edit
        $request->validate([
            'material_name'  => 'required|string|max:255',
            'stock_quantity' => 'required|integer|min:0',
            'reorder_level'  => 'required|integer|min:0',
        ]);

        $material->update([
            'MaterialName'  => $request->material_name,
            'Color'         => $request->color,
            'StockQuantity' => $request->stock_quantity,
            'ReorderLevel'  => $request->reorder_level,
        ]);

        return redirect()->route('admin.inventory.index')->with('success', 'Material updated successfully!');
    }

    public function destroy($id) {
        Material::findOrFail($id)->delete();
        return redirect()->route('admin.inventory.index')->with('success', 'Material deleted successfully!');
    }
}