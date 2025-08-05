@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Список заявок</h1>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">Добавить заявку</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Номер</th>
            <th>Дата</th>
            <th>Оборудование</th>
            <th>Клиент</th>
            <th>Статус</th>
            <th>Ответственный</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tickets as $ticket)
        <tr>
            <td>{{ $ticket->number }}</td>
            <td>{{ $ticket->added_at->format('d.m.Y H:i') }}</td>
            <td>{{ $ticket->equipment }}</td>
            <td>{{ $ticket->client }}</td>
            <td>
                <span class="badge 
                    @if($ticket->status == 'waiting') bg-secondary
                    @elseif($ticket->status == 'in_progress') bg-warning
                    @elseif($ticket->status == 'completed') bg-success
                    @else bg-danger @endif">
                    {{ __('status.' . $ticket->status) }}
                </span>
            </td>
            <td>{{ $ticket->responsible?->name ?? 'Не назначен' }}</td>
            <td>
                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-outline-secondary">Изменить</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection