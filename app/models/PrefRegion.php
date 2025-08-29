<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefRegion extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'region';
    protected $fillable = [
        'name',
    ];
}
