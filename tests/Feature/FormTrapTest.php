<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\Itinerary;
use App\Models\Product;
use App\Models\Segment;
use App\Models\Status;
use App\Models\Supplier;
use App\Models\Terminal;
use App\Models\Type;
use App\Models\User;
use Database\Seeders\StatusSeeder;
use Database\Seeders\TypeSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class FormTrapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([TypeSeeder::class, StatusSeeder::class]);
    }

    public function test_public_forms_include_the_trap_field(): void
    {
        [$product, $itinerary] = $this->tour();

        $this->get(route('contacto'))->assertOk()->assertSee('name="ct_extra"', false);
        $this->get(route('reservation.lookup'))->assertOk()->assertSee('name="ct_extra"', false);
        $this->get(route('reservation.create', [$product, $itinerary]))->assertOk()->assertSee('name="ct_extra"', false);
        $this->get(route('password.request'))->assertOk()->assertSee('name="ct_extra"', false);
    }

    public function test_a_filled_trap_does_not_store_a_contact_message(): void
    {
        $this->post(route('contacto.store'), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'subject' => 'Oferta',
            'message' => 'Compra ahora',
            'ct_extra' => 'https://spam.test',
        ])->assertRedirect(route('contacto'))
            ->assertSessionHas('success', 'Hemos recibido tu mensaje. Te responderemos lo antes posible.');

        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_a_filled_trap_does_not_reveal_a_booking(): void
    {
        $client = Client::factory()->create(['email' => 'lookup@example.com']);
        $booking = Booking::factory()->create([
            'client_id' => $client->id,
            'external_ref' => 'LOC-TRAP',
        ]);

        $this->followingRedirects()
            ->from(route('reservation.lookup'))
            ->post(route('reservation.lookup.submit'), [
                'external_ref' => 'LOC-TRAP',
                'email' => 'lookup@example.com',
                'ct_extra' => 'bot',
            ])->assertOk()
            ->assertSee('No hemos encontrado una reserva con esos datos.', false)
            ->assertDontSee($booking->external_ref);
    }

    public function test_a_filled_trap_does_not_hold_seats(): void
    {
        [$product, $itinerary] = $this->tour();

        $this->from(route('reservation.create', [$product, $itinerary]))
            ->post(route('reservation.store', [$product, $itinerary]), [
                'itId' => $itinerary->id,
                'quantity' => 2,
                'customer_name' => 'Ana',
                'customer_last_name' => 'Garcia',
                'customer_nationality' => 'ES',
                'customer_document' => '12345678A',
                'customer_email' => 'ana@example.com',
                'customer_phone' => '+34600000000',
                'ct_extra' => 'bot',
                'passengers' => [
                    1 => [
                        'first_name' => 'Pax1',
                        'last_name' => 'Test',
                        'nationality' => 'ES',
                        'document' => 'DOC1',
                        'gender' => 'male',
                        'birth_date' => '1990-01-01',
                    ],
                    2 => [
                        'first_name' => 'Pax2',
                        'last_name' => 'Test',
                        'nationality' => 'ES',
                        'document' => 'DOC2',
                        'gender' => 'male',
                        'birth_date' => '1990-01-02',
                    ],
                ],
            ])->assertRedirect()
            ->assertSessionHasErrors('form');

        $this->assertSame(5, $itinerary->fresh()->available_stock);
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_a_filled_trap_does_not_send_a_password_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => $user->email,
                'ct_extra' => 'bot',
            ])->assertRedirect(route('password.request'))
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertNothingSent();
    }

    public function test_an_empty_trap_still_sends_the_password_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => $user->email,
                'ct_extra' => '',
            ])->assertRedirect(route('password.request'))
            ->assertSessionHas('status', __('passwords.sent'));

        Notification::assertSentTo($user, ResetPassword::class);
    }

    /**
     * @return array{0: Product, 1: Itinerary}
     */
    private function tour(): array
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'category_id' => Category::factory()->create()->id,
            'type_id' => Type::idFor(Product::class, Type::TOUR),
            'status_id' => Status::idFor(Product::class, Status::PRODUCT_ACTIVE),
            'supplier_id' => Supplier::factory()->create()->id,
            'created_user_id' => $user->id,
        ]);
        $itinerary = Itinerary::factory()->create([
            'product_id' => $product->id,
            'available_stock' => 5,
            'total_stock' => 5,
        ]);
        $terminal = Terminal::factory()->create();
        Segment::factory()->create([
            'itinerary_id' => $itinerary->id,
            'type_id' => Type::idFor(Product::class, Type::FLIGHT),
            'departure_terminal_id' => $terminal->id,
            'arrival_terminal_id' => $terminal->id,
        ]);

        return [$product, $itinerary];
    }
}
