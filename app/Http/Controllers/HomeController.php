<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get all categories with post count and total views
        $categories = Category::withCount('posts')
            ->with(['posts' => function($query) {
                $query->select('id', 'category_id', 'view_count');
            }])
            ->has('posts')
            ->orderBy('order')
            ->get();
        
        return view('home', compact('categories'));
    }
}
