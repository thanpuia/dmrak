@extends('layouts.app')

@section('content')
    <h2>{{ $book->title }}</h2>
    <p>Author: {{ $book->author }}</p>

    <a href="{{ route('books.index') }}">⬅ Back</a>
@endsection
