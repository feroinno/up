@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Издательства</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
            </tr>
        </thead>
        <tbody>
            @foreach($publishings as $publishing)
            <tr>
                <td>{{ $publishing->id }}</td>
                <td>{{ $publishing->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
