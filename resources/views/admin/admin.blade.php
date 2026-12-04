@php use App\Models\Review; @endphp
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
                        <p class="card-text">Отзыв: {{$application->reviews->text ?? 'Пока нету отзыва'}}</p>
                        <form action="{{route('changeStatus')}}" method="POST">
                            @csrf
                            <label for="status">Изменить статус заявки</label>
                            <input type="hidden" name="application_id" value="{{$application->id}}">
                            <select name="status" class="form-select" id="status">
                                <option value="Новая">Новая</option>
                                <option value="Идет обучение">Идет обучение</option>
                                <option value="Обучение завершено">Обучение завершено</option>
                            </select>
                            <button class="btn btn-primary">Изменить</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="col"></div>
    </div>
@endsection
