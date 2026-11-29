@extends('front_template')
@section('title', $province->name.', '.$province->parentCategory->name)
@section('description', $metaDescription)
@section('og_image', $ogImage ?? asset('images/og-default.jpg'))


@section('content')
    <!-- container -->
    <section class="container my-4">        

        <div class="row">

            <div class="col-sm-12 col-md-12 col-lg-9 mb-4">
                <h1 class="mb-4"><strong>{{$province->name}}</strong></h1>
                @if (!empty($province->meta['description']))
                    <div class="mb-4 tour-description">{!! $province->meta['description'] !!}</div>
                @endif
                <hr>
                
                @forelse ($tours as $tour)
                    @php
                        $cheapItinerary = $tour->cheapestItinerary();
                        $firstSeg = $cheapItinerary?->firstSegment();
                        $tourImage = $tour->images->first(fn ($image) => (bool) $image->is_main) ?? $tour->images->first();
                        $kindLabel = $tour->kindLabel();
                    @endphp

                    <div class="row mb-4">
                        <div class="col-md-6 mb-4">
                            <a href="{{ route('destinos.tour', ['country' => $countrySlug, 'province' => $province->slug, 'tour' => $tour->slug]) }}">
                            
                                <div class="card">
                                    <div class="card-body">
                                        <img src="{{ \App\Support\CardImage::card($tourImage?->path ?? 'images/image_12.jpg') }}" alt="Imagen de {{ $tour->name }}" loading="lazy" decoding="async" title="{{$tour->name}}" class="card-img img-aspect-16-9">
                                    </div>
                                </div>

                            </a>
                        </div>

                        <div class="col-md-6">
                            <a class="text-decoration-none" href="{{ route('destinos.tour', ['country' => $countrySlug, 'province' => $province->slug, 'tour' => $tour->slug]) }}" title="{{$tour->name}}">
                                <h2>{{$tour->name}}</h2>
                            </a>

                            <ul class="tour-info">
                                <li><i class="bi bi-signpost-2-fill" aria-hidden="true"></i><strong>Tipo:</strong> {{ $kindLabel }}</li>
                                <li title="{{ $tour->starsLabel() }}"><i class="bi bi-trophy-fill" aria-hidden="true"></i><strong>Categoría:</strong>
                                    @if ($tour->stars() > 0)
                                        <span class="star-{{ $tour->stars() }} fs-6" role="img" aria-label="{{ $tour->starsLabel() }}"></span>
                                    @else
                                        <span class="text-muted small">Sin clasificar</span>
                                    @endif
                                </li>
                                <li title="{{$province->name}}"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><strong>Destino:</strong> {{$province->name}} - {{$province->parentCategory}}</li>
                                <li>
                                    <i class="bi bi-arrow-up-right-square-fill" aria-hidden="true"></i><strong>Salida:</strong>
                                    @if ($firstSeg?->departure_date)
                                        {{ ucfirst(\Carbon\Carbon::parse($firstSeg->departure_date)->locale('es')->translatedFormat('l d \d\e F \d\e Y')) }}
                                    @else
                                        <span class="text-muted">Ver fechas</span>
                                    @endif
                                </li>
                                <li title="Precio por persona">
                                    <span class="fs-4">
                                        <i class="bi bi-tag-fill" aria-hidden="true"></i><strong>Desde:</strong>
                                        @if ($cheapItinerary)
                                            {{ number_format($cheapItinerary->fullPrice(), 2, ',', '.') }}€
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </span>
                                </li>
                            </ul>

                            <div class="mt-4">
                                <a title="Ver fechas disponibles para {{$tour->name}}" href="{{ route('destinos.tour', ['country' => $countrySlug, 'province' => $province->slug, 'tour' => $tour->slug]) }}" class="btn btn-primary me-2">Ver Fechas</a>
                                <a href="{{ route('contacto', ['tour' => $tour->slug]) }}#name" class="btn btn-secondary" title="Realizar una consulta sobre {{ $tour->name }}">Consultar</a>
                            </div>
                        </div>
                    </div>

                    @if (!$loop->last)
                        <hr>
                    @endif

                @empty
                    <x-other-destinations>
                        Actualmente no hay tours ni excursiones disponibles en <strong>{{ $province->name }}</strong>.
                        ¡Vuelve pronto o consulta otras provincias!
                    </x-other-destinations>
                @endforelse

                <div class="mt-4 d-flex justify-content-center">
                    {!! $tours->links() !!}
                </div>
                

            </div>

            <!-- buscador y promo -->
            <div class="col-md-12 col-lg-3 mb-4">

                @include('components.buscador')

                @include('components.promo')

            </div>
            <!-- /buscador y promo -->

        </div> 


    </section>
    <!-- /container -->
@endsection