<?php
namespace App\Admin\Controllers;
use App\Http\Controllers\Controller;
use App\Models\{Lesson,Review,Application};
use Encore\Admin\Layout\Content;
class HomeController extends Controller {
    public function index(Content $content) {
        return $content->title('Панель преподавателя')->description('Kirill English')
            ->body(view('admin.dashboard',['lessons'=>Lesson::count(),'reviews'=>Review::where('status','pending')->count(),'applications'=>Application::where('status','new')->count()]));
    }
}
