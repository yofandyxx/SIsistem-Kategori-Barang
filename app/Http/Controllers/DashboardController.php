<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalCategories = Category::count();
        $activeCategories = Category::where('status', 'active')->count();
        $inactiveCategories = Category::where('status', 'inactive')->count();
        $latestCategories = Category::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalCategories',
            'activeCategories',
            'inactiveCategories',
            'latestCategories'
        ));
    }
}