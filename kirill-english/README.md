# Kirill English

Образовательный портал английского языка. Практическое задание по дисциплине «Программирование для интернет», вариант 5. Калашников Кирилл Максимович, ПРИ-О-23/1.

Посетитель читает материалы и записывается на занятие. Зарегистрированный ученик оставляет оценку и комментарий. Преподаватель управляет уроками, принимает или отклоняет отзывы, обрабатывает заявки. Новая оценка участвует в среднем балле после одобрения.

## Локальный запуск из исходников

Нужны PHP 8.2 или новее с расширениями mbstring, fileinfo, openssl, PDO, pdo_sqlite, XML и DOM, а также Composer 2. Для команд db:show и db:table установите intl. Для установки пакетов из сети пригодятся curl и zip. Откройте в терминале папку, где лежат artisan и composer.json. Выполните по очереди:

~~~powershell
php tools/init.php
composer install --no-dev --prefer-dist
php artisan migrate --seed
php artisan portal:admin
php tools/check.php
php -S 127.0.0.1:8000 -t public
~~~

Первая команда создаёт локальный .env с новым ключом и пустой database/database.sqlite, если их ещё нет. Команда install восстанавливает версии из composer.lock и публикует ресурсы админ-панели. Сидер добавляет меню и четыре урока, без паролей. portal:admin создаёт администратора admin и выводит сгенерированный пароль один раз. Сохраните его. Повторный запуск без флага пароль не меняет. Команда php artisan portal:admin --reset меняет пароль и завершает все сеансы в текущей БД при стандартном драйвере сессий.

Откройте http://127.0.0.1:8000/ в браузере. Вход преподавателя доступен на /admin. При следующем запуске понадобится только последняя команда. Остановка сервера по Ctrl+C. Сохраните .env и файл базы в локальной папке. Оба исключены из Git.

Стили интерфейса и JavaScript находятся в public/assets. Страницы работают без запущенного Vite. Для пересборки дополнительных ресурсов Laravel UI доступны npm ci и npm run build с установленным Node.js. Для просмотра страниц пересборка не требуется.

## Где искать реализацию

| Компонент | Путь |
| --- | --- |
| Зависимости и зафиксированные версии | composer.json, composer.lock |
| Установленное ядро после Composer | vendor/laravel/framework/src/Illuminate |
| Вход в приложение и загрузка Laravel | public/index.php, bootstrap/app.php, artisan |
| Маршруты публичной части и кабинета | routes/web.php, app/Admin/routes.php |
| Логика, модели и данные | app/Http/Controllers, app/Models, database/migrations, database/seeders |
| Интерфейс Blade | resources/views/home.blade.php, resources/views/lessons, resources/views/auth |
| Панель преподавателя | app/Admin/Controllers, resources/views/admin, config/admin.php |
| Проверка данных без вывода контактов | /admin/database или php artisan portal:db |
| Полная схема с полями и связями | [docs/SCHEMA.md](docs/SCHEMA.md) |
| Проверки и план показа | [docs/DEMO.md](docs/DEMO.md) |

## MySQL или MariaDB через XAMPP

В XAMPP запустите Apache и MySQL. В phpMyAdmin по адресу http://localhost/phpmyadmin/ выполните файл sql/01_create_database.sql. Проверьте pdo_mysql в PHP, которым запускается Laravel. В .env оставьте по одной активной строке для каждой переменной. Укажите фактические параметры сервера, например для локального стенда:

~~~dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kirill_english_portal
DB_USERNAME=root
DB_PASSWORD=
~~~

Остановите сервер Laravel, выполните php artisan config:clear, php artisan migrate --seed и php artisan portal:admin. У этой БД свой администратор. Откройте базу kirill_english_portal в phpMyAdmin и во вкладке SQL один раз выполните sql/02_demo_lesson.sql. Посмотрите таблицу lessons и страницу /lessons. Команда php artisan portal:db показывает активное подключение. Запустите сервер повторно. Чтобы вернуться к SQLite, оставьте только DB_CONNECTION=sqlite из блока БД, выполните php artisan config:clear и перезапустите сервер. Данные между этими базами автоматически не копируются.

## Ограничения

Только локальная учебная демонстрация на 127.0.0.1 с вымышленными данными. Указанная в задании библиотека [Laravel-admin 1.8.19](https://github.com/advisories/GHSA-g857-47pm-3r32) имеет известную уязвимость. В приложении нет функций загрузки файлов, универсальные обработчики пакета не подключены. Предупреждение Composer не скрывается. Не публикуйте работающий стенд в интернете. Для реального сервиса требуется замена или исправление компонента с отдельной проверкой.

Проект с портретом и ФИО предназначен для закрытого учебного репозитория. Архив демонстрации Windows содержит локальную базу и служебные программы и не предназначен для отправки в Git.
