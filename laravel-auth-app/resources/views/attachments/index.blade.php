@extends('layouts.app')

@section('title', 'Файлы')

@section('content')
    <h2>Прикреплённые файлы</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('attachments.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="mb-3">
            <label for="file" class="form-label">Выберите файл</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Загрузить</button>
    </form>

    <h4>Список файлов:</h4>
    <ul class="list-group">
        @forelse ($attachments as $attachment)
            <li class="list-group-item">
                <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank">
                    {{ $attachment->original_name }}
                </a>
                <small class="text-muted"> — {{ $attachment->created_at->diffForHumans() }}</small>
            </li>
        @empty
            <li class="list-group-item">Файлы не найдены</li>
        @endforelse
    </ul>
@endsection
