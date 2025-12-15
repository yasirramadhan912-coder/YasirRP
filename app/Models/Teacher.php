<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class Teacher extends Authenticatable
{
    
    use HasFactory, Notifiable;

    /**
     * 
     *
     * @var array
     */
    protected $fillable = [
        'nip',
        'username',
        'password',
        'phone', 
    'schedule_info', 
    'schedule_time', 
    'photo_url',
    ];

    /**
     * 
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token', 
    ];
}
