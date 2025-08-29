<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefStatusEmployee extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'status_employe';
    protected $fillable = [
        'name',
    ];
}
