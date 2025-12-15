<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    
    use HasFactory, Notifiable;

    /**
     * 
     *
     * @var array
     */
    protected $fillable = [
        'nisn',
        'username',
        'class',
        'nomor_whatsapp',
        'password',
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

public function submissions()
{
    return $this->hasMany(Submission::class);
}

}
