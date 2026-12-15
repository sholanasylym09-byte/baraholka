<?php
namespace App\Services;

use App\Models\LoginAttempt;
use Illuminate\Support\Facades\Cache;

class LoginAttemptService
{
    public function isBlocked(string $login, string $ip): bool
    {
        $row = LoginAttempt::query()->where('login', mb_strtolower($login))->where('ip_address', $ip)->first();
        return $row?->blocked_until?->isFuture() ?? false;
    }

    public function failed(string $login, string $ip): void
    {
        $row = LoginAttempt::query()->firstOrCreate(
            ['login' => mb_strtolower($login), 'ip_address' => $ip],
            ['attempts' => 0]
        );
        $row->attempts++;
        if ($row->attempts >= 5) {
            $row->blocked_until = now()->addMinutes(10);
            $row->attempts = 0;
        }
        $row->save();
    }

    public function passed(string $login, string $ip): void
    {
        LoginAttempt::query()->where('login', mb_strtolower($login))->where('ip_address', $ip)->delete();
    }
}