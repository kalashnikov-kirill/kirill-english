<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lesson extends Model {
    protected $fillable = ['title','level','summary','content','published'];
    protected $casts = ['published'=>'boolean'];
    public function reviews() { return $this->hasMany(Review::class); }
    public function approvedReviews() { return $this->reviews()->where('status','approved'); }
}
