<x-mail::message>
# Reserva confirmada

Hola {{ $booking->client?->name }},

Tu reserva **{{ $booking->external_ref }}** se ha pagado correctamente.

@php
    $reservedProduct = $booking->itineraries->first()?->product;
@endphp
@if ($reservedProduct)
- Tipo: {{ $reservedProduct->kindLabel() }}
- Producto: {{ $reservedProduct->name }}
@endif
- Total: {{ $booking->formattedPassengersTotal() }} {{ $booking->currency }}
- Pasajeros: {{ $booking->passengers->count() }}

Conserva este localizador para consultar tu reserva.

<x-mail::button :url="route('reservation.lookup')">
Consultar mi reserva
</x-mail::button>

Gracias por viajar con {{ config('app.name') }}.
</x-mail::message>
