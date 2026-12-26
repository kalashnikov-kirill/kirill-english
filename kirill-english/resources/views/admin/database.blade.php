<div class="box box-primary">
    <div class="box-body">
        <p><strong>Подключение</strong> &nbsp; {{ strtoupper($driver) }} &nbsp; <code style="overflow-wrap:anywhere">{{ $database }}</code></p>
        <p>Показаны последние пять записей каждой таблицы. Контакты и пароли скрыты.</p>
        <p><code>reviews.user_id → users.id</code> &nbsp; <code>reviews.lesson_id → lessons.id</code></p>
        <a class="btn btn-primary" href="{{ admin_url('database') }}" data-pjax="0"><i class="fa fa-refresh"></i> Обновить данные</a>
    </div>
</div>
<div class="row">
@foreach ($tables as $name => $info)
    <div class="col-md-6">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">{{ $info['label'] }} &nbsp; <code>{{ $name }}</code></h3>
                <span class="pull-right">Всего записей &nbsp; <b>{{ $info['count'] }}</b></span>
            </div>
            <div class="box-body table-responsive">
                <table class="table table-striped table-condensed">
                    <thead><tr>@foreach ($info['columns'] as $column)<th>{{ $column }}</th>@endforeach</tr></thead>
                    <tbody>
                    @forelse ($info['rows'] as $row)
                        <tr>@foreach ($info['columns'] as $column)<td style="overflow-wrap:anywhere">{{ $row->$column }}</td>@endforeach</tr>
                    @empty
                        <tr><td colspan="{{ count($info['columns']) }}">Записей пока нет.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <details><summary style="cursor:pointer">Все поля таблицы</summary><p>{{ implode(', ', $info['fields']) }}</p></details>
            </div>
        </div>
    </div>
    @if($loop->iteration % 2 === 0)<div class="clearfix"></div>@endif
@endforeach
</div>
