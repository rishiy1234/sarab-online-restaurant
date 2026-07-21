<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    /**
     * Store a newly created menu item.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'category_id'         => ['required', 'exists:categories,id'],
            'description'         => ['nullable', 'string'],
            'price'               => ['required', 'numeric', 'min:0'],
            'compare_at_price'    => ['nullable', 'numeric', 'min:0'],
            'calories'            => ['nullable', 'integer', 'min:0'],
            'preparation_minutes' => ['nullable', 'integer', 'min:0'],
            'is_vegetarian'       => ['nullable', 'boolean'],
            'is_spicy'            => ['nullable', 'boolean'],
            'is_featured'         => ['nullable', 'boolean'],
            'is_available'        => ['nullable', 'boolean'],
            'image'               => ['nullable', 'image', 'max:2048'],
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menu', 'public');
            $data['image_path'] = $path;
        }

        $data['is_vegetarian']  = $request->boolean('is_vegetarian');
        $data['is_spicy']       = $request->boolean('is_spicy');
        $data['is_featured']    = $request->boolean('is_featured');
        $data['is_available']   = $request->boolean('is_available', true);

        unset($data['image']); // remove file from data array

        MenuItem::create($data);

        return redirect()->route('dashboard')
            ->with('inventory_success', 'Menu item added successfully!');
    }

    /**
     * Update an existing menu item.
     */
    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'category_id'         => ['required', 'exists:categories,id'],
            'description'         => ['nullable', 'string'],
            'price'               => ['required', 'numeric', 'min:0'],
            'compare_at_price'    => ['nullable', 'numeric', 'min:0'],
            'calories'            => ['nullable', 'integer', 'min:0'],
            'preparation_minutes' => ['nullable', 'integer', 'min:0'],
            'is_vegetarian'       => ['nullable', 'boolean'],
            'is_spicy'            => ['nullable', 'boolean'],
            'is_featured'         => ['nullable', 'boolean'],
            'is_available'        => ['nullable', 'boolean'],
            'image'               => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            // Delete old image from storage
            if ($menuItem->image_path) {
                Storage::disk('public')->delete($menuItem->image_path);
            }
            $path = $request->file('image')->store('menu', 'public');
            $data['image_path'] = $path;
        }

        $data['is_vegetarian']  = $request->boolean('is_vegetarian');
        $data['is_spicy']       = $request->boolean('is_spicy');
        $data['is_featured']    = $request->boolean('is_featured');
        $data['is_available']   = $request->boolean('is_available', true);

        unset($data['image']);

        $menuItem->update($data);

        return redirect()->route('dashboard')
            ->with('inventory_success', 'Menu item updated successfully!');
    }

    /**
     * Display a menu item detail page.
     */
    public function show(MenuItem $menuItem)
    {
        $menuItem->load('category');
        $relatedItems = MenuItem::where('category_id', $menuItem->category_id)
            ->where('id', '!=', $menuItem->id)
            ->where('is_available', true)
            ->limit(3)
            ->get();

        return view('menu-item-detail', compact('menuItem', 'relatedItems'));
    }

    /**
     * Delete a menu item.
     */
    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image_path) {
            Storage::disk('public')->delete($menuItem->image_path);
        }
        $menuItem->delete();

        return redirect()->route('dashboard')
            ->with('inventory_success', 'Menu item deleted successfully!');
    }
}
