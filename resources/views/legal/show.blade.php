@extends('front_template')

@section('title', $document->name)
@section('description', $document->excerpt(160))

@section('content')
    <section class="container my-4">
        <article>
            <h1 class="mb-4">{{ $document->name }}</h1>
            {!! $document->content !!}
        </article>
    </section>
@endsection
