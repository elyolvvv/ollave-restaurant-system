<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::with('category')->latest()->get();
        $categories = Category::all();
        $totalItems = MenuItem::count();
        $totalCategories = Category::count();
        $averagePrice = MenuItem::avg('price');

        return view('dashboard', compact('menuItems', 'categories', 'totalItems', 'totalCategories', 'averagePrice'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_available' => 'boolean',
            'image_url' => 'nullable|url|max:255',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        $validated['is_available'] = $request->has('is_available');

        MenuItem::create($validated);

        return redirect()->back()->with('success', 'Menu item added successfully!');
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_available' => 'boolean',
            'image_url' => 'nullable|url|max:255',
            'category_id' => 'nullable|exists:categories,id'
        ]);

        $validated['is_available'] = $request->has('is_available');

        $menuItem->update($validated);

        return redirect()->back()->with('success', 'Menu item updated successfully!');
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();
        return redirect()->back()->with('success', 'Menu item deleted successfully!');
    }
}