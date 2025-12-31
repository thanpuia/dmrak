@extends('layouts.app')

@section('content')
    <a href="{{ route('books.create') }}">➕ Add Book</a>

    <ul>
        @forelse($books as $book)
            <li>
                <strong>{{ $book->title }}</strong>

                <a href="{{ route('books.show', $book) }}">View</a>
                <a href="{{ route('books.edit', $book) }}">Edit</a>

                <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @empty
            <li>No books found.</li>
        @endforelse
    </ul>
@endsection
