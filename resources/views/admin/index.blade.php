@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Панель администратора — Все заявки на бронирование</div>
    <div class="card-body">
        @if($applications->isEmpty())
            <p class="text-muted mb-0">Заявок пока нет.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>№</th>
                            <th>Заявитель (ФИО)</th>
                            <th>Контакты</th>
                            <th>Помещение</th>
                            <th>Начало мероприятия</th>
                            <th>Оплата</th>
                            <th>Текущий статус</th>
                            <th>Изменить статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                            <tr>
                                <td>{{ $app->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $app->user->fio }}</div>
                                    <div class="small text-muted">Логин: {{ $app->user->login }}</div>
                                </td>
                                <td>
                                    <div>{{ $app->user->phone }}</div>
                                    <div class="small text-muted">{{ $app->user->email }}</div>
                                </td>
                                <td>{{ $app->room->title }}</td>
                                <td>{{ \Carbon\Carbon::parse($app->start_time)->format('d.m.Y H:i') }}</td>
                                <td>{{ $app->payment_method }}</td>
                                <td>
                                    @if($app->status === 'Новая')
                                        <span class="badge bg-secondary">Новая</span>
                                    @elseif($app->status === 'Мероприятие назначено')
                                        <span class="badge bg-warning text-dark">Мероприятие назначено</span>
                                    @else
                                        <span class="badge bg-success">Мероприятие завершено</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.status', $app->id) }}" class="d-flex gap-2 m-0">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="Новая" {{ $app->status === 'Новая' ? 'selected' : '' }}>Новая</option>
                                            <option value="Мероприятие назначено" {{ $app->status === 'Мероприятие назначено' ? 'selected' : '' }}>Мероприятие назначено</option>
                                            <option value="Мероприятие завершено" {{ $app->status === 'Мероприятие завершено' ? 'selected' : '' }}>Мероприятие завершено</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
