@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Регистрация на портале «Конференции.РФ»</div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Логин (латиница и цифры, от 6 символов)</label>
                        <input type="text" name="login" class="form-control" value="{{ old('login') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль (от 8 символов)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ФИО</label>
                        <input type="text" name="fio" class="form-control" value="{{ old('fio') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Контактный номер телефона</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+7 (999) 000-00-00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Зарегистрироваться</button>
                </form>

                <div class="mt-3 text-center">
                    <a href="{{ route('login') }}">Уже зарегистрированы? Вход</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
