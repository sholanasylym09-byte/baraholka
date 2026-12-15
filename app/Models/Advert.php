<?php
namespace App\Models;
use App\Enums\AdvertStatus;
use Illuminate\Database\Eloquent\Model;
class Advert extends Model { protected $fillable=['user_id','category_id','title','description','price','status','views','published_at','moderated_by','moderated_at']; protected function casts():array{return ['status'=>AdvertStatus::class,'price'=>'decimal:2','published_at'=>'datetime','moderated_at'=>'datetime'];} public function user(){return $this->belongsTo(User::class);} public function category(){return $this->belongsTo(Category::class);} public function photos(){return $this->hasMany(AdvertPhoto::class);} }
