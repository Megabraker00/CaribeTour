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

                
                <div id="comentarios">
                    <h2 class="h4">
                        <i class="bi bi-chat-right-text-fill" aria-hidden="true"></i> Comentarios
                        <span class="badge rounded-pill bg-secondary ms-2">{{ $post->comments->count() }}</span>
                    </h2>
                    <hr>

                    @if (session('success'))
                        <div class="alert alert-success" role="status">{{ session('success') }}</div>
                    @endif

                    <form method="post" action="{{ route('blogs.comments.store', $post->slug) }}" class="mb-4">
                        @csrf
                        @include('partials.form-trap')
                        <fieldset>
                            <legend>Deja tu comentario</legend>
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="comment-name" class="form-label"><strong>Nombre</strong></label>
                                    <input id="comment-name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" maxlength="100" required @error('name') aria-invalid="true" aria-describedby="comment-name-error" @enderror>
                                    @error('name')
                                        <div id="comment-name-error" class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="comment-email" class="form-label"><strong>Correo electrónico</strong></label>
                                    <input id="comment-email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" maxlength="100" required @error('email') aria-invalid="true" aria-describedby="comment-email-error" @enderror>
                                    @error('email')
                                        <div id="comment-email-error" class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="comment-body" class="form-label"><strong>Comentario</strong></label>
                                <textarea id="comment-body" rows="7" class="form-control @error('comment') is-invalid @enderror" name="comment" maxlength="2000" required @error('comment') aria-invalid="true" aria-describedby="comment-body-error" @enderror>{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div id="comment-body-error" class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </fieldset>
                        <button type="submit" class="btn btn-primary">Comentar</button>
                    </form>

                    @forelse ($post->comments as $comment)
                        <article class="card mb-4">
                            <div class="card-body">
                                <h3 class="h5 card-title">{{ $comment->name }}</h3>
                                <p class="card-text">{!! nl2br(e($comment->comment)) !!}</p>
                                @if ($comment->created_at)
                                    <time datetime="{{ $comment->created_at->toDateString() }}">{{ $comment->created_at->format('d-m-Y') }}</time>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p>Todavía no hay comentarios.</p>
                    @endforelse
                </div>


            </div>

            <!-- post populares, port relacionados, galería, publicidad -->
            <div class="col-md-4">
                @include('components.promo')
            </div>
        </div>


    </section>
@endsection