@extends('layouts/master')
@section('title','Detail Person')
<style>
    #compare-table td,
    #compare-table th {
        border-right: 1px solid #dee2e6;
    }

    /* hilangkan border kanan terakhir */
    #compare-table td:last-child,
    #compare-table th:last-child {
        border-right: none;
    }
</style>
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-12">
                <ol class="breadcrumb">
                    <li><a href="{{ route('home') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li><span><a href=""><i class="fa fa-list"></i> Data @yield('title')</a></span></li>
                    <li class="active"><span>@yield('title')</span></li>
                </ol>
                <h1>Compare Person</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="main-box clearfix profile-box-contact">
                    <div class="main-box-body clearfix">

                        <form id="compareForm" method="GET" action="{{ route('person.compare') }}">
                            <div class="row mb-3">
                                <div class="col-lg-3 col-md-6 col-sm-6 kosong">
                                    <div class="main-box clearfix project-box emerald-box" style="border: none !important; box-shadow: none">
                                        <div class="main-box-body clearfix">
                                            <div class="project-box-header red-bg">

                                            </div>
                                            <div class="row project-box-content d-flex justify-content-center" style="min-height: 521px;">

                                            </div>

                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="main-box clearfix project-box emerald-box">
                                        <div class="main-box-body clearfix">
                                            <div class="project-box-header emerald-bg">
                                                <div class="name">
                                                    <a href="#">
                                                        Person 1
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="row project-box-content d-flex justify-content-center">
                                                <div class="name"><label>Person 1</label></div>
                                                <select name="idPerson1" class="form-control select2" onchange="submitCompare()">
                                                    <option value="">-- Select Person --</option>
                                                    @foreach($allPersons as $p)
                                                    <option value="{{ $p->id }}"
                                                            {{ $person1 && $p->id == $person1->id ? 'selected' : '' }}>
                                                        {{ $p->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="row project-box-content d-flex justify-content-center">
                                                <h4 style="font-weight: bold">{{$person1->name}}</strong></h4><br/>
                                                <img src="{{ asset('foto/' . $person1->photo) }}" alt="" style="width: 100%; height: 300px; object-fit: cover;">
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="main-box clearfix project-box green-box">
                                        <div class="main-box-body clearfix">
                                            <div class="project-box-header green-bg">
                                                <div class="name">
                                                    <a href="#">
                                                        Person 2
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="row project-box-content d-flex justify-content-center">
                                                <label>Person 2</label>
                                                <select name="idPerson2" class="form-control select2" onchange="submitCompare()">
                                                    <option value="">-- Select Person --</option>
                                                    @foreach($allPersons as $p)
                                                    <option value="{{ $p->id }}"
                                                            {{ $person2 && $p->id == $person2->id ? 'selected' : '' }}>
                                                        {{ $p->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="row project-box-content d-flex justify-content-center">
                                                <h4 style="font-weight: bold">{{$person2->name ?? '-'}}</strong></h4><br/>
                                                @if(optional($person2)->photo && file_exists(public_path('foto/' . $person2->photo)))
                                                <img src="{{ asset('foto/' . $person2->photo) }}" alt="" style="width: 100%; height: 300px; object-fit: cover;">
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="main-box clearfix project-box emerald-box">
                                        <div class="main-box-body clearfix">
                                            <div class="project-box-header red-bg">
                                                <div class="name">
                                                    <a href="#">
                                                        Person 3
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="row project-box-content d-flex justify-content-center">
                                                <label>Person 3</label>
                                                <select name="idPerson3" class="form-control select2" onchange="submitCompare()">
                                                    <option value="">-- Select Person --</option>
                                                    @foreach($allPersons as $p)
                                                    <option value="{{ $p->id }}"
                                                            {{ $person3 && $p->id == $person3->id ? 'selected' : '' }}>
                                                        {{ $p->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="row project-box-content d-flex justify-content-center">
                                                <h4 style="font-weight: bold">{{$person3->name ?? '-'}}</strong></h4><br/>
                                                @if(optional($person3)->photo && file_exists(public_path('foto/' . $person3->photo)))
                                                <img src="{{ asset('foto/' . $person3->photo) }}" alt="" style="width: 100%; height: 300px; object-fit: cover;">
                                                @endif
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <table id="compare-table" class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th width="27%" style="border-top:none; border-right:none">Field</th>
                            <th style="border-top:none; border-right: none;">Person Utama</th>
                            <th style="border-top:none; border-right: none;">Person 2</th>
                            <th style="border-top:none; border-right: none;">Person 3</th>
                        </tr>
                        </thead>
                        <tbody style="border-right: 1px solid #dee2e6">
                        <tr>
                            <td>Nama</td>
                            <td>{{ $person1->name ?? '-' }}</td>
                            <td>{{ optional($person2)->name ?? '-' }}</td>
                            <td>{{ optional($person3)->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td>{{ $person1->address ?? '-' }}</td>
                            <td>{{ optional($person2)->address ?? '-' }}</td>
                            <td>{{ optional($person3)->address ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Tempat, Tanggal Lahir</td>
                            <td>{{ $person1->place_birth ?? '-' }}</td>
                            <td>{{ optional($person2)->place_birth ?? '-' }}</td>
                            <td>{{ optional($person3)->place_birth ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Usia</td>
                            <td>
                                @if(!empty($person1->date_birth))
                                {{ \Carbon\Carbon::parse($person1->date_birth)->age }} Tahun
                                @else
                                -
                                @endif
                            </td>
                            <td>
                                @if(optional($person2)->date_birth)
                                {{ \Carbon\Carbon::parse($person2->date_birth)->age }} Tahun
                                @else
                                -
                                @endif
                            </td>
                            <td>
                                @if(optional($person3)->date_birth)
                                {{ \Carbon\Carbon::parse($person3->date_birth)->age }} Tahun
                                @else
                                -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Jenis Kelamin</td>
                            <td>{{ $person1->gender ? $person1->genderlist["name"] : '-' }}</td>
                            <td>{{ optional($person2)->gender ? optional($person2->genderlist)["name"] : '-' }}</td>
                            <td>{{ optional($person3)->gender ? optional($person3->genderlist)["name"] : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Pendidikan</td>
                            <td>{{ $person1->education ? $person1->educationlist["name"] : '-' }}</td>
                            <td>{{ optional($person2)->education ? optional($person2->educationlist)["name"] : '-' }}</td>
                            <td>{{ optional($person3)->education ? optional($person3->educationlist)["name"] : '-' }}</td>
                        </tr>
                        <tr>
                            <td>IPK</td>
                            <td>{{ $person1->gpa ?? '-' }}</td>
                            <td>{{ optional($person2)->gpa ?? '-' }}</td>
                            <td>{{ optional($person3)->gpa ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Hobby</td>
                            <td>{{ $person1->hobby ?? '-' }}</td>
                            <td>{{ optional($person2)->hobby ?? '-' }}</td>
                            <td>{{ optional($person3)->hobby ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Status Pernikahan</td>
                            <td>{{ $person1->marital_status ? $person1->statusmaritallist["name"] : '-' }}</td>
                            <td>{{ optional($person2)->marital_status ? optional($person2->statusmaritallist)["name"] : '-' }}</td>
                            <td>{{ optional($person3)->marital_status ? optional($person3->statusmaritallist)["name"] : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Jumlah Tanggungan</td>
                            <td>{{ $person1->number_of_dependents ?? '0' }}</td>
                            <td>{{ optional($person2)->number_of_dependents ?? '0' }}</td>
                            <td>{{ optional($person3)->number_of_dependents ?? '0' }}</td>
                        </tr>
                        <tr>
                            <td>NIK</td>
                            <td>{{ $person1->nik ?? '-' }}</td>
                            <td>{{ optional($person2)->nik ?? '-' }}</td>
                            <td>{{ optional($person3)->nik ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>NPWP</td>
                            <td>{{ $person1->npwp ?? '-' }}</td>
                            <td>{{ optional($person2)->npwp ?? '-' }}</td>
                            <td>{{ optional($person3)->npwp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Agama</td>
                            <td>{{ $person1->religion ? $person1->religionlist["name"] : '-' }}</td>
                            <td>{{ optional($person2)->religion ? optional($person2->religionlist)["name"] : '-' }}</td>
                            <td>{{ optional($person3)->religion ? optional($person3->religionlist)["name"] : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Status Karyawan</td>
                            <td>{{ $person1->status_employe ? $person1->employelist["name"] : '-' }}</td>
                            <td>{{ optional($person2)->status_employe ? optional($person2->employelist)["name"] : '-' }}</td>
                            <td>{{ optional($person3)->status_employe ? optional($person3->employelist)["name"] : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Start Date</td>
                            <td>{{ $person1->start_date ?? '-' }}</td>
                            <td>{{ optional($person2)->start_date ?? '-' }}</td>
                            <td>{{ optional($person3)->start_date ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>End Date</td>
                            <td>{{ $person1->end_date ?? '-' }}</td>
                            <td>{{ optional($person2)->end_date ?? '-' }}</td>
                            <td>{{ optional($person3)->end_date ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Job Desc</td>
                            <td>{{ $person1->job_desc ?? '-' }}</td>
                            <td>{{ optional($person2)->job_desc ?? '-' }}</td>
                            <td>{{ optional($person3)->job_desc ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Profession</td>
                            <td>{{ $person1->profession ? $person1->professionlist["name"] : '-' }}</td>
                            <td>{{ optional($person2)->profession ? optional($person2->professionlist)["name"] : '-' }}</td>
                            <td>{{ optional($person3)->profession ? optional($person3->professionlist)["name"] : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Experience</td>
                            <td>{{ $person1->experience ?? '-' }}</td>
                            <td>{{ optional($person2)->experience ?? '-' }}</td>
                            <td>{{ optional($person3)->experience ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Division</td>
                            <td>{{ $person1->division ? $person1->divisionlist["name"] : '-' }}</td>
                            <td>{{ optional($person2)->division ? optional($person2->divisionlist)["name"] : '-' }}</td>
                            <td>{{ optional($person3)->division ? optional($person3->divisionlist)["name"] : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Region</td>
                            <td>{{ $person1->region ? $person1->regionlist["name"] : '-' }}</td>
                            <td>{{ optional($person2)->region ? optional($person2->regionlist)["name"] : '-' }}</td>
                            <td>{{ optional($person3)->region ? optional($person3->regionlist)["name"] : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Specific Skill</td>
                            <td>{{ $person1->specific_skill ?? '-' }}</td>
                            <td>{{ optional($person2)->specific_skill ?? '-' }}</td>
                            <td>{{ optional($person3)->specific_skill ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Sallary</td>
                            <td>{{ $person1->sallary ?? '-' }}</td>
                            <td>{{ optional($person2)->sallary ?? '-' }}</td>
                            <td>{{ optional($person3)->sallary ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Achievements</td>
                            <td>{{ $person1->achievements ?? '-' }}</td>
                            <td>{{ optional($person2)->achievements ?? '-' }}</td>
                            <td>{{ optional($person3)->achievements ?? '-' }}</td>
                        </tr>
                        </tbody>
                    </table>
</div>

<script>
    function submitCompare() {
        document.getElementById('compareForm').submit();
    }
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
@endsection
