<?php
namespace App\Http\Controllers;
use App\Models\Lesson;
use App\Models\Review;
use Illuminate\Http\Request;
class ReviewController extends Controller {
    public function store(Request $request, Lesson $lesson) {
        abort_unless($lesson->published,404);
        $data = $request->validate(['rating'=>'required|integer|min:1|max:5','comment'=>'required|string|max:1000'], [
            'rating.required'=>'Выберите оценку.','rating.integer'=>'Оценка должна быть целым числом.','rating.min'=>'Минимальная оценка — 1.','rating.max'=>'Максимальная оценка — 5.',
            'comment.required'=>'Напишите комментарий.','comment.max'=>'Не более 1000 символов.',
        ]);
        Review::updateOrCreate(['lesson_id'=>$lesson->id,'user_id'=>$request->user()->id], $data + ['status'=>'pending']);
        return redirect()->route('lessons.show',$lesson)->with('success','Отзыв сохранён и отправлен на модерацию.');
    }
    public function account(Request $request) {
        $reviews = Review::with('lesson')->where('user_id',$request->user()->id)->latest()->get();
        return view('account',compact('reviews'));
    }
}
