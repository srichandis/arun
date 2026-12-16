<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_admin_blog_pages(): void
    {
        $this->get(route('admin.blog.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.blog.create'))->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_users_can_create_a_blog_post(): void
    {
        $user = User::factory()->create();

        Volt::test('admin.blog-form')
            ->set('title', 'Understanding Varicose Veins')
            ->set('excerpt', 'A short summary of the article.')
            ->set('content', '<p>This is a long enough article body for validation to pass.</p>')
            ->set('category', 'For Patients')
            ->set('isPublished', true)
            ->call('save')
            ->assertHasNoErrors();

        $post = BlogPost::where('slug', 'understanding-varicose-veins')->first();

        $this->assertNotNull($post);
        $this->assertTrue($post->is_published);
        $this->assertNotNull($post->published_at);
    }

    public function test_authenticated_users_can_update_a_blog_post(): void
    {
        $user = User::factory()->create();
        $post = BlogPost::factory()->create(['title' => 'Original Title']);

        Volt::test('admin.blog-form', ['slug' => $post->slug])
            ->set('title', 'Updated Title')
            ->set('content', '<p>Updated body content that is long enough for validation.</p>')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('blog_posts', [
            'id' => $post->id,
            'title' => 'Updated Title',
            'slug' => 'updated-title',
        ]);
    }

    public function test_users_can_publish_and_unpublish_from_the_list(): void
    {
        $user = User::factory()->create();
        $post = BlogPost::factory()->draft()->create();

        Volt::test('admin.blog-index')
            ->call('togglePublish', $post->id);

        $this->assertTrue($post->fresh()->is_published);

        Volt::test('admin.blog-index')
            ->call('togglePublish', $post->id);

        $this->assertFalse($post->fresh()->is_published);
    }

    public function test_admin_can_delete_a_blog_post(): void
    {
        $user = User::factory()->create();
        $post = BlogPost::factory()->create();

        Volt::test('admin.blog-index')
            ->call('delete', $post->id);

        $this->assertDatabaseMissing('blog_posts', ['id' => $post->id]);
    }

    public function test_public_blog_listing_only_shows_published_posts(): void
    {
        $published = BlogPost::factory()->create(['title' => 'Visible Story']);
        BlogPost::factory()->draft()->create(['title' => 'Hidden Draft']);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Visible Story')
            ->assertDontSee('Hidden Draft');
    }

    public function test_public_blog_show_renders_published_post(): void
    {
        $post = BlogPost::factory()->create([
            'title' => 'Deep Vein Thrombosis Basics',
            'content' => '<p>First paragraph of the article body.</p>',
        ]);

        $this->get(route('blog.show', $post->slug))
            ->assertOk()
            ->assertSee('Deep Vein Thrombosis Basics')
            ->assertSee('First paragraph of the article body.');
    }

    public function test_draft_posts_404_on_public_site(): void
    {
        $post = BlogPost::factory()->draft()->create();

        $this->get(route('blog.show', $post->slug))->assertNotFound();
    }

    public function test_slug_generation_avoids_collisions(): void
    {
        BlogPost::factory()->create(['title' => 'Same Title', 'slug' => 'same-title']);

        $secondSlug = BlogPost::generateUniqueSlug('Same Title');

        $this->assertSame('same-title-2', $secondSlug);
    }

    public function test_blog_link_appears_in_navbar(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('blog.index'));
    }
}
