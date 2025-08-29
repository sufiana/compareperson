<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefGender extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'gender';
    protected $fillable = [
        'name',
    ];
}
