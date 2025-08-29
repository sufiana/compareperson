<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PrefGender;
use App\Models\PrefEducation;
use App\Models\PrefMaritalStatus;
use App\Models\PrefReligion;
use App\Models\PrefStatusEmployee;
use App\Models\PrefProfesion;
use App\Models\PrefRegion;

class Person extends Model
{
    protected $connection = 'pgsql_person';
    protected $table = 'person';
    protected $fillable = [
        'name',
        'address',
        'place_birth',
        'date_birth',
        'gender',
        'education',
        'gpa',
        'hobby',
        'marital_status',
        'number_of_dependents',
        'nik',
        'npwp',
        'religion',
        'status_employe',
        'start_date',
        'end_date',
        'job_desc',
        'profession',
        'experience',
        'division',
        'region',
        'specific_skill',
        'sallary',
        'achievements',
        'photo',
        'created_at',
        'user_created',
        'updated_at',
        'user_update'
    ];

    public function genderlist(){
        return $this->belongsTo(PrefGender::class,'gender','id');
    }

    public function educationlist(){
        return $this->belongsTo(PrefEducation::class,'education','id');
    }

    public function statusmaritallist(){
        return $this->belongsTo(PrefMaritalStatus::class,'marital_status','id');
    }

    public function religionlist(){
        return $this->belongsTo(PrefReligion::class,'religion','id');
    }

    public function employelist(){
        return $this->belongsTo(PrefStatusEmployee::class,'status_employe','id');
    }

    public function professionlist(){
        return $this->belongsTo(PrefProfesion::class,'profession','id');
    }

    public function divisionlist(){
        return $this->belongsTo(PrefDivisi::class,'division','id');
    }

    public function regionlist(){
        return $this->belongsTo(PrefRegion::class,'region','id');
    }

}
