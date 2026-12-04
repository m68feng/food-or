<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Category;
use App\Models\FoodItem;

class MenuController extends Controller
{
    public function items(): void
    {
        $this->requireAdmin();
        $items = FoodItem::allWithCategory();
        $this->view('admin.items', compact('items'));
    }

    public function create(): void
    {
        $this->requireAdmin();
        $categories = Category::all();
        $this->view('admin.item-form', ['item' => null, 'categories' => $categories]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        $data = $this->validateItem();
        if ($data === null) {
            redirect('admin/items/new');
        }
        FoodItem::create($data);
        flash('success', 'Menu item "' . $data['name'] . '" created.');
        redirect('admin/items');
    }

    public function edit(string $id): void
    {
        $this->requireAdmin();
        $item = FoodItem::find((int)$id);
        if (!$item) {
            flash('error', 'Menu item not found.');
            redirect('admin/items');
        }
        $categories = Category::all();
        $this->view('admin.item-form', compact('item', 'categories'));
    }

    public function update(string $id): void
    {
        $this->requireAdmin();
        $item = FoodItem::find((int)$id);
        if (!$item) {
            flash('error', 'Menu item not found.');
            redirect('admin/items');
        }
        $data = $this->validateItem();
        if ($data === null) {
            redirect('admin/items/' . (int)$id . '/edit');
        }
        FoodItem::update((int)$id, $data);
        flash('success', 'Menu item "' . $data['name'] . '" updated.');
        redirect('admin/items');
    }

    public function delete(string $id): void
    {
        $this->requireAdmin();
        $item = FoodItem::find((int)$id);
        if ($item) {
            FoodItem::delete((int)$id);
            flash('success', 'Menu item "' . $item['name'] . '" deleted.');
        }
        redirect('admin/items');
    }

    public function categories(): void
    {
        $this->requireAdmin();
        $categories = Category::all();
        $this->view('admin.categories', compact('categories'));
    }

    public function storeCategory(): void
    {
        $this->requireAdmin();
        $name = trim((string)$this->input('name'));
        $icon = trim((string)$this->input('icon')) ?: '🍽️';
        if (mb_strlen($name) < 2) {
            flash('error', 'Category name must be at least 2 characters.');
            redirect('admin/categories');
        }
        Category::create($name, $icon);
        flash('success', 'Category "' . $name . '" added.');
        redirect('admin/categories');
    }

    public function deleteCategory(string $id): void
    {
        $this->requireAdmin();
        $category = Category::find((int)$id);
        if (!$category) {
            redirect('admin/categories');
        }
        if (Category::delete((int)$id)) {
            flash('success', 'Category "' . $category['name'] . '" deleted.');
        } else {
            flash('error', 'Cannot delete "' . $category['name'] . '" because it still has menu items.');
        }
        redirect('admin/categories');
    }

    /** Validate the item form; returns data or null (flash already set). */
    private function validateItem(): ?array
    {
        $name        = trim((string)$this->input('name'));
        $description = trim((string)$this->input('description'));
        $image       = trim((string)$this->input('image')) ?: '🍽️';
        $categoryId  = (int)$this->input('category_id');
        $priceRaw    = str_replace(',', '.', (string)$this->input('price'));

        $errors = [];
        if (mb_strlen($name) < 3) {
            $errors[] = 'Item name must be at least 3 characters.';
        }
        if (!is_numeric($priceRaw) || (float)$priceRaw <= 0 || (float)$priceRaw > 9999) {
            $errors[] = 'Price must be a number between 0 and 9999.';
        }
        if (!Category::find($categoryId)) {
            $errors[] = 'Please choose a valid category.';
        }
        if (mb_strlen($image) > 255) {
            $errors[] = 'Image value is too long (max 255 chars).';
        }

        if ($errors) {
            flash('error', implode(' ', $errors));
            return null;
        }

        return [
            'category_id'  => $categoryId,
            'name'         => $name,
            'description'  => $description,
            'price'        => round((float)$priceRaw, 2),
            'image'        => $image,
            'is_available' => $this->input('is_available') === '1' ? 1 : 0,
        ];
    }

    protected function requireAdmin(): void
    {
        if (!is_admin()) {
            flash('error', 'Please log in to access the admin panel.');
            redirect('admin/login');
        }
    }
}
