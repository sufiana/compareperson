<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefReligion extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'religion';
    protected $fillable = [
        'name',
    ];
}
