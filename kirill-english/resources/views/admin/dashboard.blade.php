<div class="row">
@foreach([['Уроки',$lessons,'lessons','aqua','fa-book'],['Отзывы на модерации',$reviews,'reviews','yellow','fa-comments'],['Новые заявки',$applications,'applications','green','fa-envelope']] as $item)
    <div class="col-md-4">
        <div class="small-box bg-{{ $item[3] }}">
            <div class="inner"><h3>{{ $item[1] }}</h3><p>{{ $item[0] }}</p></div>
            <div class="icon"><i class="fa {{ $item[4] }}"></i></div>
            <a class="small-box-footer" href="{{ admin_url($item[2]) }}">Открыть <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>
@endforeach
</div>
<div class="box">
    <div class="box-body">
        <a href="{{ admin_url('database') }}" class="btn btn-primary"><i class="fa fa-database"></i> База данных</a>
        <a href="/" class="btn btn-default" target="_blank" rel="noopener" data-pjax="0">Открыть портал</a>
    </div>
    <div class="box-footer">
        <b>Laravel {{ app()->version() }}</b> &nbsp; / &nbsp;
        Laravel UI {{ \Composer\InstalledVersions::getPrettyVersion('laravel/ui') }} &nbsp; / &nbsp;
        Laravel-admin {{ \Composer\InstalledVersions::getPrettyVersion('encore/laravel-admin') }} &nbsp; / &nbsp;
        PHP {{ PHP_VERSION }} &nbsp; / &nbsp; {{ strtoupper(\Illuminate\Support\Facades\DB::connection()->getDriverName()) }}
    </div>
</div>
