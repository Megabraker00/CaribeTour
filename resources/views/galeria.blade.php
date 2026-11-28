@extends('front_template')
@section('title', 'Galería del Caribe')
@section('description', 'Fotos de destinos, hoteles y experiencias de viaje con CaribeTour.')

@section('content')
    <!-- container -->
    <section class="container my-4">

        <h1 class="mb-4">Galería del Caribe</h1>

        <div class="row">

            <div class="row g-3" id="galleryGrid">
                @foreach($images as $img)
                <div class="col-6 col-md-4 col-lg-3">
                    <a class="img-fluid" href="{{ asset($img->path) }}?250" data-toggle="lightbox"
                        data-gallery="gallery"
                        data-caption="{{ $img->name }}, Subida el {{ $img->created_at->format('d-m-Y') }}"
                        data-size="lg"
                        data-type="image">
                        <img src="{{ \App\Support\CardImage::card($img->path) }}"
                            class="img-fluid img-thumbnail rounded shadow-sm zoom"
                            alt="{{ filled($img->name) ? $img->name : 'Foto de la galería' }}"
                            loading="lazy"
                            decoding="async">
                    </a>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $images->links('pagination::bootstrap-5') }}
            </div>

        </div>



    </section>
    <!-- /container -->

    <!-- Lightbox JS https://trvswgnr.github.io/bs5-lightbox/#image-gallery -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bs5-lightbox@1.8.5/dist/index.bundle.min.js"></script>

@endsection