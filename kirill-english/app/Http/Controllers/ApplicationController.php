<?php
namespace App\Http\Controllers;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Database\UniqueConstraintViolationException;
class ApplicationController extends Controller {
    public function store(Request $request) {
        if (strtolower(trim(explode(';',$request->header('Content-Type',''))[0])) !== 'application/json') {
            return response()->json(['message'=>'Требуется application/json.'],415);
        }
        $body = $request->getContent();
        if (strlen($body)>8192) return response()->json(['message'=>'Слишком большой запрос.'],413);
        $input = json_decode($body);
        if (!is_object($input)) return response()->json(['message'=>'Требуется объект JSON.'],400);
        require_once app_path('Support/booking.php');
        [$values,$errors] = \App\Support\validateApplication($input);
        if ($errors) return response()->json(['errors'=>$errors],422);
        $key = $values['requestKey'];
        unset($values['requestKey']);
        try {
            $row = Application::create($values + ['request_key'=>$key,'consent'=>true]);
            return response()->json(['id'=>$row->id],201);
        } catch (UniqueConstraintViolationException $e) {
            $row = Application::where('request_key',$key)->firstOrFail();
            foreach ($values as $field=>$value) {
                if ($row->$field !== $value) return response()->json(['message'=>'Номер отправки уже использован.'],409);
            }
            return response()->json(['id'=>$row->id],200);
        }
    }
}
