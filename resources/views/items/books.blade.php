@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Экземпляры</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Автор</th>
                <th>Издательство</th>
                <th>Тип</th>
                <th>Год</th>
                <th>Доступно</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>{{ $book->fullname }}</td>
                <td>{{ $book->author->full_name }}</td>
                <td>{{ $book->publishing->name }}</td>
                <td>{{ $book->type->name }}</td>
                <td>{{ $book->year_of_publish }}</td>
                <td>{{ $book->available_count }}/{{ $book->count_of_items }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
