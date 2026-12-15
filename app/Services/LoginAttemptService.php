<?php
namespace App\Services;
use App\Models\LoginAttempt;
class LoginAttemptService { public function isBlocked(string $login,string $ip):bool{return LoginAttempt::where('login',$login)->where('ip_address',$ip)->where('failed_at','>=',now()->subMinutes(10))->count()>=5;} public function record(string $login,string $ip):void{LoginAttempt::create(['login'=>$login,'ip_address'=>$ip,'failed_at'=>now()]);} }
