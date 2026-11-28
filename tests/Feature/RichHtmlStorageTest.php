<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\Status;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\StatusSeeder;
use Database\Seeders\TypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RichHtmlStorageTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([TypeSeeder::class, StatusSeeder::class]);
        $this->admin = User::factory()->create();
    }

    public function test_blog_category_and_product_forms_store_safe_html(): void
    {
        $payload = '<p onclick="alert(1)">Hola</p><script>alert(1)</script>'
            .'<table><tr><td>Lunes</td></tr></table>'
            .'<img src="https://cdn.example/playa.jpg" alt="Playa" onerror="alert(1)">';

        $this->actingAs($this->admin)
            ->post(route('admin.blogs.store'), [
                'name' => 'Guía segura',
                'slug' => 'guia-segura',
                'content' => $payload,
                'status_id' => Status::idFor(Blog::class, Status::BLOG_PUBLISHED),
            ])
            ->assertRedirect(route('admin.blogs.index'));

        $storedBlog = Blog::query()->where('slug', 'guia-segura')->value('content');
        $this->assertIsString($storedBlog);
        $this->assertStringContainsString('<p>Hola</p>', $storedBlog);
        $this->assertStringContainsString('<table>', $storedBlog);
        $this->assertStringContainsString('src="https://cdn.example/playa.jpg"', $storedBlog);
        $this->assertStringNotContainsString('<script', $storedBlog);
        $this->assertStringNotContainsString('onclick', $storedBlog);
        $this->assertStringNotContainsString('onerror', $storedBlog);

        $this->actingAs($this->admin)
            ->post(route('admin.blogs.store'), [
                'name' => 'Solo script',
                'slug' => 'solo-script',
                'content' => '<script>alert(1)</script>',
                'status_id' => Status::idFor(Blog::class, Status::BLOG_PUBLISHED),
            ])
            ->assertSessionHasErrors('content');
        $this->assertNull(Blog::query()->where('slug', 'solo-script')->first());

        $this->actingAs($this->admin)
            ->post(route('admin.categories.store'), [
                'name' => 'República Dominicana',
                'slug' => 'republica-dominicana',
                'status_id' => Status::idFor(Category::class, Status::CATEGORY_ACTIVE),
                'meta_description' => $payload,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('slug', 'republica-dominicana')->firstOrFail();
        $storedCategory = $this->storedDescription($category);
        $this->assertStringContainsString('<p>Hola</p>', $storedCategory);
        $this->assertStringNotContainsString('<script', $storedCategory);

        $supplier = Supplier::factory()->create();
        $this->actingAs($this->admin)
            ->post(route('admin.catalog.store', 'tours'), [
                'name' => 'Tour seguro',
                'slug' => 'tour-seguro',
                'category_id' => $category->id,
                'supplier_id' => $supplier->id,
                'status_id' => Status::idFor(Product::class, Status::PRODUCT_ACTIVE),
                'meta_description' => $payload,
                'meta_includes' => "Guía\nTraslado",
                'meta_stars' => 4,
            ])
            ->assertRedirect();

        $product = Product::query()->where('slug', 'tour-seguro')->firstOrFail();
        $storedProduct = $this->storedDescription($product);
        $this->assertStringContainsString('<table>', $storedProduct);
        $this->assertStringNotContainsString('<script', $storedProduct);
        $this->assertSame(4, $product->stars());
        $this->assertSame(['Guía', 'Traslado'], $product->meta['includes']);
    }

    public function test_already_stored_html_is_filtered_when_rendered(): void
    {
        $blog = Blog::factory()->create([
            'slug' => 'post-antiguo',
            'status_id' => Status::idFor(Blog::class, Status::BLOG_PUBLISHED),
            'created_user_id' => $this->admin->id,
        ]);
        DB::table('blogs')->where('id', $blog->id)->update([
            'content' => '<script>alert(1)</script><p>Texto publicado</p><iframe src="https://evil.test"></iframe>',
        ]);

        $this->get(route('blogs.show', 'post-antiguo'))
            ->assertOk()
            ->assertSee('<p>Texto publicado</p>', false)
            ->assertDontSee('<iframe', false)
            ->assertDontSee('alert(1)', false);

        $category = Category::factory()->create();
        $category->metaData()->create([
            'meta_data' => [
                'description' => '<p onclick="alert(1)">Destino</p><script>alert(1)</script>',
            ],
        ]);
        $category->unsetRelation('metaData');

        $this->assertStringContainsString('<p>Destino</p>', $category->meta['description']);
        $this->assertStringNotContainsString('<script', $category->meta['description']);
        $this->assertStringNotContainsString('onclick', $category->meta['description']);
    }

    private function storedDescription(Category|Product $model): string
    {
        $json = DB::table('meta_data')
            ->where('meta_dataable_type', $model::class)
            ->where('meta_dataable_id', $model->getKey())
            ->value('meta_data');

        $data = json_decode((string) $json, true);

        return (string) ($data['description'] ?? '');
    }
}
