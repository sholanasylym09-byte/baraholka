<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AdvertStatusHistory extends Model { public $timestamps=false; protected $fillable=['advert_id','user_id','old_status','new_status','comment','created_at']; }
