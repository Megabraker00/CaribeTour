@extends('front_template')
@section('title', 'Reserva confirmada '.$booking->external_ref)
@section('description', 'El pago de la reserva '.$booking->external_ref.' se ha registrado. Guarda el localizador para consultarla.')
@section('robots', 'noindex, nofollow')

@section('content')
<!-- container -->
    <section class="container my-4">

        <div class="row">

            <div class="col-md-6 col-sm-12 col-lg-4 order-last order-lg-first">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Resumen de tu reserva</h5>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <p>
                            <img loading="lazy" src="{{ \App\Support\CardImage::card($product->mainImage?->path ?? 'images/image_12.jpg') }}" alt="Imagen del {{$product->name}}" title="{{$product->name}}" class="img-aspect-4-3 card-img img-fluid">
                            </p>
                            <h5 class="card-title" title="{{$product->name}}">{{$product->name}}</h5>
                            <div class="card-subtitle mb-2 text-muted" title="Resumen">
                                <ul class="tour-info">
                                    @include('reservation.partials.kind', ['product' => $product])
                                    <li title="{{ $product->starsLabel() }}"><i class="bi bi-trophy-fill" aria-hidden="true"></i><strong>Categoría:</strong>
                                        @if ($product->stars() > 0)
                                            <span class="star-{{ $product->stars() }} fs-6" role="img" aria-label="{{ $product->starsLabel() }}"></span>
                                        @else
                                            <span class="text-muted small">Sin clasificar</span>
                                        @endif
                                    </li>
                                    <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><strong>Destino:</strong> {{$product->category}} - {{$product->category?->parentCategory}}</li>
                                    <li><i class="bi bi-arrow-up-right-square-fill" aria-hidden="true"></i><strong>Salida:</strong> {{ ucfirst(\Carbon\Carbon::parse($productDeparture)->locale('es')->translatedFormat('l d \d\e F \d\e Y')) }}</li>
                                    <li><i class="bi bi-arrow-down-left-square-fill" aria-hidden="true"></i><strong>Regreso:</strong> {{ ucfirst(\Carbon\Carbon::parse($productReturn)->locale('es')->translatedFormat('l d \d\e F \d\e Y')) }}</li>
                                    <li><i class="bi bi-calendar-week-fill" aria-hidden="true"></i><strong>Duración:</strong> {{$days}} Días - {{$nights}} Noches</li>
                                    @if(!empty($product->meta['includes']))
                                    <i class="bi bi-ui-checks" aria-hidden="true"></i><strong>Incluye: </strong>
                                        <ul>
                                            @foreach($product->meta['includes'] as $include)
                                                <li>{{ $include }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    <li title="Precio por persona"><i class="bi bi-tag-fill" aria-hidden="true"></i><strong class="fs-5">Precio por Persona: </strong><span class="fs-4 fw-bold">{{$price}}&euro;</span></li>
                                </ul>
                            </div>
                            
                        </div>
                        <div class="card-footer fs-3">                            
                             <strong>
                                <i class="bi bi-cash-stack" aria-hidden="true"></i> TOTAL:   <span title="Total a pagar">{{ $booking->formattedPassengersTotal() }}&euro;</span>
                            </strong>                            
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-md-6 col-sm-12 col-lg-8 order-first order-lg-last" id="printable-area">

                <div class=" justify-content-center">

                    {{-- 1. MENSAJE DE ÉXITO --}}
                    <div class="card shadow-sm text-center">

                        <div class="card-body">
                            <div class="mb-4">
                                <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;" aria-hidden="true"></i>
                            </div>
                            <h1 class="display-5 fw-bold">¡Pago Confirmado!</h1>

                            <p class="lead text-muted">Gracias por confiar en nosotros. Tu reserva para <strong>{{ $product->name }}</strong> ha sido procesada con éxito.</p>

                            <div class="badge bg-light fs-5 text-dark border p-2 mt-2">
                                Número de reserva: <span class="fw-bold">{{ $booking->external_ref }}</span>
                            </div>
                            
                        </div>

                    </div>

                    {{-- 2. DETALLES DEL TITULAR --}}

                    <div class="row">

                        <div class="col-sm-12 col-md-12 col-lg-8">
                            <div class="card shadow-sm mt-4">
                                <div class="card-header bg-white py-4">
                                    <h4 class="mb-0"><i class="bi bi-info-circle me-2" aria-hidden="true"></i>Detalles</h4>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-3 d-flex justify-content-between border-bottom pb-2">
                                            <span class="text-muted">Tipo:</span>
                                            <span class="fw-bold">{{ $product->kindLabel() }}</span>
                                        </li>
                                        <li class="mb-3 d-flex justify-content-between border-bottom pb-2">
                                            <span class="text-muted">Producto:</span>
                                            <span class="fw-bold">{{ $product->name }}</span>
                                        </li>
                                        <li class="mb-3 d-flex justify-content-between border-bottom pb-2">
                                            <span class="text-muted">Titular:</span>
                                            <span class="fw-bold"></span>{{$booking->client}}
                                        </li>
                                        <li class="mb-3 d-flex justify-content-between border-bottom pb-2">
                                            <span class="text-muted">Email de notificaci&oacute;n:</span>
                                            <span class="fw-bold">{{$booking->client->email}}</span>
                                        </li>
                                        <li class="mb-3 d-flex justify-content-between border-bottom pb-2">
                                            <span class="text-muted">Pasajeros:</span>
                                            <ol>
                                            @foreach ($booking->passengers as $passenger)
                                                <li>{{ $passenger }} | {{ $passenger->ageLabel() ?? '—' }} | {{ $passenger->dni_passport }}</li>
                                            @endforeach
                                            </ol>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- 3. RESUMEN DEL PAGO --}}
                        <div class="col-sm-12 col-md-12 col-lg-4">
                            <div class="card shadow-sm mt-4 bg-light">
                                <div class="card-body">
                                    <h4 class="card-tile">Resumen del Pago</h4>
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <span class="h5 mb-0">Total Pagado:</span>
                                        <span class="h4 mb-0 fw-bold text-primary">{{ $booking->formattedPassengersTotal() }}&euro;</span>
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button onclick="window.print();" class="btn btn-outline-dark">
                                            <i class="bi bi-printer me-2" aria-hidden="true"></i>Imprimir Recibo
                                        </button>
                                        <a href="{{ url('/') }}" class="btn btn-primary">
                                            Volver al Inicio
                                        </a>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- 4. PRÓXIMOS PASOS --}}
                    <div class="my-4 p-4 bg-white rounded shadow-sm border-start border-success border-4">
                        <h5>¿Qué sigue ahora?</h5>
                        <p class="text-muted mb-0">
                            En breve recibirás un correo electrónico de confirmación al mail {{ $booking->client->email }}.
                            También puedes <a href="{{ route('reservation.lookup') }}">consultar tu reserva</a>
                            en cualquier momento con el localizador <strong>{{ $booking->external_ref }}</strong> y el correo del titular.
                            Si tienes alguna duda, <a href="{{ route('contacto') }}">contacta</a> con nuestro equipo citando esa referencia.
                        </p>
                    </div>


                </div>               

            </div>

        </div>

        <div class="d-print-none">
            <x-related-products :products="$relatedProducts" />
        </div>

    </section>
    <!-- /container -->
@endsection
