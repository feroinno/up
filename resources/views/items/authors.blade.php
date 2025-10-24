@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Авторы</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Фамилия</th>
                <th>Имя</th>
                <th>Отчество</th>
                <th>Полное имя</th>
            </tr>
        </thead>
        <tbody>
            @foreach($authors as $author)
            <tr>
                <td>{{ $author->id }}</td>
                <td>{{ $author->lastname }}</td>
                <td>{{ $author->firstname }}</td>
                <td>{{ $author->patronymic ?? '-' }}</td>
                <td>{{ $author->full_name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
