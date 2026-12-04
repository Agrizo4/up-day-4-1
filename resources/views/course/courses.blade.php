@extends('welcome')
@section('title', 'Запись на курс')
@section('content')
    <div class="row">
        <div class="col"></div>
        <div class="col">
            <form method="POST" action="{{route('courses.post')}}">
                @csrf
                <div class="mb-3">
                    <label for="courseSelect" class="form-label">Выберите навправление</label>
                    <select id="courseSelect" class="form-select" name="course_id">
                        @foreach($courses as $course)
                            <option value="{{$course->id}}">{{$course->title}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="payments" class="form-label">Выберите способ оплаты</label>
                    <select id="payments" class="form-select" name="payments">
                        <option value="Наличка">Наличка</option>
                        <option value="Безнал/перевод">Безнал/перевод</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="startDate" class="form-label">Выберите дату начала</label>
                    <input type="date" class="input-group form-control" name="date" id="startDate">
                </div>
                <button type="submit" class="btn btn-primary">Подать заявку</button>
            </form>

        </div>
        <div class="col"></div>
    </div>
@endsection
