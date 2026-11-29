<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Itinerary;
use App\Models\Product;
use App\Models\Segment;
use App\Models\Terminal;
use Carbon\Carbon;
use Database\Seeders\StatusSeeder;
use Database\Seeders\TypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExcursionBookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([TypeSeeder::class, StatusSeeder::class]);
        Carbon::setTestNow(Carbon::parse('2026-10-18 12:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_an_excursion_is_listed_and_reserved_like_a_tour(): void
    {
        $country = Category::factory()->create(['name' => 'Colombia', 'slug' => 'colombia']);
        $province = Category::factory()->create([
            'name' => 'Medellín',
            'slug' => 'medellin',
            'parent_id' => $country->id,
        ]);
        $tour = $this->product($province, 'tour', 'Tour de la ciudad', 'tour-ciudad');
        $excursion = $this->product($province, 'excursion', 'Excursión al páramo', 'excursion-paramo');
        $itinerary = $excursion->itineraries()->first();

        $provincePage = $this->get(route('destinos.provincia', [
            'country' => 'colombia',
            'province' => 'medellin',
        ]))->assertOk();

        $provincePage
            ->assertSee('Tour de la ciudad')
            ->assertSee('Excursión al páramo')
            ->assertSee('Tour')
            ->assertSee('Excursión')
            ->assertSee(route('destinos.tour', [
                'country' => 'colombia',
                'province' => 'medellin',
                'tour' => $excursion->slug,
            ]), false);

        $this->get(route('destinos.tour', [
            'country' => 'colombia',
            'province' => 'medellin',
            'tour' => $excursion->slug,
        ]))
            ->assertOk()
            ->assertSee('Excursión al páramo')
            ->assertSee('<strong>Tipo:</strong> Excursión', false)
            ->assertDontSee('<p class="text-muted mb-1">Excursión</p>', false)
            ->assertSee('Reservar Fechas')
            ->assertSee(route('reservation.create', [
                'product' => $excursion->slug,
                'itinerary' => $itinerary->id,
            ]), false);

        $this->get(route('reservation.create', [
            'product' => $excursion->slug,
            'itinerary' => $itinerary->id,
        ]))
            ->assertOk()
            ->assertSee('Reservar')
            ->assertSee('Excursión al páramo')
            ->assertSee('<strong>Tipo:</strong> Excursión', false)
            ->assertSee(route('reservation.store', [
                'product' => $excursion->slug,
                'itinerary' => $itinerary->id,
            ]), false);

        $this->get(route('resultados', ['destino' => 'colombia/medellin']))
            ->assertOk()
            ->assertSee('Excursión al páramo')
            ->assertSee('Tour de la ciudad');

        $this->get(route('servicios.detalle', $excursion->slug))
            ->assertRedirect(route('destinos.tour', [
                'country' => 'colombia',
                'province' => 'medellin',
                'tour' => $excursion->slug,
            ]));

        $this->get(route('destinos.tour', [
            'country' => 'colombia',
            'province' => 'medellin',
            'tour' => $tour->slug,
        ]))
            ->assertOk()
            ->assertSee('<strong>Tipo:</strong> Tour', false);

        $this->get(route('servicios.detalle', $tour->slug))->assertNotFound();
    }

    private function product(Category $province, string $kind, string $name, string $slug): Product
    {
        $product = Product::factory()->{$kind}()->active()->create([
            'name' => $name,
            'slug' => $slug,
            'category_id' => $province->id,
        ]);
        $terminal = Terminal::factory()->create();
        $itinerary = Itinerary::factory()->create([
            'product_id' => $product->id,
            'available_stock' => 8,
            'total_stock' => 8,
            'price' => 40,
            'taxes' => 5,
        ]);
        Segment::factory()->create([
            'itinerary_id' => $itinerary->id,
            'sort_order' => 1,
            'departure_date' => '2026-12-20 09:00:00',
            'arrival_date' => '2026-12-20 18:00:00',
            'departure_terminal_id' => $terminal->id,
            'arrival_terminal_id' => $terminal->id,
        ]);

        return $product;
    }
}
