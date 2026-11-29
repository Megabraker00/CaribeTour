@extends('front_template')

@section('title', 'Legal')
@section('description', 'Condiciones de uso, aviso legal, política de privacidad y uso de cookies de CaribeTour.')

@section('content')
    <section class="container my-4">
        <h1 class="mb-4">Legal</h1>

        @forelse ($documents as $document)
            <article class="mb-4">
                <h2 class="h4">
                    <a href="{{ route('legal.show', $document) }}">{{ $document->name }}</a>
                </h2>
                <p class="mb-0">{!! $document->excerptHtml(280) !!}</p>
            </article>
        @empty
            <p>No hay documentos publicados.</p>
        @endforelse
    </section>
@endsection
