<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Support\RichHtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ArticleController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $articles = Article::with('user', 'category')->latest()->paginate(10);
        } else {
            $articles = $user->articles()->with('category')->latest()->paginate(10);
        }

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        $user = Auth::user();

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $validated['user_id'] = $user->id;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['content'] = $this->prepareArticleContent($request->input('content', ''));

        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Article $article)
    {
        $user = Auth::user();

        if ($user->isEditor() && $article->user_id !== $user->id) {
            abort(403);
        }

        $categories = Category::all();

        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $user = Auth::user();

        if ($user->isEditor() && $article->user_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['content'] = $this->prepareArticleContent($request->input('content', ''));

        $article->update($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diupdate.');
    }

    public function destroy(Article $article)
    {
        $user = Auth::user();

        if ($user->isEditor() && $article->user_id !== $user->id) {
            abort(403);
        }

        if ($article->thumbnail) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function prepareArticleContent(string $raw): string
    {
        $clean = RichHtmlSanitizer::clean($raw);
        $decoded = html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?: '';
        $plain = trim(preg_replace('/\s+/u', ' ', strip_tags($decoded)) ?? '');
        $hasImage = (bool) preg_match('/<img\b/i', $clean);

        if ($plain === '' && ! $hasImage) {
            throw ValidationException::withMessages([
                'content' => 'Isi artikel wajib diisi (minimal 10 karakter teks atau sisipkan gambar).',
            ]);
        }

        if (mb_strlen($plain) < 10 && ! $hasImage) {
            throw ValidationException::withMessages([
                'content' => 'Isi artikel minimal 10 karakter (atau sisipkan gambar).',
            ]);
        }

        return $clean;
    }
}
