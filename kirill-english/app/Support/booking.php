<?php
namespace App\Support;


const GOALS = ['conversation', 'school', 'exam'];
const LEVELS = ['unknown', 'beginner', 'intermediate', 'advanced'];

function validateApplication(object $input): array
{
    $values = [];
    foreach (['name', 'email', 'goal', 'level', 'comment', 'requestKey'] as $field) {
        $raw = $input->$field ?? '';
        $values[$field] = is_string($raw) ? trim($raw) : '';
    }

    $errors = [];
    if (mb_strlen($values['name'], 'UTF-8') < 2 ||
        mb_strlen($values['name'], 'UTF-8') > 80 ||
        !preg_match("~^\p{L}[\p{L}\p{M} .’'-]*$~uD", $values['name'])) {
        $errors['name'] = 'Введите имя из 2–80 символов. Начните с буквы.';
    }
    if (strlen($values['email']) > 120 ||
        !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите адрес в формате name@example.com.';
    }
    if (!in_array($values['goal'], GOALS, true)) {
        $errors['goal'] = 'Выберите цель занятий из списка.';
    }
    if (!in_array($values['level'], LEVELS, true)) {
        $errors['level'] = 'Выберите уровень или «Пока не знаю».';
    }
    $comment = $input->comment ?? '';
    if (!is_string($comment) || mb_strlen($values['comment'], 'UTF-8') > 500 ||
        preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $comment)) {
        $errors['comment'] = 'Введите текст комментария длиной до 500 символов.';
    }
    if (($input->consent ?? false) !== true) {
        $errors['consent'] = 'Подтвердите разрешение на сохранение данных.';
    }
    if (!preg_match('/\A[a-f0-9]{32}\z/', $values['requestKey'])) {
        $errors['requestKey'] = 'Некорректный номер отправки.';
    }

    return [$values, $errors];
}
