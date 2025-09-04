<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Data extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'datas';

    protected $fillable = ['username', 'email', 'password'];

    protected $hidden = ['password'];
}
