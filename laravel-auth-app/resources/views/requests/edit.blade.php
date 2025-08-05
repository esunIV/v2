
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Редактировать заявку №' . $requestItem->request_number) }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                {{-- Уведомление об ошибках --}}
                @if ($errors->any())
                    <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('requests.update', $requestItem->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium">Описание</label>
                        <textarea name="description" class="w-full border rounded px-2 py-1" required>{{ old('description', $requestItem->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Статус</label>
                        <select name="status" class="w-full border rounded px-2 py-1">
                            <option value="в ожидании" {{ $requestItem->status === 'в ожидании' ? 'selected' : '' }}>в ожидании</option>
                            <option value="в работе" {{ $requestItem->status === 'в работе' ? 'selected' : '' }}>в работе</option>
                            <option value="выполнено" {{ $requestItem->status === 'выполнено' ? 'selected' : '' }}>выполнено</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Ответственный</label>
                        <select name="assigned_to" class="w-full border rounded px-2 py-1">
                            <option value="">-- Не назначен --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ $requestItem->assigned_to == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:underline">Назад</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                            Сохранить изменения
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
