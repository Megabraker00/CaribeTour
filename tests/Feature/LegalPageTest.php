<?php

namespace Tests\Feature;

use App\Models\Legal;
use App\Models\Status;
use App\Models\User;
use Database\Seeders\StatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StatusSeeder::class);
    }

    public function test_published_documents_are_listed_with_breadcrumbs(): void
    {
        Legal::factory()->create([
            'name' => 'Aviso legal',
            'slug' => 'aviso-legal',
            'content' => '<p>Texto legal publicado.</p>',
        ]);
        Legal::factory()->draft()->create([
            'name' => 'Borrador secreto',
            'slug' => 'borrador-secreto',
        ]);

        $this->get(route('legal'))
            ->assertOk()
            ->assertSee('aria-label="breadcrumb"', false)
            ->assertSee('Inicio')
            ->assertSee('Legal')
            ->assertSee('Aviso legal')
            ->assertSee('Texto legal publicado.')
            ->assertDontSee('Borrador secreto');
    }

    public function test_show_page_names_the_document_in_the_breadcrumb(): void
    {
        $document = Legal::factory()->create([
            'name' => 'Uso de cookies',
            'slug' => 'uso-de-cookies',
            'content' => '<p>Usamos cookies propias.</p>',
        ]);

        $this->get(route('legal.show', $document))
            ->assertOk()
            ->assertSee('<h1 class="mb-4">Uso de cookies</h1>', false)
            ->assertSee('Usamos cookies propias.')
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('legal'), false);
    }

    public function test_draft_document_is_not_public(): void
    {
        $document = Legal::factory()->draft()->create(['slug' => 'oculto']);

        $this->get(route('legal.show', $document))->assertNotFound();
    }

    public function test_footer_links_point_at_the_legal_pages(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee(route('legal.show', 'condiciones-de-uso'), false)
            ->assertSee(route('legal.show', 'aviso-legal'), false)
            ->assertSee(route('legal.show', 'politica-de-privacidad'), false)
            ->assertSee(route('legal.show', 'uso-de-cookies'), false);
    }

    public function test_admin_stores_cleaned_html(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.legal.store'), [
                'name' => 'Nuevo aviso',
                'slug' => 'nuevo-aviso',
                'content' => '<p>Hola</p><script>alert(1)</script>',
                'status_id' => Status::idFor(Legal::class, Status::LEGAL_PUBLISHED),
            ])
            ->assertRedirect(route('admin.legal.index'));

        $document = Legal::query()->where('slug', 'nuevo-aviso')->first();
        $this->assertNotNull($document);
        $this->assertStringContainsString('<p>Hola</p>', $document->content);
        $this->assertStringNotContainsString('alert(1)', $document->content);

        $this->get(route('legal.show', $document))
            ->assertOk()
            ->assertDontSee('alert(1)', false);
    }

    public function test_sitemap_lists_published_documents(): void
    {
        $published = Legal::factory()->create(['slug' => 'aviso-publicado']);
        Legal::factory()->draft()->create(['slug' => 'borrador-legal']);

        $xml = $this->get(route('sitemap'))->assertOk()->getContent();

        $this->assertStringContainsString('<loc>'.route('legal').'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.route('legal.show', $published).'</loc>', $xml);
        $this->assertStringNotContainsString(route('legal.show', 'borrador-legal'), $xml);
    }
}
