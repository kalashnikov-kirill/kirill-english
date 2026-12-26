-- Выбрать kirill_english_portal в phpMyAdmin. Выполнить ПОСЛЕ php artisan migrate --seed.
-- Добавление учебных данных через phpMyAdmin (этап 6).
INSERT INTO lessons (title, level, summary, content, published, created_at, updated_at)
VALUES ('Вежливые просьбы на английском', 'A2',
        'Практика can, could и would.',
        'Could you help me, please? — Не могли бы вы мне помочь?\nWould you open the window, please? — Не могли бы вы открыть окно?\nЗадание: вежливо попросите стакан воды.\nОтвет: Could I have a glass of water, please?',
        1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
