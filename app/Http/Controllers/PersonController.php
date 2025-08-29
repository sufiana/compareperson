<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\PrefDivisi;
use App\Models\PrefEducation;
use App\Models\PrefEducationDetail;
use App\Models\PrefGender;
use App\Models\PrefMaritalStatus;
use App\Models\PrefProfesion;
use App\Models\PrefRegion;
use App\Models\PrefReligion;
use App\Models\PrefStatusEmployee;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PersonController extends Controller
{
    public function index()
    {
        $model=Person::all()->sortBy("id");
        return view('prima/indexperson', [
            'model'    => $model
        ]);
    }

    public function create()
    {
        $divisi         = PrefDivisi::all();
        $education      = PrefEducation::all();
        $educationdetail= PrefEducationDetail::all();
        $gender         = PrefGender::all();
        $marital        = PrefMaritalStatus::all();
        $profession     = PrefProfesion::all();
        $region         = PrefRegion::all();
        $religion       = PrefReligion::all();
        $employee      = PrefStatusEmployee::all();
        return view('prima.createperson', compact('divisi', 'education',
            'educationdetail','gender','marital','profession','region','religion','employee'
        ));
    }

    public function store(Request $request)
    {
        // Validasi sederhana
        $request->validate([
            'name'      => 'required|string|max:255',
            'nik'       => 'nullable|string|max:50',
            'npwp'      => 'nullable|string|max:50',
            'photo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Convert tanggal dari dd-mm-yyyy → Y-m-d
        $date_birth   = $this->convertDate($request->date_birth);
        $start_date   = $this->convertDate($request->start_date);
        $end_date     = $this->convertDate($request->end_date);

        // Upload photo kalau ada
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        // Simpan ke database
        $person = new Person();
        $person->name                = $request->name;
        $person->address             = $request->address;
        $person->place_birth         = $request->place_birth;
        $person->date_birth          = $date_birth;
        $person->gender              = $request->gender;
        $person->education           = $request->education;
        $person->gpa                 = $request->gpa;
        $person->hobby               = $request->hobby;
        $person->marital_status      = $request->marital_status;
        $person->number_of_dependents= $request->number_of_dependents;
        $person->nik                 = $request->nik;
        $person->npwp                = $request->npwp;
        $person->religion            = $request->religion;
        $person->status_employe      = $request->status_employe;
        $person->start_date          = $start_date;
        $person->end_date            = $end_date;
        $person->job_desc            = $request->job_desc;
        $person->profession          = $request->profession;
        $person->experience          = $request->experience;
        $person->division            = $request->division;
        $person->region              = $request->region;
        $person->specific_skill      = $request->specific_skill;
        $person->sallary             = $request->sallary;
        $person->achievements        = $request->achievements;
        $person->photo               = $photoPath;
//        $person->created_at          = now();
//        $person->user_created        = Auth::id(); // user login
//        $person->updated_at          = now();
//        $person->user_update         = Auth::id();
        $person->save();

        return redirect()->back()->with('success', 'Data person berhasil disimpan!');
    }

    private function convertDate($date)
    {
        if (!$date) return null;
        try {
            return Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    public function show($id)
    {
        $person = Person::findOrFail($id);
        $model=Person::findOrFail($id);
        $persons = Person::where('id', '!=', $id)->get(); // untuk pilihan compare
        return view('prima.detail',compact('model','person','persons'));
    }
//    public function compare(Request $request)
//    {
//        $id = $request->input('id');
//        $person = Person::findOrFail($id);
//
//        return response()->json($person);
//    }


    public function compare(Request $request)
    {
        $idPerson1 = $request->query('idPerson1');
        $idPerson2 = $request->query('idPerson2');
        $idPerson3 = $request->query('idPerson3');

        $person1 = $idPerson1 ? Person::find($idPerson1) : null;
        $person2 = $idPerson2 ? Person::find($idPerson2) : null;
        $person3 = $idPerson3 ? Person::find($idPerson3) : null;

        $allPersons = Person::all();

        return view('prima.compare', compact('person1', 'person2', 'person3','allPersons'));
    }
}
