@extends('welcome')
@section('title', 'Личный кабинет')
@section('content')
    <div class="row">
        <div class="col"></div>
        <div class="col">
            @foreach($applications as $application)
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">Название: {{$application->course->title}}</h5>
                        <p class="card-text">Начало: {{$application->date}}</p>
                        <p class="card-text">Статус: {{$application->status}}</p>
                        <p class="card-text">Тип оплаты: {{$application->payments}}</p>
                        <p class="card-text">Отзыв: {{ $application->reviews?->text ?? 'Отзыва пока нет' }}</p>
                    @if($application->status === 'Обучение завершено')
                            <form action="{{route('reviewStore')}}" method="POST">
                                @csrf
                                <textarea class="form-control" name="text"></textarea>
                                <input type="hidden" name="application_id" value="{{$application->id}}">
                                <button class="btn btn-primary">Оставить отзыв</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
        <div class="col"></div>
    </div>
@endsection
