@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Группы</h1>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
            </tr>
        </thead>
        <tbody>
            @foreach($groups as $group)
            <tr>
                <td>{{ $group->id }}</td>
                <td>{{ $group->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
