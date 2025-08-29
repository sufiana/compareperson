<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefEducationDetail extends Model
{
    //
    protected $connection = 'pgsql_person';
    protected $table = 'education_detail';
    protected $fillable = [
        'id_person',
        'education',
        'institute',
        'year_start',
        'year_end',
    ];
}
