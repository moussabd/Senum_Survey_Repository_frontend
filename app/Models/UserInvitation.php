<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class UserInvitation extends Model {
    use HasFactory, Notifiable;

    protected $fillable = [
        'email',
        'role',
        'token',
        'expires_at',
        'accepted_at',
        'user_id',
        'temp_password',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired()
    {
        return $this->expires_at < now();
    }

    public function isAccepted()
    {
        return !is_null($this->accepted_at);
    }

      public function routeNotificationForMail()
    {
        return $this->email;
    }
}

