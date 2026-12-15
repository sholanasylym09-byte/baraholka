<?php
namespace App\\Http\\Controllers\\Admin;
use App\\Enums\\AdvertStatus;
use App\\Models\\Advert;
use Illuminate\\View\\View;
class DashboardController {
 public function __invoke(): View {
  $stats=['pending'=>Advert::where('status',AdvertStatus::Pending)->count(),'published'=>Advert::where('status',AdvertStatus::Published)->count(),'declined'=>Advert::where('status',AdvertStatus::Declined)->count()];
  $top=Advert::with(['user','category'])->where('status',AdvertStatus::Published)->orderByDesc('views')->limit(10)->get();
  return view('admin.dashboard',compact('stats','top'));
 }
}