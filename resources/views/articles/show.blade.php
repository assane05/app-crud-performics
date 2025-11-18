@extends('layout')


@section('content')
    <h1>{{ $article->title }}</h1>
    <p>{{ $article->content }}</p>
    <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Modifier</a>
    <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline-block">
        @csrf @method('DELETE')
        <button class="btn btn-danger">Supprimer</button>
    </form>
    <br><br>
    <a href="{{ route('articles.index') }}">Retour</a>
@endsection
