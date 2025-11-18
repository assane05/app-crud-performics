@extends('layout')


@section('content')
    <h1>Liste des articles</h1>
    <a href="{{ route('articles.create') }}" class="btn btn-primary mb-3">Créer un article</a>
    @foreach ($articles as $article)
        <div class="mb-3">
            <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
            <p>{{ Str::limit($article->content, 100) }}</p>
        </div>
    @endforeach
    {{ $articles->links() }}
@endsection
