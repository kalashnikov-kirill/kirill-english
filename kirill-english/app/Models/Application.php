<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Application extends Model {
    protected $fillable = ['request_key','name','email','goal','level','comment','consent','status'];
    protected $casts = ['consent'=>'boolean'];
}
