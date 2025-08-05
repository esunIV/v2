@extends('layouts.app')

@section('content')
<h1>Статистика</h1>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Выполнено заявок</h5>
                <p class="display-4">{{ $completed }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Среднее время выполнения</h5>
                <p class="display-4">{{ $avgTime }} ч</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title text-center">Типы неисправностей</h5>
                <ul class="list-group">
                    @foreach($faultTypes as $type => $count)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $type }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $count }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection