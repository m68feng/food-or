<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FoodItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function items(): View
    {
        return view('admin.items', [
            'items' => FoodItem::query()->with('category')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.item-form', [
            'item'       => null,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        FoodItem::create($data);

        return redirect()
            ->route('admin.items')
            ->with('success', 'Menu item "' . $data['name'] . '" created.');
    }

    public function edit(FoodItem $item): View
    {
        return view('admin.item-form', [
            'item'       => $item,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, FoodItem $item): RedirectResponse
    {
        $data = $this->validated($request);

        $item->update($data);

        return redirect()
            ->route('admin.items')
            ->with('success', 'Menu item "' . $data['name'] . '" updated.');
    }

    public function delete(FoodItem $item): RedirectResponse
    {
        $name = $item->name;
        $item->delete();

        return redirect()->route('admin.items')->with('success', 'Menu item "' . $name . '" deleted.');
    }

    public function categories(): View
    {
        return view('admin.categories', [
            'categories' => Category::query()->withCount('items')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'icon' => ['nullable', 'string', 'max:16'],
        ]);

        Category::create([
            'name' => $data['name'],
            'icon' => $data['icon'] ?? '🍽️',
        ]);

        return redirect()->route('admin.categories')->with('success', 'Category "' . $data['name'] . '" added.');
    }

    public function deleteCategory(Category $category): RedirectResponse
    {
        if ($category->items()->exists()) {
            return redirect()
                ->route('admin.categories')
                ->with('error', 'Cannot delete "' . $category->name . '" because it still has menu items.');
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.categories')->with('success', 'Category "' . $name . '" deleted.');
    }

    /** Shared validation for the item form. */
    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id'  => ['required', 'integer', 'exists:categories,id'],
            'name'         => ['required', 'string', 'min:3', 'max:120'],
            'description'  => ['nullable', 'string', 'max:500'],
            'price'        => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'image'        => ['nullable', 'string', 'max:255'],
            'is_available' => ['nullable', 'boolean'],
        ]) + [
            'description'  => '',
            'image'        => '🍽️',
            'is_available' => false,
        ];
    }
}
