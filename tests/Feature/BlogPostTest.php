<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_blog_display_only_published_posts(): void
    {
        Post::query()->create([
            'title' => 'Berita Promo Akhir Pekan',
            'slug' => 'berita-promo-akhir-pekan',
            'category_label' => 'Promo',
            'excerpt' => 'Ringkasan promo akhir pekan.',
            'content' => 'Konten lengkap promo akhir pekan.',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subHour(),
        ]);

        Post::query()->create([
            'title' => 'Artikel Draft Rahasia',
            'slug' => 'artikel-draft-rahasia',
            'category_label' => 'Internal',
            'excerpt' => 'Belum terbit.',
            'content' => 'Isi draft.',
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Berita Promo Akhir Pekan')
            ->assertDontSee('Artikel Draft Rahasia');

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Berita Promo Akhir Pekan')
            ->assertDontSee('Artikel Draft Rahasia');

        $this->get(route('posts.show', 'berita-promo-akhir-pekan'))
            ->assertOk()
            ->assertSee('Konten lengkap promo akhir pekan.');

        $this->get(route('posts.show', 'artikel-draft-rahasia'))
            ->assertNotFound();
    }

    public function test_non_admin_cannot_manage_blog_posts(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->get(route('admin.posts.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_blog_posts(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'title' => 'Panduan Belanja Hemat',
                'category_label' => 'Tips Belanja',
                'excerpt' => 'Tips belanja hemat setiap hari.',
                'content' => 'Isi panduan belanja hemat secara lengkap.',
                'status' => Post::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('slug', 'panduan-belanja-hemat')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.posts.update', $post), [
                'title' => 'Panduan Belanja Hemat Terbaru',
                'category_label' => 'Panduan',
                'excerpt' => 'Ringkasan terbaru.',
                'content' => 'Konten terbaru.',
                'status' => Post::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Panduan Belanja Hemat Terbaru',
            'category_label' => 'Panduan',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }
}
