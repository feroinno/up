@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Возврат экземпляров</h1>

    <form id="returnForm" method="POST" action="{{ route('accounting.returnBooks') }}">
        @csrf
        <div class="form-group">
            <label>Выберите книги для возврата:</label>
            <div style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; padding: 1rem;">
                @foreach($activeIssuances as $issuance)
                <div class="checkbox-label" style="margin-bottom: 0.5rem;">
                    <input type="checkbox" name="action_ids[]" value="{{ $issuance->id }}">
                    {{ $issuance->book->fullname }} - {{ $issuance->reader->full_name }}
                    (выдано: {{ $issuance->get_date->format('d.m.Y') }}, дней: {{ $issuance->days_issued }})
                </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-success">Вернуть выбранные книги</button>
    </form>
</div>
@endsection
