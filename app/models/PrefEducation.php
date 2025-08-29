<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefEducation extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'education';
    protected $fillable = [
        'name',
    ];
}
