<?php
namespace Database\Seeders;
use App\Models\Lesson;
use Illuminate\Database\Seeder;
use Encore\Admin\Auth\Database\{Role, Menu, Permission};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Кабинет создаётся отдельной командой portal:admin, пароля в репозитории нет.
        $role = Role::firstOrCreate(['slug' => 'administrator'], ['name' => 'Администратор']);
        $permission = Permission::firstOrCreate(['slug' => 'portal.manage'], [
            'name' => 'Управление порталом',
            'http_method' => ['GET','HEAD','POST','PUT','PATCH','DELETE'],
            'http_path' => "/\n/lessons*\n/reviews*\n/applications*\n/database\n/auth/setting",
        ]);
        $role->permissions()->syncWithoutDetaching([$permission->id]);
        $menu = [
            ['title'=>'Главная', 'icon'=>'fa-dashboard', 'uri'=>'/'],
            ['title'=>'Учебные материалы', 'icon'=>'fa-book', 'uri'=>'lessons'],
            ['title'=>'Отзывы и модерация', 'icon'=>'fa-comments', 'uri'=>'reviews'],
            ['title'=>'Заявки на занятия', 'icon'=>'fa-envelope', 'uri'=>'applications'],
            ['title'=>'База данных', 'icon'=>'fa-database', 'uri'=>'database'],
        ];
        foreach ($menu as $index => $item) {
            Menu::updateOrCreate(['uri' => $item['uri']], $item + ['parent_id'=>0, 'order'=>$index + 1]);
        }
        $lessons=[
            ['title'=>'Present Simple: ежедневные привычки','level'=>'A1','summary'=>'Научитесь говорить о привычках и распорядке дня, строить вопросы и отрицания.','content'=><<<'LESSON'
Правило
Present Simple описывает привычки, повторяющиеся действия и факты.
I/you/we/they + глагол: I work every day.
He/she/it + глагол с -s/-es: She works every day.

Отрицания: I don't work on Sunday. He doesn't work on Sunday.
Вопросы: Do you study English? Does she study English?
После does/doesn't основной глагол используется без -s.

Практика: вставьте правильную форму.
1. My brother ___ (play) football.
2. They ___ (not / watch) TV in the morning.
3. ___ she ___ (like) tea?

Ответы для самопроверки:
1. plays; 2. don't watch; 3. Does, like.
LESSON
            ],
            ['title'=>'Английский в кафе','level'=>'A2','summary'=>'Полезные фразы для заказа еды, уточнения состава блюда и оплаты.','content'=><<<'LESSON'
Полезные фразы
I'd like a cup of coffee, please. — Я хотел бы чашку кофе.
Could I have the menu, please? — Можно меню?
Does this dish contain nuts? — В этом блюде есть орехи?
Could we have the bill, please? — Можно счёт?

Диалог
Waiter: Are you ready to order?
Guest: Yes, I'd like a sandwich and tea, please.
Waiter: Anything else?
Guest: No, thank you.

Практика
1. Попросите меню по-английски.
2. Закажите чай и салат.
3. Попросите счёт.

Варианты ответов
1. Could I have the menu, please?
2. I'd like tea and a salad, please.
3. Could I have the bill, please?
LESSON
            ],
            ['title'=>'Past Simple и Present Perfect','level'=>'B1','summary'=>'Разберитесь, когда важен конкретный момент в прошлом, а когда — опыт и результат.','content'=><<<'LESSON'
Past Simple
Используется для завершённых событий в конкретный момент прошлого.
I visited London last year.

Present Perfect
Have/has + past participle. Описывает опыт или результат, связанный с настоящим, без указания завершённого времени.
I have visited London twice.
She has lost her keys.

Практика: выберите форму.
1. I ___ (see) this film yesterday.
2. I ___ (never / try) sushi.
3. She ___ (finish) the exercise two hours ago.

Ответы:
1. saw; 2. have never tried; 3. finished.
LESSON
            ],
            ['title'=>'Подготовка к устному ответу','level'=>'B2','summary'=>'Структурируйте высказывание: мнение, аргумент, пример и вывод.','content'=><<<'LESSON'
Структура устного ответа
1. State your opinion: In my opinion, ...
2. Give a reason: One advantage is that ...
3. Use an example: For instance, ...
4. Conclude: Overall, ...

Пример
In my opinion, learning English is useful. One advantage is that it helps people communicate when they travel. For instance, you can ask for directions in a foreign city. Overall, English gives people more opportunities.

Задание
Ответьте на вопрос: Is online education effective?
Выразите своё мнение, приведите один аргумент и пример, затем сделайте вывод. Запишите 6–8 предложений и прочитайте их вслух.
LESSON
            ],
        ];
        foreach ($lessons as $item) Lesson::firstOrCreate(['title'=>$item['title']],$item+['published'=>true]);
    }
}
