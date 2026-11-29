<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Comment;
use App\Models\Status;
use App\Models\Subscriber;
use App\Models\User;
use Database\Seeders\StatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogCommentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StatusSeeder::class);
    }

    public function test_a_public_comment_stays_hidden_until_it_is_published(): void
    {
        $post = Blog::factory()->create(['slug' => 'viaje-comentable']);

        $this->get(route('blogs.show', $post->slug))
            ->assertOk()
            ->assertSee('Deja tu comentario')
            ->assertSee('Todavía no hay comentarios.')
            ->assertDontSee('Megrabraker');

        $this->post(route('blogs.comments.store', $post->slug), [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'comment' => 'El viaje estuvo muy bien.',
        ])->assertRedirect(route('blogs.show', $post->slug).'#comentarios');

        $this->assertDatabaseHas('blog_comments', [
            'blog_id' => $post->id,
            'name' => 'Ana',
            'status_id' => Status::idFor(Comment::class, Status::COMMENT_PENDING),
        ]);

        $this->get(route('blogs.show', $post->slug))
            ->assertOk()
            ->assertSee('Hemos recibido tu comentario')
            ->assertDontSee('El viaje estuvo muy bien.');

        $comment = Comment::query()->firstOrFail();
        $comment->update([
            'status_id' => Status::idFor(Comment::class, Status::COMMENT_PUBLISHED),
        ]);

        $this->get(route('blogs.show', $post->slug))
            ->assertOk()
            ->assertSee('Ana')
            ->assertSee('El viaje estuvo muy bien.');

        $this->get(route('blogs'))
            ->assertOk()
            ->assertSee('>1</span>', false);
    }

    public function test_a_filled_trap_does_not_store_the_comment(): void
    {
        $post = Blog::factory()->create(['slug' => 'viaje-trampa']);

        $this->post(route('blogs.comments.store', $post->slug), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'comment' => 'Enlace de spam',
            'ct_extra' => 'relleno',
        ])->assertRedirect();

        $this->assertDatabaseCount('blog_comments', 0);
    }

    public function test_admin_can_create_publish_and_delete_a_comment(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Blog::factory()->create(['name' => 'Post con ficha']);

        $this->actingAs($admin)
            ->post(route('admin.comments.store'), [
                'blog_id' => $post->id,
                'name' => 'Luis',
                'email' => 'luis@example.com',
                'comment' => 'Comentario de oficina.',
                'status_id' => Status::idFor(Comment::class, Status::COMMENT_PUBLISHED),
            ])
            ->assertRedirect(route('admin.comments.index'));

        $comment = Comment::query()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.comments.show', $comment))
            ->assertOk()
            ->assertSee('Comentario de oficina.')
            ->assertSee('Post con ficha')
            ->assertDontSee('Editar');

        $this->actingAs($admin)
            ->get(route('admin.comments.index'))
            ->assertOk()
            ->assertSee('Más Info', false)
            ->assertSee('Publicar', false)
            ->assertSee('¿Publicar este comentario en el blog?', false)
            ->assertSee('¿Seguro de que deseas eliminar este comentario?', false)
            ->assertDontSee('/edit', false);

        $this->actingAs($admin)
            ->get('/admin/comentarios/'.$comment->id.'/edit')
            ->assertNotFound();

        $this->actingAs($admin)
            ->post(route('admin.comments.publish', $comment))
            ->assertRedirect(route('admin.comments.index'));

        $comment->refresh();
        $this->assertSame('Comentario de oficina.', $comment->comment);
        $this->assertSame(
            Status::idFor(Comment::class, Status::COMMENT_PUBLISHED),
            $comment->status_id
        );

        $this->actingAs($admin)
            ->delete(route('admin.comments.destroy', $comment))
            ->assertRedirect(route('admin.comments.index'));

        $this->assertDatabaseCount('blog_comments', 0);
    }

    public function test_admin_can_open_the_subscriber_list(): void
    {
        $admin = User::factory()->admin()->create();
        Subscriber::query()->create([
            'name' => 'Marta',
            'email' => 'marta@example.com',
            'status_id' => Status::idFor(\App\Models\Client::class, Status::CLIENT_ACTIVE),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.subscribers.index'))
            ->assertOk()
            ->assertSee('Suscriptores')
            ->assertSee(route('api.datatable.subscribers'), false);

        $this->actingAs($admin)
            ->getJson(route('api.datatable.subscribers'))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Marta', 'email' => 'marta@example.com']);
    }
}
