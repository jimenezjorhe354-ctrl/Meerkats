<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class UsuarioMeerkats extends Authenticatable
{
    protected $table = 'usuarios';
    protected $primaryKey = 'user';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $hidden = ['pass'];
    protected $authPasswordName = "pass";
}
