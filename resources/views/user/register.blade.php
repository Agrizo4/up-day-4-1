@extends('welcome')
@section('title', 'Регистрация')
@section('content')
    <div class="row">
        <div class="col"></div>
        <div class="col">
            <form method="POST" class="form-control">
                @csrf
                <h1>Регистрация</h1>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
                    @error('email')
                        <div class="is-invalid">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="FIO" class="form-label">ФИО</label>
                    <input type="text" class="form-control" id="FIO" name="FIO" aria-describedby="emailHelp">
                    @error('FIO')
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
                <div class="mb-3">
                    <label for="login" class="form-label">Логин</label>
                    <input type="text" class="form-control" id="login" name="login" aria-describedby="emailHelp">
                    @error('login')
                    <div class="is-invalid">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Номер телефона</label>
                    <input type="tel" class="form-control" id="phone" name="phone" aria-describedby="emailHelp" maxlength="11">
                    @error('phone')
                    <div class="is-invalid">{{$message}}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
            </form>
            <div>
                Есть аккаунт?
                <a href="{{route('login')}}">Войти</a>
            </div>
        </div>
        <div class="col"></div>
    </div>
@endsection
