<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
class AdvertStatusHistory extends Model { protected $fillable=['advert_id','moderator_id','from_status','to_status','comment']; public function advert(): BelongsTo { return $this->belongsTo(Advert::class); } public function moderator(): BelongsTo { return $this->belongsTo(User::class,'moderator_id'); } }