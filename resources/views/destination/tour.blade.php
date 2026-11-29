@extends('front_template')
@section('title', $tour->name)
@section('description', $metaDescription)
@php
    $tourImageUrl = \App\Support\StructuredData::productImageUrl($tour);
@endphp
@section('og_image', $tourImageUrl ?? asset('images/og-default.jpg'))

@push('jsonld')
    <x-json-ld :data="\App\Support\StructuredData::touristTrip($tour, $metaDescription, $price)" />
@endpush

@section('content')
    <!-- container -->

    <section class="container my-4">

        <!-- carousel and description -->
        <div class="row">
            <!-- carousel -->
            <div class="col-md-12 col-lg-6 col-xl-6 mb-4">

                <div class="card shadow">

                    <div class="card-body">

                        <div id="carouselTourCaptions" class="carousel slide carousel-fade" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                @foreach ($tour->images as $image)
                                    <button type="button" data-bs-target="#carouselTourCaptions" data-bs-slide-to="{{$loop->index}}"
                                        class="{{ $image->is_main == 1 ? 'active' : '' }}" aria-current="{{ $image->is_main == 1 ? 'true' : 'false' }}" aria-label="Slide {{ $loop->index + 1 }}"></button>
                                @endforeach
                            </div>
                            <div class="carousel-inner">

                                @foreach ($tour->images as $image)
                                    <div class="carousel-item {{ $image->is_main == 1 ? 'active' : '' }}">
                                        <img src="{{ \App\Support\CardImage::tour($image->path) }}"
                                            class="d-block w-100 h-auto" alt="Imagen de {{$image->name}}" decoding="async" @unless ($loop->first) loading="lazy" @endunless>
                                        <div class="carousel-caption d-none d-md-block">
                                            {{-- <h5>{{$image->name}}</h5> --}}
                                            <p>{{$image->name}}</p>
                                        </div>
                                    </div>                                    
                                @endforeach
                                
                            </div>
                            <button class="carousel-control-prev" type="button"
                                data-bs-target="#carouselTourCaptions" data-bs-slide="prev">
                                <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                <span class="visually-hidden">Anterior</span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                data-bs-target="#carouselTourCaptions" data-bs-slide="next">
                                <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                <span class="visually-hidden">Siguiente</span>
                            </button>
                        </div>

                    </div>

                </div>

            </div>
            <!-- /carousel -->

            <!-- description -->
            <div class="col-md-12 col-lg-6 col-xl-6 mb-4">

                <h1 class="h2">{{ $tour->name }}</h1>
                <hr>

                <ul class="tour-info">
                    @include('reservation.partials.kind', ['product' => $tour])
                    <li title="{{ $tour->starsLabel() }}"><i class="bi bi-trophy-fill" aria-hidden="true"></i><strong>Categoría:</strong>
                        @if ($tour->stars() > 0)
                            <span class="star-{{ $tour->stars() }} fs-6" role="img" aria-label="{{ $tour->starsLabel() }}"></span>
                        @else
                            <span class="text-muted small">Sin clasificar</span>
                        @endif
                    </li>
                    <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><strong>Destino:</strong> {{$tour->category}}</li>
                    <li>
                        <i class="bi bi-arrow-up-right-square-fill" aria-hidden="true"></i><strong>Salida:</strong>
                        @if ($tourDeparture)
                            {{ ucfirst(\Carbon\Carbon::parse($tourDeparture)->locale('es')->translatedFormat('l d \d\e F \d\e Y')) }}
                        @else
                            <span class="text-muted">Consultar disponibilidad</span>
                        @endif
                    </li>
                    <li>
                        <i class="bi bi-arrow-down-left-square-fill" aria-hidden="true"></i><strong>Regreso:</strong>
                        @if ($tourReturn)
                            {{ ucfirst(\Carbon\Carbon::parse($tourReturn)->locale('es')->translatedFormat('l d \d\e F \d\e Y')) }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </li>
                    <li><i class="bi bi-calendar-week-fill" aria-hidden="true"></i><strong>Duración:</strong> {{ $days ?? '—' }} Días - {{ $nights ?? '—' }} Noches</li>
                    <li title="Precio por persona"><i class="bi bi-tag-fill" aria-hidden="true"></i><strong class="fs-5">Precio por Persona: </strong><span class="fs-4 fw-bold">@if ($price !== null){{ $price }}&euro;@else<span class="text-muted">Consultar</span>@endif</span></li>
                </ul>

                <div class="mt-4">
                    @if ($firstDate)
                        <a href="{{ route('reservation.create', ['product' => $tour->slug, 'itinerary' => $firstDate->id]) }}" class="btn btn-primary me-2">Reservar Fechas</a>
                    @endif
                    <a href="{{ route('contacto', ['tour' => $tour->slug]) }}#name" class="btn btn-secondary" title="Realizar una consulta sobre {{ $tour->name }}">Consultar</a>
                </div>
            </div>
            <!-- /description -->

        </div>
        <!-- /carousel and description -->

        <!-- itinerary and calendar -->
        <div class="row mt-4">
            <div class="col-md-12 col-lg-6 col-xl-6">

                @if (!empty($tour->meta['description']))
                    <h2 class="h5 fw-normal"><i class="bi bi-card-text" aria-hidden="true"></i> Descripción</h2>
                    <div class="tour-description mb-4">{!! $tour->meta['description'] !!}</div>
                @endif

                @if(!empty($tour->meta['includes']))
                    <h2 class="h5 fw-normal"><i class="bi bi-card-checklist" aria-hidden="true"></i> Incluye</h2>
                    <ul>
                        @foreach($tour->meta['includes'] as $include)
                            <li>{{ $include }}</li>
                        @endforeach
                    </ul>
                @endif

            </div>

            <!-- calendar -->
            <div class="col-md-12 col-lg-6 col-xl-6">

                <div class="table-responsive">
                
                    <table class="table text-center">
                        <caption class="text-center">Fechas disponibles</caption>

                        <thead>
                            <tr>
                                <th>
                                    <button id="prevMonth" type="button" class="btn btn-primary" title="Mes anterior" aria-label="Mes anterior">
                                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                                    </button>
                                </th>

                                <th colspan="5" class="text-center">
                                    <h2 id="monthTitle" class="h4 mb-0 fw-normal" aria-live="polite" aria-atomic="true">{{ ucfirst(now()->translatedFormat('F Y')) }}</h2>
                                </th>

                                <th>
                                    <button id="nextMonth" type="button" class="btn btn-primary" title="Mes siguiente" aria-label="Mes siguiente">
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </button>
                                </th>
                            </tr>

                            <tr>
                                <th scope="col">Lun</th>
                                <th scope="col">Mar</th>
                                <th scope="col">Mie</th>
                                <th scope="col">Jue</th>
                                <th scope="col">Vie</th>
                                <th scope="col">Sab</th>
                                <th scope="col">Dom</th>
                            </tr>
                        </thead>

                        <tbody id="calendarBody">
                            <!-- JS pintará aquí -->
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /calendar -->
        </div>
        <!-- /itinerary and calendar -->

        <x-related-products :products="$relatedProducts" />

    </section>

    <!-- /container -->
@endsection

@section('custom-js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // Variables DOM
            const monthTitle = document.getElementById('monthTitle');
            const calendarBody = document.getElementById('calendarBody');
            const prevBtn = document.getElementById('prevMonth');
            const nextBtn = document.getElementById('nextMonth');

            const today = new Date();
            let currentMonth = today.getMonth();
            let currentYear = today.getFullYear();
            let viewMonth = currentMonth;
            let viewYear = currentYear;

            const monthNames = [
                'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
            ];

            // Mapa de precios
            let priceMap = {};

            // Función para crear mapa de precios de la API
            const reservationBase = @json(url('/reserva/'.$tour->slug));

            function buildPriceMap(apiResponse) {
                priceMap = {};

                apiResponse.data.forEach(item => {
                    const key = String(item.departure_date).slice(0, 10);
                    const amount = Number(item.price) + Number(item.taxes);
                    const current = priceMap[key];

                    if (current && current.amount <= amount) {
                        return;
                    }

                    priceMap[key] = {
                        amount,
                        label: new Intl.NumberFormat('es-ES', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }).format(amount),
                        itineraryId: item.id,
                    };
                });
            }

            // Función para calcular mes anterior/siguiente
            function getAdjacentMonth(month, year, direction) {
                let newMonth = month + direction;
                let newYear = year;
                if (newMonth < 0) {
                    newMonth = 11;
                    newYear--;
                }
                if (newMonth > 11) {
                    newMonth = 0;
                    newYear++;
                }

                return {
                    month: newMonth,
                    year: newYear
                };
            }

            // Función para pintar el calendario
            function renderCalendar() {
                const nextMonthTitle = `${monthNames[viewMonth]} ${viewYear}`;
                if (monthTitle.textContent !== nextMonthTitle) {
                    monthTitle.textContent = nextMonthTitle;
                }
                calendarBody.innerHTML = '';

                const firstDay = new Date(viewYear, viewMonth, 1);
                let startDay = firstDay.getDay();
                startDay = (startDay === 0) ? 6 : startDay - 1;

                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
                let day = 1;

                for (let week = 0; week < 6; week++) {
                    let row = '<tr>';

                    for (let i = 0; i < 7; i++) {
                        if (week === 0 && i < startDay) {
                            row += '<td class="text-muted"></td>';
                        } else if (day > daysInMonth) {
                            row += '<td class="text-muted"></td>';
                        } else {
                            const isToday = day === today.getDate() &&
                                viewMonth === today.getMonth() &&
                                viewYear === today.getFullYear();

                            const key =
                                `${viewYear}-${String(viewMonth + 1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
                            const slot = priceMap[key] || null;

                            row += `
<td class="${isToday ? 'table-warning fw-bold' : ''}">
    <div class="d-flex flex-column align-items-center">
        <span>${day}</span>
        ${slot ? `<a href="${reservationBase}/${slot.itineraryId}" class="text-decoration-none" title="Reserva para el ${day} de ${monthNames[viewMonth]}"><small class="text-success fw-bold fs-6">${slot.label}€</small></a>` : ''}
    </div>
</td>
`;
                            day++;
                        }
                    }

                    row += '</tr>';
                    calendarBody.innerHTML += row;
                }

                // Bloquear mes anterior si estamos en el actual
                prevBtn.disabled = viewMonth === currentMonth && viewYear === currentYear;

                // Actualizar tooltips dinámicos
                const prev = getAdjacentMonth(viewMonth, viewYear, -1);
                const next = getAdjacentMonth(viewMonth, viewYear, 1);
                prevBtn.title = `${monthNames[prev.month]} ${prev.year}`;
                nextBtn.title = `${monthNames[next.month]} ${next.year}`;
                prevBtn.setAttribute('aria-label', prevBtn.title);
                nextBtn.setAttribute('aria-label', nextBtn.title);
            }

            // Función para cargar precios desde la API
            async function loadPrices() {
                try {
                    // Cambia esta URL por tu endpoint real
                    const product_id = {{$tour->id}}; // ID del producto/tour
                    const baseUrl = window.location.origin;
                    const response = await fetch(`${baseUrl}/api/v1/products/${product_id}/itineraries?month=${viewMonth+1}&year=${viewYear}`);
                    const data = await response.json();
                    buildPriceMap(data);
                    renderCalendar();
                } catch (e) {
                    console.error('Error cargando precios', e);
                    // igual renderiza calendario sin precios
                    priceMap = {};
                    renderCalendar();
                }
            }

            // Eventos botones
            prevBtn.addEventListener('click', () => {
                viewMonth--;
                if (viewMonth < 0) {
                    viewMonth = 11;
                    viewYear--;
                }
                loadPrices();
            });

            nextBtn.addEventListener('click', () => {
                viewMonth++;
                if (viewMonth > 11) {
                    viewMonth = 0;
                    viewYear++;
                }
                loadPrices();
            });

            // Inicializar calendario
            loadPrices();
        });
    </script>
@endsection