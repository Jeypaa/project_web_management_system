<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Ingredient;

class KitchenController extends Controller
{
    public function dashboard()
    {
        return view('kitchen.dashboard');
    }

    public function menuItems()
    {
        $menuItems = MenuItem::with('category')->get();
        return view('kitchen.menu-items', compact('menuItems'));
    }

    public function createMenuItem()
    {
        $categories = Category::all();
        return view('kitchen.create-menu-item', compact('categories'));
    }

    public function storeMenuItem(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $data = $request->all();
        $data['is_available'] = $request->has('is_available') ? true : false;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images/menu'), $imageName);
            $data['image'] = $imageName;
        }

        MenuItem::create($data);

        return redirect()->route('kitchen.menu-items')->with('success', 'Menu item created successfully.');
    }

    public function editMenuItem($id)
    {
        $menuItem = MenuItem::with('ingredients')->findOrFail($id);
        $categories = Category::all();
        return view('kitchen.edit-menu-item', compact('menuItem', 'categories'));
    }

    public function updateMenuItem(Request $request, $id)
    {
        $menuItem = MenuItem::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $data = $request->all();
        $data['is_available'] = $request->has('is_available') ? true : false;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($menuItem->image) {
                $oldImagePath = public_path('images/menu/'.$menuItem->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('images/menu'), $imageName);
            $data['image'] = $imageName;
        }

        $menuItem->update($data);

        return redirect()->route('kitchen.menu-items')->with('success', 'Menu item updated successfully.');
    }

    public function deleteMenuItem($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        
        if ($menuItem->image) {
            $imagePath = public_path('images/menu/'.$menuItem->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        $menuItem->delete();

        return redirect()->route('kitchen.menu-items')->with('success', 'Menu item deleted successfully.');
    }

    public function orders()
    {
        $orders = Order::with(['table', 'orderItems.menuItem'])
            ->whereIn('status', ['pending', 'confirmed', 'preparing', 'ready'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kitchen.orders', compact('orders'));
    }

    public function markReady($id)
    {
        $item = \App\Models\OrderItem::findOrFail($id);
        $item->status = 'confirmed'; // ready for waiter
        $item->save();

        return back()->with('success', 'Item marked as Ready');
    }


    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,completed',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->route('kitchen.orders')->with('success', 'Order status updated successfully.');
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
            $ingredient->stock_quantity -= $request->quantity_change;
            if ($ingredient->stock_quantity < 0) {
                $ingredient->stock_quantity = 0;
            }
        } else { // set
            $ingredient->stock_quantity = $request->quantity_change;
        }

        $ingredient->save();

        // Update availability of menu items that use this ingredient
        $menuItems = $ingredient->menuItems;
        foreach ($menuItems as $menuItem) {
            $menuItem->updateAvailabilityBasedOnIngredients();
        }

        return redirect()->route('admin.ingredients')->with('success', 'Stock updated successfully.');
    }
}