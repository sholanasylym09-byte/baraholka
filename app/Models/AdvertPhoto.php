<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
class AdvertPhoto extends Model { protected $fillable=['advert_id','path','position']; public function advert(): BelongsTo { return $this->belongsTo(Advert::class); } }