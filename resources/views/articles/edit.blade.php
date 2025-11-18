@extends('layout')


@section('content')
    <h1>Modifier l'article</h1>


    <form method="POST" action="{{ route('articles.update', $article) }}">
        @csrf
        @method('PUT')


        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}">
        </div>


        <div class="mb-3">
            <label for="content" class="form-label">Contenu</label>
            <textarea name="content" class="form-control" rows="5">{{ old('content', $article->content) }}</textarea>
        </div>


        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection
