<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\FoodItem;

class HomeController extends Controller
{
    /** Menu page with search + category filter. */
    public function index(): void
    {
        $q              = trim((string)($_GET['q'] ?? ''));
        $cat            = trim((string)($_GET['category'] ?? ''));
        $categories     = Category::all();
        $items          = FoodItem::search($q, $cat);
        $activeCategory = $cat;

        $this->view('home.menu', compact('items', 'categories', 'q', 'activeCategory'));
    }

    public function notFound(): void
    {
        $this->view('errors.404');
    }
}
