<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Заявка #{{ $ticket->number }}</h5>
        <form action="{{ route('tickets.status', $ticket) }}" method="POST">
            @csrf
            <select name="status" onchange="this.form.submit()">
                @foreach(['waiting', 'in_progress', 'completed', 'failed'] as $status)
                <option value="{{ $status }}" @selected($ticket->status == $status)>
                    {{ __('status.' . $status) }}
                </option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="card-body">
        <p><strong>Оборудование:</strong> {{ $ticket->equipment }}</p>
        <p><strong>Тип неисправности:</strong> {{ $ticket->fault_type }}</p>
        <p><strong>Описание:</strong> {{ $ticket->problem_description }}</p>
        <p><strong>Клиент:</strong> {{ $ticket->client }}</p>
        <p><strong>Ответственный:</strong> {{ $ticket->responsible?->name ?? 'Не назначен' }}</p>
        
        <hr>
        
        <h5>Комментарии</h5>
        @foreach($ticket->comments as $comment)
        <div class="card mb-2">
            <div class="card-body">
                <p>{{ $comment->content }}</p>
                <small class="text-muted">
                    {{ $comment->user->name }}, {{ $comment->created_at->format('d.m.Y H:i') }}
                </small>
            </div>
        </div>
        @endforeach
        
        <form method="POST" action="{{ route('comments.store', $ticket) }}">
            @csrf
            <textarea class="form-control mb-2" name="content" placeholder="Новый комментарий"></textarea>
            <button type="submit" class="btn btn-sm btn-primary">Добавить</button>
        </form>
    </div>
</div>