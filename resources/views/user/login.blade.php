@extends('welcome')
@section('title', 'Авторизация')
@section('content')
    <div class="row">
        <div class="col"></div>
        <div class="col">
            <form method="POST" class="form-control">
                @csrf
                <h1>Авторизация</h1>
                <div class="mb-3">
                    <label for="login" class="form-label">Логин</label>
                    <input type="text" class="form-control" id="login" name="login" aria-describedby="emailHelp">
                    @error('login')
                    <div class="is-invalid">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Пароль</label>
                    <input type="password" class="form-control" id="password" name="password" aria-describedby="emailHelp">
                    @error('password')
                    <div class="is-invalid">{{$message}}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Войти</button>
            </form>
            <div>
                Еще не зарегистрированы?
                <a href="{{route('register')}}">Зарегистрироваться</a>
            </div>

        </div>
        <div class="col"></div>
    </div>
@endsection
