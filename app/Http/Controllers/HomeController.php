<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount(['articles' => function ($q) {
            $q->where('status', 'published');
        }])->get();

        $featuredArticles = Article::with(['category', 'user'])
            ->published()
            ->featured()
            ->latest()
            ->take(3)
            ->get();

        $latestArticles = Article::with(['category', 'user'])
            ->published()
            ->when($request->category, function ($q) use ($request) {
            $q->whereHas('category', fn($q) => $q->where('slug', $request->category));
        })
            ->latest()
            ->paginate(9);

        $activeCategory = $request->category;

        return view('home.index', compact('categories', 'featuredArticles', 'latestArticles', 'activeCategory'));
    }
}
