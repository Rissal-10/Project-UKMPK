<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArticles = Article::count();
        $publishedArticles = Article::where('status', 'published')->count();
        $draftArticles = Article::where('status', 'draft')->count();
        $totalCategories = Category::count();
        $totalComments = Comment::count();
        $pendingComments = Comment::where('is_approved', false)->count();

        $recentArticles = Article::with('user', 'category')
            ->latest()
            ->take(5)
            ->get();

        $recentComments = Comment::with('article')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalArticles',
            'publishedArticles',
            'draftArticles',
            'totalCategories',
            'totalComments',
            'pendingComments',
            'recentArticles',
            'recentComments'
        ));
    }
}
