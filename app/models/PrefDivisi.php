<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefDivisi extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'divisi';
    protected $fillable = [
        'name',
    ];
}
