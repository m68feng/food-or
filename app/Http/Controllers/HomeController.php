<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FoodItem;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /** Menu page with search + category filter. */
    public function index(): View
    {
        $keyword    = trim((string)request('q'));
        $cat        = trim((string)request('category'));
        $categories = Category::query()->orderBy('name')->get();
        $items      = FoodItem::query()->search($keyword, $cat)->get();

        return view('home.menu', [
            'items'          => $items,
            'categories'     => $categories,
            'q'              => $keyword,
            'activeCategory' => $cat,
        ]);
    }
}
