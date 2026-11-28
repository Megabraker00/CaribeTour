@extends('front_template')

@section('title', 'Especialistas en viajes al Caribe')
@section('description', 'Viaja al Caribe con CaribeTour. Vuelos, hoteles y paquetes a Punta Cana, Riviera Maya, Cuba y más, con atención personalizada.')

@push('jsonld')
    <x-json-ld :data="\App\Support\StructuredData::organization()" />
@endpush

@section('hero')
    <div class="row mt-4">
        @include('components.carousel')
        
        <div class="col-md-12 col-lg-4">
            @include('components.buscador')
        </div>
    </div>
@endsection

@section('content')
    <!-- testimonial -->
    <div class="bottom-shadow">
        <section class="container py-4">
            <div class="row">
                <div class="col-md-4 mb-4" title="Explora el Mundo con CaribeTour" style="background-image: url('{{ \App\Support\CardImage::hero('images/explora.jpg') }}'); background-repeat: no-repeat; background-size: contain; background-position: center;"></div>

                <div class="col-md-12 col-lg-8">
                    <h1 class="h3">Explora el mundo con CaribeTour</h1>
                    <hr>

                    <div class="row">

                        <div class="col-md-6">
                            <p>
                                ¡Bienvenidos a Caribe Tour! Nos complace recibirte en nuestra plataforma, donde cada viaje comienza con un sueño y se convierte en una experiencia inolvidable. En Caribe Tour, estamos comprometidos a hacer que tu próximo viaje sea más que un simple destino. 
                            </p>
            
                        </div>
            
                        <div class="col-md-6">
                            <p>
                                En Caribe Tour, nos enorgullece nuestra reputación de excelencia en el servicio, la atención al cliente y en la oferta de los mejores precios del mercado. Gracias a nuestras alianzas estratégicas con los principales proveedores de viajes, te garantizamos tarifas competitivas y promociones exclusivas que no encontrarás en ningún otro lugar. 
                            </p>
            
                        </div>

                    </div>
                </div>

            </div>
        </section>
    </div>
    <!-- /testimonial -->

    <!-- tour-list -->
    <section class="bg-palm py-4" style="background-position: center">
        <div class="container">
            <div class="row pt-4">

                @foreach ($tours as $tour)
                @php
                    $cheapItinerary = $tour->cheapestItinerary();
                @endphp
                @continue(!$cheapItinerary)

                <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                    <a href="{{ route('destinos.tour', [
                        'country' => $tour->category->parentCategory->slug ?? 'sin-pais',
                        'province' => $tour->category->slug ?? 'sin-provincia',
                        'tour' => $tour->slug,
                    ]) }}" class="text-decoration-none">
                        <div class="card shadow zoom">
                            <div class="card-body">
                                <img loading="lazy" src="{{ \App\Support\CardImage::card($tour->mainImage?->path ?? 'images/image_12.jpg') }}" alt="Imagen del {{$tour->name}}" title="{{$tour->name}}" class="img-aspect-4-3 card-img img-fluid">
                            </div>
                            <div class="card-footer">
                                <h2 class="h5 card-title fw-normal" title="{{$tour->name}}">{{$tour->name}}</h2>

                                <ul class="tour-info">
                                    <li title="{{ $tour->starsLabel() }}">
                                        @if ($tour->stars() > 0)
                                            <span class="star-{{ $tour->stars() }} fs-6" role="img" aria-label="{{ $tour->starsLabel() }}"></span>
                                        @else
                                            <span class="text-muted small">Sin clasificar</span>
                                        @endif
                                    </li>
                                    <li class="text-muted" title="Destino: {{$tour->category}} - {{$tour->category?->parentCategory}}">
                                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i><small>{{$tour->category}}</small>
                                    </li>
                                    <li title="Precio por persona">
                                        <i class="bi bi-tag-fill" aria-hidden="true"></i>Desde <span class="price" title="Precio desde {{ $cheapItinerary->fullPrice() }}&euro;">{{ $cheapItinerary->fullPrice() }}&euro;</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </a>
                </div>

                @endforeach

            </div>
        </div>
    </section>
    <!-- /tour-list -->

    <!-- blog-excursions-rrss -->
    <div class="top-shadow">
        <section class="container py-4">
            <div class="row mb-4 ">

                <div class="col-md-3 mb-4">
                    <a href="{{ route('blogs') }}" class="text-decoration-none" title="Ver Todos Los Blogs">
                        <h2 class="h4 border-bottom mb-4 fw-normal">Blog de Viajes</h2>
                    </a>
                    @if ($blog)
                        <div class="card">
                            <img loading="lazy" src="{{ \App\Support\CardImage::card($blog->mainImage()?->path ?? 'images/image_15.jpg') }}" class="img-aspect-4-3 card-img img-fluid" alt="{{ $blog->mainImageAlt() }}">
                            <div class="card-body">
                                <h3 class="h5 card-title fw-normal">{{ $blog->name }}</h3>
                                <p class="card-text">{!! $blog->excerptHtml(140) !!}</p>
                            </div>
                            <div class="card-footer">
                                <a class="btn btn-primary stretched-link" href="{{ route('blogs.show', $blog->slug) }}">Saber más</a>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <a href="excursiones" class="text-decoration-none" title="Ver Todos Las Excursiones">
                        <h2 class="h4 border-bottom mb-4 fw-normal">Excursiones</h2>
                    </a>
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-4 mb-3">
                            <div class="card shadow zoom-out">
                                <img loading="lazy" src="{{ \App\Support\CardImage::card('images/image_16.jpg') }}"
                                    class="img-aspect-4-3 card-img mb-2 img-fluid" alt="Excursiones">
                                <div class="card-body">

                                    <h3 class="h6 card-subtitle mb-2 text-muted fw-normal">Excusrsion al Páramo</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-4 mb-3">
                            <div class="card shadow  zoom-out">
                                    <img loading="lazy" src="{{ \App\Support\CardImage::card('images/image_17.jpg') }}"
                                        class="img-aspect-4-3 card-img mb-2 img-fluid" alt="Excursiones">
                                <div class="card-body">

                                    <h3 class="h6 card-subtitle mb-2 text-muted fw-normal">Galopando por el Caribe</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-4 mb-3">
                            <div class="card shadow  zoom-out">
                                <img loading="lazy" src="{{ \App\Support\CardImage::card('images/image_14.jpg') }}"
                                    class="img-aspect-4-3 card-img mb-2 img-fluid" alt="Tocando el Cielo">
                                <div class="card-body">

                                    <h3 class="h6 card-subtitle mb-2 text-muted fw-normal">Tocando el Cielo</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-4 mb-3">
                            <div class="card shadow zoom-out">
                                <img loading="lazy" src="{{ \App\Support\CardImage::card('images/image_9.jpg') }}"
                                    class="img-aspect-4-3 card-img mb-2 img-fluid" alt="Excursion al Páramo">
                                <div class="card-body">

                                    <h3 class="h6 card-subtitle mb-2 text-muted fw-normal">Excursion al Páramo</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-4 mb-3">
                            <div class="card shadow zoom-out">
                                <img loading="lazy" src="{{ \App\Support\CardImage::card('images/image_10.jpg') }}"
                                    class="img-aspect-4-3 card-img mb-2 img-fluid" alt="Galopando por el Caribe">
                                <div class="card-body">

                                    <h3 class="h6 card-subtitle mb-2 text-muted fw-normal">Galopando por el Caribe</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6 col-lg-4 mb-3">
                            <a href="#" class="text-decoration-none">
                            <div class="card shadow zoom-out">
                                <img loading="lazy" src="{{ \App\Support\CardImage::card('images/image_11.jpg') }}"
                                    class="img-aspect-4-3 card-img mb-2 img-fluid" alt="Tocando el Cielo">
                                <div class="card-body">

                                    <h3 class="h6 card-subtitle mb-2 text-muted fw-normal">Tocando el Cielo</h3>
                                </div>
                            </div>
                            </a>
                        </div>

                    </div>

                </div>

                <div class="col-md-3 mb-4">
                    <h2 class="h4 border-bottom mb-4 fw-normal">Twitter o Instagram</h2>

                    <!-- <iframe src="https://www.instagram.com/p/C3FgE1Hti0o/"></iframe> -->

                    <div id="tweets">
                        <div class="twitter-timeline twitter-timeline-rendered"
                            style="display: flex; width: 520; max-width: 100%; margin-top: 0px; margin-bottom: 0px;">
                            <!-- <iframe id="twitter-widget-0" scrolling="no" frameborder="0" allowtransparency="true"
                                allowfullscreen="true" class=""
                                style="position: static; visibility: visible; width: 251px; height: 366px; display: block; flex-grow: 1;"
                                title="Twitter Timeline"
                                src="https://syndication.twitter.com/srv/timeline-profile/screen-name/CaribeToures?dnt=false&amp;embedId=twitter-widget-0&amp;features=eyJ0ZndfdGltZWxpbmVfbGlzdCI6eyJidWNrZXQiOltdLCJ2ZXJzaW9uIjpudWxsfSwidGZ3X2ZvbGxvd2VyX2NvdW50X3N1bnNldCI6eyJidWNrZXQiOnRydWUsInZlcnNpb24iOm51bGx9LCJ0ZndfdHdlZXRfZWRpdF9iYWNrZW5kIjp7ImJ1Y2tldCI6Im9uIiwidmVyc2lvbiI6bnVsbH0sInRmd19yZWZzcmNfc2Vzc2lvbiI6eyJidWNrZXQiOiJvbiIsInZlcnNpb24iOm51bGx9LCJ0ZndfZm9zbnJfc29mdF9pbnRlcnZlbnRpb25zX2VuYWJsZWQiOnsiYnVja2V0Ijoib24iLCJ2ZXJzaW9uIjpudWxsfSwidGZ3X21peGVkX21lZGlhXzE1ODk3Ijp7ImJ1Y2tldCI6InRyZWF0bWVudCIsInZlcnNpb24iOm51bGx9LCJ0ZndfZXhwZXJpbWVudHNfY29va2llX2V4cGlyYXRpb24iOnsiYnVja2V0IjoxMjA5NjAwLCJ2ZXJzaW9uIjpudWxsfSwidGZ3X3Nob3dfYmlyZHdhdGNoX3Bpdm90c19lbmFibGVkIjp7ImJ1Y2tldCI6Im9uIiwidmVyc2lvbiI6bnVsbH0sInRmd19kdXBsaWNhdGVfc2NyaWJlc190b19zZXR0aW5ncyI6eyJidWNrZXQiOiJvbiIsInZlcnNpb24iOm51bGx9LCJ0ZndfdXNlX3Byb2ZpbGVfaW1hZ2Vfc2hhcGVfZW5hYmxlZCI6eyJidWNrZXQiOiJvbiIsInZlcnNpb24iOm51bGx9LCJ0ZndfdmlkZW9faGxzX2R5bmFtaWNfbWFuaWZlc3RzXzE1MDgyIjp7ImJ1Y2tldCI6InRydWVfYml0cmF0ZSIsInZlcnNpb24iOm51bGx9LCJ0ZndfbGVnYWN5X3RpbWVsaW5lX3N1bnNldCI6eyJidWNrZXQiOnRydWUsInZlcnNpb24iOm51bGx9LCJ0ZndfdHdlZXRfZWRpdF9mcm9udGVuZCI6eyJidWNrZXQiOiJvbiIsInZlcnNpb24iOm51bGx9fQ%3D%3D&amp;frame=false&amp;hideBorder=false&amp;hideFooter=false&amp;hideHeader=false&amp;hideScrollBar=false&amp;lang=es&amp;maxHeight=600px&amp;origin=http%3A%2F%2Fwww.caribetour.es%2F&amp;sessionId=c018a7125566c636592cdd3992665666388b35f2&amp;showHeader=true&amp;showReplies=false&amp;transparent=false&amp;widgetsVersion=2615f7e52b7e0%3A1702314776716"></iframe> -->
                        </div>
                    </div>

                </div>

            </div>
        </section>
    </div>
    <!-- /blog-excursions-rrss -->

@endsection