<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginAttempt extends Model
{
    protected $fillable = ['login', 'ip_address', 'attempts', 'blocked_until'];
    protected function casts(): array
    {
        return ['blocked_until' => 'datetime'];
    }
}