@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Бронирование помещения для конференции</div>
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

                <form method="POST" action="{{ route('apply.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Помещение</label>
                        <select name="room_id" class="form-select" required>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->title }} — {{ $room->description }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Предпочтительная дата и время начала конференции</label>
                        <input type="datetime-local" name="start_time" class="form-control" value="{{ date('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Способ оплаты</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Банковская карта онлайн">Банковская карта онлайн</option>
                            <option value="Безналичный расчет по счету">Безналичный расчет по счету</option>
                            <option value="Система быстрых платежей (СБП)">Система быстрых платежей (СБП)</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Отправить заявку</button>
                        <a href="{{ route('cabinet') }}" class="btn btn-outline-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
