@extends('front_template')

@section('title', $post->name)
@section('description', $post->excerpt(160))
@php
    $postImageUrl = \App\Support\StructuredData::blogImageUrl($post);
@endphp
@section('og_image', $postImageUrl ?? asset('images/og-default.jpg'))

@push('jsonld')
    <x-json-ld :data="\App\Support\StructuredData::article($post)" />
@endpush


@section('content')
    <section class="container my-4">

        <div class="row">

            <div class="col-md-8">

                <article>
                    <img src="{{ \App\Support\CardImage::hero($post->mainImage()?->path ?? 'images/i-love-bootstrap2.png') }}" class="img-thumbnail mb-4" alt="{{ $post->mainImageAlt() }}" width="822">
                    <h1 class="h2">{{ $post->name }}</h1>
                    <hr>
                    {!! $post->content !!}

                    @if ($post->created_at)
                        <p>
                            <strong>Publicado:</strong>
                            <time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format('d-m-Y') }}</time>
                        </p>
                    @endif
                            
                    @include('components.blog-author', ['blog' => $post])

                    <div title="Etiquetas" class="mb-4">
                        <span class="badge bg-primary">Primary</span>
                        <span class="badge bg-secondary">Secondary</span>
                        <span class="badge bg-success">Success</span>
                        <span class="badge bg-danger">Danger</span>
                        <span class="badge bg-warning text-dark">Warning</span>
                        <span class="badge bg-info text-dark">Info</span>
                        <span class="badge bg-dark">Dark</span>
                    </div>
                    
                </article>


                <div id="rrss text-center" class="fs-4">
                    <h5>Compartir en:</h5>
                    <i class="bi bi-facebook" style="color: rgb(6, 82, 223);" title="Facebook" aria-hidden="true"></i>
                    <i class="bi bi-instagram" style="color: rgb(233, 62, 147);" title="Instagram" aria-hidden="true"></i>
                    <i class="bi bi-linkedin" style="color: #0a66c2;" title="Linkedin" aria-hidden="true"></i>
                    <i class="bi bi-twitter" style="color: #45a3fe;" title="Twitter" aria-hidden="true"></i>
                    <i class="bi bi-twitter-x" style="color: black;" title="X" aria-hidden="true"></i>
                    <i class="bi bi-telegram" style="color: #45a3fe;" title="Telegram" aria-hidden="true"></i>
                    <i class="bi bi-whatsapp" style="color: rgb(50, 126, 50);" title="Whatsapp" aria-hidden="true"></i>
                    <i class="bi bi-envelope-at-fill text-secondary"  title="Enviar por email" aria-hidden="true"></i>
                    <i class="bi bi-share-fill" title="Copiar enlace" aria-hidden="true"></i>

                </div>

                <hr>

                
                <form method="post" class="mb-4">
                    <fieldset>
                        <legend>Deja tu comentario</legend>
                        <div class="row">

                            <div class="mb-3 col">
                                
                                <label class="form-label"><strong>Email</strong></label>
                                <input class="form-control" type="email" name="email" placeholder="Email" required>
                            </div>
                            <div class="mb-3 col">
                                
                                <label class="form-label"><strong>Nick Name</strong></label>
                                <input class="form-control" name="nick-name" placeholder="Nick Name" required>
                            </div>
                        </div>
                        <div class="mb-3">

                            <label class="form-label"><strong>Comentario</strong></label>
                            <textarea rows="7" class="form-control" name="comentario" placeholder="Tu Comentario"></textarea>
                        </div>

                    </fieldset>
                    <input type="submit" class="btn btn-primary" value="Comentar">
                </form>

                <h4>
                    <i class="bi bi-chat-right-text-fill" aria-hidden="true"></i> Comentarios 
                    <span class="badge rounded-pill bg-secondary ms-2">75</span>
                </h4>
                <hr>

                <div id="comentarios">
                    <div class="card mb-4">
                        <div class="card-body">

                            <h5 class="card-title">
                                Megrabraker 
                            </h5>
                            <p class="card-text">
                                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Possimus eaque unde molestias culpa? Tempore excepturi odio adipisci dicta molestias explicabo, debitis eveniet reprehenderit nulla nemo inventore quae sequi. Ipsum, voluptates!
                            </p>
                            <div>
                                <i class="bi bi-hand-thumbs-up-fill" title="Me Gusta" aria-hidden="true"></i>
                                <i class="bi bi-hand-thumbs-down-fill" title="No me gusta" aria-hidden="true"></i>
                                <time datetime="19-09-2024">19-09-2024</time>
                            </div>

                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">

                            <h5 class="card-title">
                                Megrabraker 
                            </h5>
                            <p class="card-text">
                                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Possimus eaque unde molestias culpa? Tempore excepturi odio adipisci dicta molestias explicabo, debitis eveniet reprehenderit nulla nemo inventore quae sequi. Ipsum, voluptates!
                            </p>
                            <div>
                                <i class="bi bi-hand-thumbs-up-fill" aria-hidden="true"></i>
                                <i class="bi bi-hand-thumbs-down-fill" aria-hidden="true"></i>
                                <time datetime="19-09-2024">19-09-2024</time>
                            </div>

                        </div>
                    </div>

                </div>


            </div>

            <!-- post populares, port relacionados, galería, publicidad -->
            <div class="col-md-4">
                @include('components.promo')
            </div>
        </div>


    </section>
@endsection