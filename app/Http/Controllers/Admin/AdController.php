<?php
namespace App\\Http\\Controllers\\Admin;
use App\\Enums\\AdvertStatus;
use App\\Models\\Advert;
use App\\Services\\AdvertModerationService;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\StreamedResponse;
class AdController {
 public function index(Request $request) {
  $query=Advert::with(['user','category','photos'])->when($request->filled('status'),fn($q)=>$q->where('status',$request->string('status')))->when($request->filled('q'),fn($q)=>$q->where('title','like','%'.addcslashes($request->string('q'),'%_\\\\').'%'));
  return view('admin.adverts.index',['adverts'=>$query->latest()->paginate(20)->withQueryString()]);
 }
 public function publish(Advert $advert, AdvertModerationService $service) { $service->changeStatus($advert,auth()->id(),AdvertStatus::Published); return back()->with('success','Объявление опубликовано.'); }
 public function reject(Request $request, Advert $advert, AdvertModerationService $service) { $data=$request->validate(['comment'=>['nullable','string','max:1000']]); $service->changeStatus($advert,auth()->id(),AdvertStatus::Declined,$data['comment']??null); return back()->with('success','Объявление отклонено.'); }
 public function export(Request $request): StreamedResponse {
  return response()->streamDownload(function() use($request) {
   $out=fopen('php://output','w'); fwrite($out,"ID;Заголовок;Статус;Просмотры;Дата публикации\r\n");
   Advert::query()->orderBy('id')->lazyById(500)->each(function($ad) use($out){ fputcsv($out,[$ad->id,$ad->title,$ad->status->value,$ad->views,$ad->published_at?->timezone('Asia/Almaty')->format('d.m.Y H:i')],';','"','\\'); });
   fclose($out);
  },'adverts.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
 }
}