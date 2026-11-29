<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminArticleUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_article_with_rich_html_content(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin Uji',
            'username' => 'adminupdate',
            'password' => 'password',
            'role' => 'admin',
        ]);
        $category = Category::query()->create(['name' => 'Humaniora', 'slug' => 'humaniora']);

        $article = Article::query()->create([
            'title' => 'Judul Awal',
            'slug' => 'judul-awal',
            'content' => '<p>Konten awal artikel yang cukup panjang untuk uji.</p>',
            'status' => 'published',
            'user_id' => $admin->id,
            'category_id' => $category->id,
        ]);

        $html = '<p>Paragraf utama berita terbaru dari UKMPK.</p>'
            .'<p><span style="font-size: 11px">Sumber: dokumentasi kegiatan</span></p>';

        $response = $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => 'Judul Diperbarui',
            'content' => $html,
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $response->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->assertSame('Judul Diperbarui', $article->title);
        $this->assertStringContainsString('article-fs-11', $article->content);
        $this->assertStringContainsString('Sumber: dokumentasi kegiatan', $article->content);
    }
}
