@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Типы экземпляров</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
            </tr>
        </thead>
        <tbody>
            @foreach($types as $type)
            <tr>
                <td>{{ $type->id }}</td>
                <td>{{ $type->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
