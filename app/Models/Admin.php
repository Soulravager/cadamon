<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Admin extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes, HasUuids;

    protected $table = 'admins';
    protected $primaryKey = 'id'; // admin id (uuid)
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'username', 'password', 'mobileno',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}
