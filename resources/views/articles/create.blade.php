@extends('layout')


@section('content')
    <h1>Créer un article</h1>
    <form method="POST" action="{{ route('articles.store') }}">
        @csrf
        <input type="text" name="title" class="form-control mb-2" placeholder="Titre">
        <textarea name="content" class="form-control mb-2" placeholder="Contenu"></textarea>
        <button class="btn btn-success">Publier</button>
    </form>
@endsection
