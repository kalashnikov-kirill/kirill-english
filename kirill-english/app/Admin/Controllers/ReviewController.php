<?php
namespace App\Admin\Controllers;
use App\Models\Review;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\{Grid,Show,Form};
class ReviewController extends AdminController {
    protected $title = 'Отзывы и модерация';
    public const STATES=['pending'=>'На модерации','approved'=>'Одобрен','rejected'=>'Отклонён'];
    protected function grid() {
        $grid=new Grid(new Review());
        $grid->model()->with(['lesson','user'])->orderByDesc('id');
        $grid->column('id','№')->sortable(); $grid->column('lesson.title','Урок'); $grid->column('user.name','Ученик');
        $grid->column('rating','Оценка'); $grid->column('comment','Комментарий')->limit(60);
        $grid->column('status','Статус')->using(self::STATES);
        $grid->column('created_at','Создан');
        $grid->disableCreateButton(); $grid->disableExport(); $grid->disableRowSelector();
        return $grid;
    }
    protected function detail($id) {
        $show=new Show(Review::findOrFail($id));
        $show->field('id','№'); $show->field('lesson_id','№ урока'); $show->field('user_id','№ пользователя');
        $show->field('rating','Оценка'); $show->field('comment','Комментарий')->setEscape(true); $show->field('status','Статус')->as(fn($v)=>\App\Admin\Controllers\ReviewController::STATES[$v]??$v);
        return $show;
    }
    protected function form() {
        $form=new Form(new Review());
        $form->display('lesson_id','№ урока'); $form->display('user_id','№ пользователя'); $form->display('rating','Оценка'); $form->display('comment','Комментарий');
        $form->select('status','Статус')->options(self::STATES)->rules('required|in:pending,approved,rejected');
        return $form;
    }
}
