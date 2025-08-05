{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Панель управления') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Уведомления об успехе --}}
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ====== Форма создания заявки ====== --}}
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold mb-4">Создать заявку</h3>
                <form method="POST" action="{{ route('requests.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label>Номер заявки</label>
                        <input type="text" name="request_number" class="w-full border rounded px-2 py-1" required>
                    </div>

                    <div>
                        <label>Дата</label>
                        <input type="date" name="date" class="w-full border rounded px-2 py-1" required>
                    </div>

                    <div>
                        <label>Оборудование</label>
                        <input type="text" name="equipment" class="w-full border rounded px-2 py-1" required>
                    </div>

                    <div>
                        <label>Тип неисправности</label>
                        <input type="text" name="malfunction_type" class="w-full border rounded px-2 py-1" required>
                    </div>

                    <div>
                        <label>Описание</label>
                        <textarea name="description" class="w-full border rounded px-2 py-1" required></textarea>
                    </div>

                    <div>
                        <label>Клиент</label>
                        <input type="text" name="client" class="w-full border rounded px-2 py-1" required>
                    </div>

                    <div>
                        <label>Статус</label>
                        <select name="status" class="w-full border rounded px-2 py-1">
                            <option value="в ожидании">в ожидании</option>
                            <option value="в работе">в работе</option>
                            <option value="выполнено">выполнено</option>
                        </select>
                    </div>

                    <div>
                        <label>Ответственный</label>
                        <select name="assigned_to" class="w-full border rounded px-2 py-1">
                            <option value="">-- Не назначен --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Создать заявку</button>
                </form>
            </div>

            {{-- ====== Таблица заявок ====== --}}
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold mb-4">Список заявок</h3>

                <table class="w-full border-collapse table-auto">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2">Номер</th>
                            <th class="border px-4 py-2">Дата</th>
                            <th class="border px-4 py-2">Оборудование</th>
                            <th class="border px-4 py-2">Тип</th>
                            <th class="border px-4 py-2">Описание</th>
                            <th class="border px-4 py-2">Клиент</th>
                            <th class="border px-4 py-2">Статус</th>
                            <th class="border px-4 py-2">Ответственный</th>
                            <th class="border px-4 py-2">Действие</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $r)
                        <tr>
                            <td class="border px-4 py-2">{{ $r->request_number }}</td>
                            <td class="border px-4 py-2">{{ $r->date }}</td>
                            <td class="border px-4 py-2">{{ $r->equipment }}</td>
                            <td class="border px-4 py-2">{{ $r->malfunction_type }}</td>
                            <td class="border px-4 py-2">{{ $r->description }}</td>
                            <td class="border px-4 py-2">{{ $r->client }}</td>
                            <td class="border px-4 py-2">{{ $r->status }}</td>
                            <td class="border px-4 py-2">{{ $r->responsible?->name ?? '—' }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('requests.edit', $r) }}" class="text-blue-600 hover:underline">Редактировать</a>
                             
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">Заявок пока нет.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
