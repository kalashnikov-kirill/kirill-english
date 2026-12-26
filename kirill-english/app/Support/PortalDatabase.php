<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PortalDatabase
{
    // Имена таблиц и видимые колонки задаются кодом. Пользователь не вводит SQL.
    private const TABLES = [
        'lessons' => ['Уроки', ['id', 'title', 'level', 'published']],
        'reviews' => ['Отзывы', ['id', 'lesson_id', 'user_id', 'rating', 'status']],
        'applications' => ['Заявки', ['id', 'goal', 'level', 'status']],
        'users' => ['Ученики', ['id', 'created_at']],
    ];

    public function snapshot(): array
    {
        $db = DB::connection();
        $tables = [];
        foreach (self::TABLES as $name => [$label, $columns]) {
            $tables[$name] = [
                'label' => $label,
                'count' => DB::table($name)->count(),
                'fields' => Schema::getColumnListing($name),
                'columns' => $columns,
                'rows' => DB::table($name)->select($columns)->orderByDesc('id')->limit(5)->get(),
            ];
        }
        return [
            'driver' => $db->getDriverName(),
            'database' => $db->getDatabaseName(),
            'tables' => $tables,
        ];
    }
}
