<?php
namespace App\Http\Controllers;
use App\Models\Lesson;
use Illuminate\Http\Request;
class LessonController extends Controller {
    public function home() {
        return view('home', ['lessons'=>Lesson::where('published',true)->latest('id')->limit(3)->get()]);
    }
    public function index(Request $request) {
        $level = $request->query('level','');
        if (!is_string($level)) $level = '';
        $lessons = Lesson::where('published',true)
            ->when(in_array($level,['A1','A2','B1','B2','C1','C2'],true),fn($q)=>$q->where('level',$level))
            ->withCount('approvedReviews')->withAvg('approvedReviews','rating')->latest('id')->paginate(9)->withQueryString();
        return view('lessons.index', compact('lessons','level'));
    }
    public function show(Lesson $lesson) {
        abort_unless($lesson->published,404);
        $reviews = $lesson->approvedReviews()->with('user')->latest()->get();
        $own = auth()->check() ? $lesson->reviews()->where('user_id',auth()->id())->first() : null;
        return view('lessons.show',compact('lesson','reviews','own'));
    }
}
