<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['articles' => function ($q) {
            $q->where('status', 'published');
        }])->orderBy('name')->get();

        $headlines = Article::with(['category', 'user'])
            ->published()
            ->featured()
            ->latest()
            ->take(4)
            ->get();

        if ($headlines->count() < 4) {
            $excludeIds = $headlines->pluck('id');
            $headlines = $headlines->concat(
                Article::with(['category', 'user'])
                    ->published()
                    ->when($excludeIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $excludeIds))
                    ->latest()
                    ->take(4 - $headlines->count())
                    ->get()
            );
        }

        $popular = Article::with(['category', 'user'])
            ->published()
            ->latest()
            ->take(6)
            ->get();

        $articles = Article::with(['category', 'user'])
            ->published()
            ->latest()
            ->paginate(12);

        return view('articles.index', compact('categories', 'headlines', 'popular', 'articles'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $articles = Article::with(['category', 'user'])
            ->published()
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);

        return view('articles.category', compact('category', 'articles'));
    }

    public function show($slug)
    {
        $article = Article::with(['category', 'user', 'approvedComments'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedArticles = Article::with(['category', 'user'])
            ->published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(5)
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('articles.show', compact('article', 'relatedArticles', 'categories'));
    }

    public function storeComment(Request $request, Article $article)
    {
        if ($article->status !== 'published') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'body' => 'required|string|min:5|max:1000',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'body.required' => 'Komentar wajib diisi.',
            'body.min' => 'Komentar minimal 5 karakter.',
        ]);

        Comment::create([
            'article_id' => $article->id,
            'name' => $request->name,
            'email' => $request->email,
            'body' => $request->body,
            'is_approved' => false,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim! Komentar Anda sedang menunggu moderasi.');
    }
}
