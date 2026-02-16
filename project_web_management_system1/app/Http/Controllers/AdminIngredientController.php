<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredient;
use App\Models\MenuItem;

class AdminIngredientController extends Controller
{
    public function index()
    {
        $ingredients = Ingredient::orderBy('name')->get();
        $lowStock = $ingredients->where('stock_quantity', '<', 5);

        return view('admin.ingredients.index', compact('ingredients', 'lowStock'));
    }

    public function create()
    {
        return view('admin.ingredients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ingredients',
            'unit' => 'required|string|max:20',
            'stock_quantity' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Ingredient::create($request->all());

        return redirect()->route('admin.ingredients.index')->with('success', 'Ingredient created successfully.');
    }

    public function edit($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        return view('admin.ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, $id)
    {
        $ingredient = Ingredient::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:ingredients,name,'.$id,
            'unit' => 'required|string|max:20',
            'stock_quantity' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'cost_per_unit' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $ingredient->update($request->all());

        return redirect()->route('admin.ingredients.index')->with('success', 'Ingredient updated successfully.');
    }

    public function destroy($id)
    {
        $ingredient = Ingredient::findOrFail($id);

        if ($ingredient->menuItems()->count() > 0) {
            return redirect()->route('admin.ingredients.index')->with('error', 'Cannot delete ingredient that is used in menu items.');
        }

        $ingredient->delete();
        return redirect()->route('admin.ingredients.index')->with('success', 'Ingredient deleted successfully.');
    }

    public function updateStock(Request $request)
    {
        $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'quantity_change' => 'required|numeric',
            'operation' => 'required|in:add,subtract,set',
        ]);

        $ingredient = Ingredient::findOrFail($request->ingredient_id);

        if ($request->operation === 'add') {
            $ingredient->stock_quantity += $request->quantity_change;
        } elseif ($request->operation === 'subtract') {
            $ingredient->stock_quantity = max(0, $ingredient->stock_quantity - $request->quantity_change);
        } else {
            $ingredient->stock_quantity = $request->quantity_change;
        }

        $ingredient->save();

        foreach ($ingredient->menuItems as $menuItem) {
            $menuItem->updateAvailabilityBasedOnIngredients();
        }

        return redirect()->route('admin.ingredients.index')->with('success', 'Stock updated successfully.');
    }
}
