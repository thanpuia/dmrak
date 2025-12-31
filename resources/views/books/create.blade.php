@extends('layouts.app')

@section('content')
    <h2>Create Book</h2>

    <form method="POST" action="{{ route('books.store') }}">
        @csrf

        <label>Title</label><br>
        <input name="title" value="{{ old('title') }}"><br><br>

        <label>Body</label><br>
        <input name="body" value="{{ old('body') }}"><br><br>

        <button type="submit">Save</button>
    </form>
@endsection
