@extends('layout')

@section('content')
<div class="row g-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h4 class="mb-1">{{ $user->fio }}</h4>
                    <div class="text-muted small">Логин: {{ $user->login }} | Телефон: {{ $user->phone }} | E-mail: {{ $user->email }}</div>
                </div>
                <a href="{{ route('apply') }}" class="btn btn-primary">Оформить новую заявку</a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">История моих заявок на бронирование</div>
            <div class="card-body">
                @if($applications->isEmpty())
                    <p class="text-muted mb-0">У вас пока нет оформленных заявок.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>№</th>
                                    <th>Помещение</th>
                                    <th>Дата и время начала</th>
                                    <th>Способ оплаты</th>
                                    <th>Статус</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $app)
                                    <tr>
                                        <td>{{ $app->id }}</td>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-bold">Оставить отзыв</div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('reviews.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Заявка (необязательно)</label>
                        <select name="application_id" class="form-select">
                            <option value="">Общий отзыв о портале</option>
                            @foreach($applications as $app)
                                <option value="{{ $app->id }}">Заявка №{{ $app->id }} — {{ $app->room->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Текст отзыва</label>
                        <textarea name="content" rows="3" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Отправить отзыв</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Мои отзывы</div>
            <div class="card-body">
                @if($reviews->isEmpty())
                    <p class="text-muted small mb-0">Вы еще не оставляли отзывов.</p>
                @else
                    @foreach($reviews as $rev)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="small text-muted">
                                {{ $rev->created_at->format('d.m.Y H:i') }}
                                @if($rev->application)
                                    ({{ $rev->application->room->title }})
                                @endif
                            </div>
                            <div>{{ $rev->content }}</div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
