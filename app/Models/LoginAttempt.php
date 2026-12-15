<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LoginAttempt extends Model { protected $fillable=['login','ip_address','failed_at']; protected function casts():array{return ['failed_at'=>'datetime'];} }
