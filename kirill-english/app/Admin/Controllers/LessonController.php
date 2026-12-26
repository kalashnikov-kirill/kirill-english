<?php
namespace App\Admin\Controllers;
use App\Models\Lesson;
use Encore\Admin\Controllers\AdminController;
use Encore\Admin\{Grid,Show,Form};
class LessonController extends AdminController {
    protected $title = 'Учебные материалы';
    protected function grid() {
        $grid = new Grid(new Lesson());
        $grid->model()->orderByDesc('id');
        $grid->column('id','№')->sortable();
        $grid->column('title','Название');
        $grid->column('level','Уровень');
        $grid->column('published','Публикация')->display(fn($v)=>$v?'Опубликован':'Скрыт');
        $grid->column('created_at','Создан');
        $grid->disableExport(); $grid->disableRowSelector();
        return $grid;
    }
    protected function detail($id) {
        $show = new Show(Lesson::findOrFail($id));
        $show->field('id','№'); $show->field('title','Название'); $show->field('level','Уровень');
        $show->field('summary','Описание'); $show->field('content','Материал')->setEscape(true); $show->field('published','Публикация')->as(fn($v)=>$v?'Да':'Нет');
        return $show;
    }
    protected function form() {
        $form = new Form(new Lesson());
        $form->text('title','Название')->rules('required|string|max:160');
        $form->select('level','Уровень')->options(array_combine(['A1','A2','B1','B2','C1','C2'],['A1','A2','B1','B2','C1','C2']))->rules('required|in:A1,A2,B1,B2,C1,C2');
        $form->textarea('summary','Краткое описание')->rules('required|string|max:500');
        $form->textarea('content','Текст урока')->rows(12)->rules('required|string|max:20000');
        $form->select('published','Публикация')->options([1=>'Опубликован',0=>'Скрыт'])->default(1)->rules('required|in:0,1');
        return $form;
    }
}
