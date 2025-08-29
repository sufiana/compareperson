@extends('layouts/master')
@section('title','Detail Person')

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
                <h1>Lihat Data @yield('title') #{{$model->id}}</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="main-box clearfix profile-box-contact">
                    <div class="main-box-body clearfix">
                        <div class="profile-box-header gray-bg clearfix" >
                            @if(optional($person)->photo && file_exists(public_path('foto/' . $person->photo)))
                            <img src="{{ asset('foto/' . $person->photo) }}" alt=""  class="profile-img img-fluid">
                            @endif
                            <h2>{{$model->name}}</h2>
                            <div class="job-position">

                            </div>
                            <ul class="contact-details">
                                <li>
                                    <i class="fa fa-calendar"></i> Divisi : {{ $person->division ? $person->divisionlist["name"] : '-' }}
                                </li>
                                <li>
                                    <i class="fa fa-percent"></i> Region : {{ $person->region ? $person->regionlist["name"] : '-' }}
                                </li>
                                <li>
                                    <i class="fa fa-envelope-open-o"></i> Pendidikan  : {{ $person->education ? $person->educationlist["name"] : '-' }}
                                </li>
                            </ul>
                            <br/>

                            <div class="form-group d-flex justify-content-center">
                                <a href="{{ route('person.compare', ['idPerson1' => $model->id]) }}"
                                   class="btn btn-primary">
                                    COMPARE
                                </a>
                            </div>
                        </div>

                        <div class="profile-box-footer clearfix" style="border-bottom: solid 1px #90a4ae">
                            <a href="#">
                                <span class="value">
                                    @if(!empty($person->date_birth))
                                            {{ \Carbon\Carbon::parse($person->date_birth)->age }} Tahun
                                            @else
                                            -
                                            @endif
                                </span>
                                <span class="label">Usia</span>
                            </a>
                            <a href="#">
                                <span class="value">912</span>
                                <span class="label">Tahun Pengalaman</span>
                            </a>
                            <a href="#">
                                <span class="value">83</span>
                                <span class="label">Jumlah Achievments</span>
                            </a>
                        </div>

                        <div class="main-box-body clearfix">
                            <div class="table-responsive">
                                <table id="compare-table" class="table table-striped table-hover">
                                    <tbody>
                                    <tr>
                                        <td>Nama</td>
                                        <td>{{ $person->name }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Alamat</td>
                                        <td>{{ $person->address }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>Tempat Lahir</td>
                                        <td>{{ $person->place_birth }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Lahir</td>
                                        <td>{{ $person->date_birth }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>Usia</td>
                                        <td>
                                            @if(!empty($person->date_birth))
                                            {{ \Carbon\Carbon::parse($person->date_birth)->age }} Tahun
                                            @else
                                            -
                                            @endif
                                        </td>
                                        <td></td>
                                        <td></td>

                                    </tr>
                                    <tr>
                                        <td>Jenis Kelamin</td>
                                        <td>{{ $person->gender ? $person->genderlist["name"] : '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Pendidikan</td>
                                        <td>{{ $person->education ? $person->educationlist["name"] : '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>IPK</td>
                                        <td>{{ $person->gpa }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Hobby</td>
                                        <td>{{ $person->hobby ?? '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Status Pernikahan</td>
                                        <td>{{ $person->marital_status ? $person->statusmaritallist["name"] : '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Jumlah Tanggungan</td>
                                        <td>{{ $person->number_of_dependents ?? '0' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>NIK</td>
                                        <td>{{ $person->nik }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>NPWP</td>
                                        <td>{{ $person->npwp }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Agama</td>
                                        <td>{{ $person->religion ? $person->religionlist["name"] : '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Status Karyawan</td>
                                        <td>{{ $person->status_employe ? $person->employelist["name"] : '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Mulai Bekerja</td>
                                        <td>{{ $person->start_date }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>End Date</td>
                                        <td>{{ $person->end_date }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Job Desc</td>
                                        <td>{{ $person->job_desc }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Jabatan</td>
                                        <td>{{ $person->profession ? $person->professionlist["name"] : '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Pengalaman</td>
                                        <td>{{ $person->experience }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Divisi</td>
                                        <td>{{ $person->division ? $person->divisionlist["name"] : '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Region</td>
                                        <td>{{ $person->region ? $person->regionlist["name"] : '-' }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Specific Skill</td>
                                        <td>{{ $person->specific_skill }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Sallary</td>
                                        <td>{{ $person->sallary }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>Achievements</td>
                                        <td>{{ $person->achievements }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endsection

@section('js')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
{{-- Select2 JS --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#compare-select').select2();

        let compareCount = 0;
        const maxCompare = 3;

        $('#compare-select').on('change', function() {
            if (!this.value) return;

            if (compareCount >= maxCompare) {
                alert('Maksimal 3 pembanding.');
                return;
            }

            $.ajax({
                url: "{{ route('person.compare') }}",
                type: "POST",
                data: {
                    id: this.value,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    compareCount++;

                    // Tambahkan kolom header baru
                    $('#compare-table thead tr').append('<th>'+res.name+'</th>');

                    // Loop field di tbody
                    Object.keys(res).forEach(function(key) {
                        let row = $('#compare-table tbody tr').filter(function() {
                            return $(this).find('td:first').text().toLowerCase() === key.toLowerCase();
                        });

                        if (row.length) {
                            if (key === 'photo') {
                                row.append('<td><img src="/storage/'+res.photo+'" width="80"></td>');
                            } else {
                                row.append('<td>'+ (res[key] ?? '-') +'</td>');
                            }
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
