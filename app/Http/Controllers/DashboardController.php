<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with statistics
     */
    public function index()
    {
        // Total number of items
        $totalItems = Item::count();

        // Items per category
        $itemsPerCategory = Category::withCount('items')
            ->get()
            ->map(function ($category) {
                return [
                    'name' => $category->name,
                    'count' => $category->items_count,
                ];
            });

        // Items by status
        $itemsByStatus = Item::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        return view('dashboard', compact('totalItems', 'itemsPerCategory', 'itemsByStatus'));
    }
}
