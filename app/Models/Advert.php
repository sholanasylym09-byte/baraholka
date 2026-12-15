<?php
namespace App\\Models;
use App\\Enums\\AdvertStatus;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
class Advert extends Model {
    protected $fillable = ['user_id','category_id','title','description','price','status','views','published_at'];
    protected function casts(): array { return ['status'=>AdvertStatus::class,'price'=>'decimal:2','published_at'=>'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function photos(): HasMany { return $this->hasMany(AdvertPhoto::class); }
    public function statusHistory(): HasMany { return $this->hasMany(AdvertStatusHistory::class); }
    public function hasPhoto(): bool { return $this->photos()->exists(); }
}