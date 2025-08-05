<form method="POST" action="{{ $ticket->exists ? route('tickets.update', $ticket) : route('tickets.store') }}">
    @csrf
    @if($ticket->exists) @method('PUT') @endif

    <div class="mb-3">
        <label>Оборудование</label>
        <input type="text" class="form-control" name="equipment" value="{{ old('equipment', $ticket->equipment) }}" required>
    </div>
    
    <div class="mb-3">
        <label>Тип неисправности</label>
        <input type="text" class="form-control" name="fault_type" value="{{ old('fault_type', $ticket->fault_type) }}" required>
    </div>
    
    <div class="mb-3">
        <label>Описание проблемы</label>
        <textarea class="form-control" name="problem_description" required>{{ old('problem_description', $ticket->problem_description) }}</textarea>
    </div>
    
    <div class="mb-3">
        <label>Клиент</label>
        <input type="text" class="form-control" name="client" value="{{ old('client', $ticket->client) }}" required>
    </div>
    
    <div class="mb-3">
        <label>Ответственный</label>
        <select class="form-select" name="responsible_user_id">
            <option value="">Не назначен</option>
            @foreach($technicians as $tech)
            <option value="{{ $tech->id }}" @selected(old('responsible_user_id', $ticket->responsible_user_id) == $tech->id)>
                {{ $tech->name }}
            </option>
            @endforeach
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>