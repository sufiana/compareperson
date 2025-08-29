<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class PrefMaritalStatus extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'marital_status';
    protected $fillable = [
        'name',
    ];
}
