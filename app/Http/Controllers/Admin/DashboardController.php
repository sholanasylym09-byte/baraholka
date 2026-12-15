<?php
namespace App\Http\Controllers\Admin;
use App\Enums\AdvertStatus; use App\Http\Controllers\Controller; use App\Models\Advert;
class DashboardController extends Controller { public function __invoke(){return view('admin.dashboard',['pending'=>Advert::where('status',AdvertStatus::Pending)->count(),'published'=>Advert::where('status',AdvertStatus::Published)->count(),'top'=>Advert::with(['user','category'])->where('status',AdvertStatus::Published)->orderByDesc('views')->limit(10)->get()]);} }
