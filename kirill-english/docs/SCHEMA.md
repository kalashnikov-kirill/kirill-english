# Полный перечень таблиц и полей (логические типы MySQL/MariaDB)

PK — первичный ключ; FK — внешний ключ, UQ — уникальное поле, IX — индекс. Если не указано иначе, строки VARCHAR(255) и NOT NULL, даты created_at и updated_at — TIMESTAMP NULL. Laravel адаптирует эти типы для SQLite.
## Предметные таблицы
* users: id BIGINT UNSIGNED PK AUTO_INCREMENT; name VARCHAR(255); email VARCHAR(255) UQ; email_verified_at TIMESTAMP NULL; password VARCHAR(255); remember_token VARCHAR(100) NULL; created_at, updated_at.
* lessons: id BIGINT UNSIGNED PK AUTO_INCREMENT; title VARCHAR(160); level VARCHAR(10); summary VARCHAR(500); content TEXT; published BOOLEAN DEFAULT TRUE; created_at, updated_at.
* reviews: id BIGINT UNSIGNED PK AUTO_INCREMENT; lesson_id BIGINT UNSIGNED FK → lessons.id ON DELETE CASCADE; user_id BIGINT UNSIGNED FK → users.id ON DELETE CASCADE; rating TINYINT UNSIGNED (валидация 1–5); comment TEXT; status VARCHAR(20) DEFAULT 'pending'; created_at, updated_at; UQ(lesson_id, user_id).
* applications: id BIGINT UNSIGNED PK AUTO_INCREMENT; request_key VARCHAR(32) UQ; name VARCHAR(80); email VARCHAR(120); goal VARCHAR(20); level VARCHAR(20); comment TEXT; consent BOOLEAN; status VARCHAR(20) DEFAULT 'new'; created_at, updated_at.
## Laravel-admin
* admin_users: id INT UNSIGNED PK AUTO_INCREMENT; username VARCHAR(190) UQ; password VARCHAR(60); name VARCHAR(255); avatar VARCHAR(255) NULL; remember_token VARCHAR(100) NULL; created_at, updated_at.
* admin_roles: id INT UNSIGNED PK AUTO_INCREMENT; name VARCHAR(50) UQ; slug VARCHAR(50) UQ; created_at, updated_at.
* admin_permissions: id INT UNSIGNED PK AUTO_INCREMENT; name VARCHAR(50) UQ; slug VARCHAR(50) UQ; http_method VARCHAR(255) NULL; http_path TEXT NULL; created_at, updated_at.
* admin_menu: id INT UNSIGNED PK AUTO_INCREMENT; parent_id INT DEFAULT 0; order INT DEFAULT 0; title VARCHAR(50); icon VARCHAR(50); uri VARCHAR(255) NULL; permission VARCHAR(255) NULL; created_at, updated_at. parent_id — логическая ссылка на родительское меню, 0 для корня.
* admin_role_users: role_id INT, user_id INT, IX(role_id,user_id), created_at, updated_at; логическая связь многие-ко-многим администраторов и ролей.
* admin_role_permissions: role_id INT, permission_id INT, IX(role_id,permission_id), created_at, updated_at; логическая связь ролей и разрешений.
* admin_user_permissions: user_id INT, permission_id INT, IX(user_id,permission_id), created_at, updated_at; логическая связь администраторов и разрешений.
* admin_role_menu: role_id INT, menu_id INT, IX(role_id,menu_id), created_at, updated_at; доступ ролей к меню.
* admin_operation_log: id INT UNSIGNED PK AUTO_INCREMENT; user_id INT IX; path VARCHAR(255); method VARCHAR(10); ip VARCHAR(255); input TEXT; created_at, updated_at. Таблица создана библиотекой; логирование входных данных отключено.
Пакет определяет логические отношения своих таблиц через ORM и индексы, без физических FK в поставляемой миграции.
## Служебные таблицы Laravel
* migrations: id INT UNSIGNED PK AUTO_INCREMENT; migration VARCHAR(255); batch INT.
* password_reset_tokens: email VARCHAR(255) PK; token VARCHAR(255); created_at TIMESTAMP NULL.
* sessions: id VARCHAR(255) PK; user_id BIGINT UNSIGNED NULL IX; ip_address VARCHAR(45) NULL; user_agent TEXT NULL; payload LONGTEXT; last_activity INT IX.
* cache: key VARCHAR(255) PK; value MEDIUMTEXT; expiration INT IX.
* cache_locks: key VARCHAR(255) PK; owner VARCHAR(255); expiration INT IX.
* jobs: id BIGINT UNSIGNED PK AUTO_INCREMENT; queue VARCHAR(255) IX; payload LONGTEXT; attempts TINYINT UNSIGNED; reserved_at INT UNSIGNED NULL; available_at INT UNSIGNED; created_at INT UNSIGNED.
* job_batches: id VARCHAR(255) PK; name VARCHAR(255); total_jobs INT; pending_jobs INT; failed_jobs INT; failed_job_ids LONGTEXT; options MEDIUMTEXT NULL; cancelled_at INT NULL; created_at INT; finished_at INT NULL.
* failed_jobs: id BIGINT UNSIGNED PK AUTO_INCREMENT; uuid VARCHAR(255) UQ; connection TEXT; queue TEXT; payload LONGTEXT; exception LONGTEXT; failed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP.
## Связи предметной области
users (1) --- (N) reviews (N) --- (1) lessons. Заявки не требуют регистрации и не содержат user_id. Администратор имеет отдельную модель и отдельную таблицу. Статусы review: pending, approved, rejected. Статусы application: new, contacted, closed. Урок опубликован, если published=true.
