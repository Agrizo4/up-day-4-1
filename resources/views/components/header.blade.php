@php use Illuminate\Support\Facades\Auth; @endphp
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{route('home')}}">Учусь.РФ</a>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @if(!Auth::user())
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="{{route('register')}}">Зарегистрироваться</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('login')}}">Войти</a>
                    </li>
                @endif
                    @if(Auth::user())
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('courses')}}">Записаться на курс</a>
                        </li>
                    @endif

            </ul>
            <div>
                @if(Auth::user())
                    <div class="d-flex">
                        @if(Auth::user()->is_admin)
                            <a href="{{route('admin')}}" class="btn btn-success">Админка</a>
                        @endif
                        <a href="{{route('profile')}}" class="btn btn-secondary">Профиль</a>
                        <form action="{{route('logout')}}">
                            @csrf
                            <button class="btn btn-danger">Выйти</button>
                        </form>
                    </div>

                @endif
            </div>
        </div>
    </div>
</nav>
