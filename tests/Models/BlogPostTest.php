<?php

use App\Core\Database;
use App\Models\BlogPost;
use Tests\TestCase;

class BlogPostTest extends TestCase
{
    public function test_find_by_slug_returns_a_published_post(): void
    {
        $this->seedBlogPost('my-post');

        $post = BlogPost::findBySlug('my-post');

        $this->assertNotNull($post);
        $this->assertSame('Test Post Title', $post['title']);
    }

    public function test_find_by_slug_returns_null_for_unpublished_post(): void
    {
        $this->seedBlogPost('draft-post', null);

        $this->assertNull(BlogPost::findBySlug('draft-post'));
    }

    public function test_find_by_slug_returns_null_for_future_scheduled_post(): void
    {
        $this->seedBlogPost('future-post', '2099-01-01 09:00:00');

        $this->assertNull(BlogPost::findBySlug('future-post'));
    }

    public function test_find_by_slug_returns_null_for_unknown_slug(): void
    {
        $this->assertNull(BlogPost::findBySlug('does-not-exist'));
    }

    public function test_paginate_orders_newest_first(): void
    {
        $this->seedBlogPost('older-post', '2026-01-01 09:00:00');
        $this->seedBlogPost('newer-post', '2026-02-01 09:00:00');

        $posts = BlogPost::paginate(1, 10);

        $this->assertSame('newer-post', $posts[0]['slug']);
        $this->assertSame('older-post', $posts[1]['slug']);
    }

    public function test_paginate_excludes_unpublished_and_future_posts(): void
    {
        $this->seedBlogPost('published-post', '2026-01-01 09:00:00');
        $this->seedBlogPost('draft-post', null);
        $this->seedBlogPost('future-post', '2099-01-01 09:00:00');

        $posts = BlogPost::paginate(1, 10);

        $this->assertCount(1, $posts);
        $this->assertSame('published-post', $posts[0]['slug']);
    }

    public function test_paginate_respects_page_and_per_page(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $this->seedBlogPost("post-{$i}", "2026-01-0{$i} 09:00:00");
        }

        $firstPage = BlogPost::paginate(1, 2);
        $secondPage = BlogPost::paginate(2, 2);

        $this->assertCount(2, $firstPage);
        $this->assertCount(1, $secondPage);
        $this->assertSame('post-1', $secondPage[0]['slug']);
    }

    public function test_count_published_counts_only_published_posts(): void
    {
        $this->seedBlogPost('published-post', '2026-01-01 09:00:00');
        $this->seedBlogPost('draft-post', null);

        $this->assertSame(1, BlogPost::countPublished());
    }

    public function test_related_excludes_the_given_post_and_respects_limit(): void
    {
        $id1 = $this->seedBlogPost('post-1', '2026-01-01 09:00:00');
        $this->seedBlogPost('post-2', '2026-01-02 09:00:00');
        $this->seedBlogPost('post-3', '2026-01-03 09:00:00');

        $related = BlogPost::related($id1, 1);

        $this->assertCount(1, $related);
        $this->assertNotSame('post-1', $related[0]['slug']);
    }

    public function test_all_published_slugs_excludes_unpublished_posts(): void
    {
        $this->seedBlogPost('published-post', '2026-01-01 09:00:00');
        $this->seedBlogPost('draft-post', null);

        $this->assertSame(['published-post'], BlogPost::allPublishedSlugs());
    }
}
