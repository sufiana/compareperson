<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefProfesion extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'profession';
    protected $fillable = [
        'name',
    ];
}
