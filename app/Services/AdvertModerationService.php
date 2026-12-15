<?php
namespace App\\Services;
use App\\Enums\\AdvertStatus;
use App\\Models\\Advert;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Validation\\ValidationException;
class AdvertModerationService {
 public function changeStatus(Advert $advert, int $moderatorId, AdvertStatus $status, ?string $comment=null): Advert {
  return DB::transaction(function() use($advert,$moderatorId,$status,$comment) {
   $locked=Advert::query()->lockForUpdate()->findOrFail($advert->id);
   if ($status===AdvertStatus::Published && !$locked->photos()->exists()) {
    throw ValidationException::withMessages(['photo'=>'Нельзя опубликовать объявление без фотографии.']);
   }
   $from=$locked->status?->value;
   $locked->status=$status;
   if($status===AdvertStatus::Published) $locked->published_at=now('UTC');
   $locked->save();
   $locked->statusHistory()->create(['moderator_id'=>$moderatorId,'from_status'=>$from,'to_status'=>$status->value,'comment'=>$comment]);
   return $locked;
  });
 }
}