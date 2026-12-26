<?php
namespace App\Admin\Controllers;
use App\Models\Application;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\{Grid,Show,Form};
class ApplicationController extends AdminController {
    protected $title='Заявки на занятия';
    const STATES=['new'=>'Новая','contacted'=>'Связались','closed'=>'Закрыта'];
    const GOALS=['conversation'=>'Разговорный','school'=>'Школьная программа','exam'=>'Экзамен'];
    const LEVELS=['unknown'=>'Не знаю','beginner'=>'Начальный','intermediate'=>'Средний','advanced'=>'Продвинутый'];
    protected function grid(){
        $grid=new Grid(new Application());
        $grid->model()->orderByDesc('id');
        $grid->column('id','№')->sortable(); $grid->column('name','Имя'); $grid->column('email','Почта'); $grid->column('goal','Цель')->using(self::GOALS);
        $grid->column('level','Уровень')->using(self::LEVELS); $grid->column('status','Статус')->using(self::STATES); $grid->column('created_at','Дата');
        $grid->disableCreateButton(); $grid->disableExport(); $grid->disableRowSelector();
        return $grid;
    }
    protected function detail($id){
        $show=new Show(Application::findOrFail($id));
        $show->field('id','№'); $show->field('name','Имя'); $show->field('email','Почта');
        $show->field('goal','Цель')->as(fn($v)=>\App\Admin\Controllers\ApplicationController::GOALS[$v]??$v); $show->field('level','Уровень')->as(fn($v)=>\App\Admin\Controllers\ApplicationController::LEVELS[$v]??$v);
        $show->field('comment','Комментарий')->setEscape(true); $show->field('consent','Согласие')->as(fn($v)=>$v?'Да':'Нет');
        $show->field('status','Статус')->as(fn($v)=>\App\Admin\Controllers\ApplicationController::STATES[$v]??$v); $show->field('created_at','Дата');
        return $show;
    }
    protected function form(){
        $form=new Form(new Application());
        $form->display('name','Имя'); $form->display('email','Почта'); $form->display('goal','Цель'); $form->display('level','Уровень'); $form->display('comment','Комментарий');
        $form->select('status','Статус')->options(self::STATES)->rules('required|in:new,contacted,closed');
        return $form;
    }
}
