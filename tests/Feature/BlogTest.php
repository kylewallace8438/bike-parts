<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_list_loads_without_posts(): void
    {
        $this->get('/blogs')->assertOk();
    }

    public function test_blog_list_shows_only_published_posts(): void
    {
        BlogPost::create(['slug' => 'dated', 'title' => 'Dated post', 'posted_at' => '2026-01-02 00:00:00']);
        BlogPost::create(['slug' => 'undated', 'title' => 'Undated post']);
        BlogPost::create(['slug' => 'draft', 'title' => 'Draft post', 'is_published' => false]);

        $this->get('/blogs')
            ->assertOk()
            ->assertSee('Dated post')
            ->assertSee('02 Jan 2026')
            ->assertSee('Undated post')
            ->assertDontSee('Draft post');
    }

    public function test_blog_detail_loads(): void
    {
        BlogPost::create(['slug' => 'my-post', 'title' => 'My post', 'post_body' => '<p>Post body</p>']);

        $this->get('/blogs/my-post')->assertOk()->assertSee('Post body');
        $this->get('/blogs/missing')->assertNotFound();
    }

    public function test_post_can_have_categories(): void
    {
        $post = BlogPost::create(['slug' => 'my-post']);
        $category = BlogCategory::create(['slug' => 'news', 'category_name' => 'News']);
        $post->categories()->attach($category->id);

        $this->assertSame(['News'], $post->categories()->pluck('category_name')->all());
    }
}
