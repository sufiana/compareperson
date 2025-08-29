@extends('layouts/master')
@section('title','User Verifikator Sekolah')
<style>
    .row {
        margin-top: -5px;
    }
    .is-invalid {
        border: 1px solid red !important;
        background-color: #ffecec;
    }
</style>
@section('content')

<div class="row">
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li><a href=""><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href=""><i class="fa fa-list"></i> Data @yield('title')</a></li>
            <li class="active">@yield('title')</li>
        </ol>
        <h1>Tambah @yield('title')</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="main-box clearfix">
            <div class="main-box-body clearfix">
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="main-box-body clearfix" style="padding: 20px">
                    <form action="{{ route('prima.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div id="myWizard" class="wizard">
                        <div class="wizard-inner">
                            <ul class="steps">
                                <li data-target="#step1" class="active"><span class="badge badge-primary">1</span>Data Pribadi<span class="chevron"></span></li>
                                <li data-target="#step3"><span class="badge">2</span>Data Pendidikan dan Keahlian<span class="chevron"></span></li>
                                <li data-target="#step4"><span class="badge">3</span>Data Kepegawaian<span class="chevron"></span></li>
                            </ul>
<!--                            <div class="actions">-->
<!--                                <button type="button" class="btn btn-secondary btn-mini btn-prev"> <i class="icon-arrow-left"></i>Prev</button>-->
<!--                                <button type="button" class="btn btn-success btn-mini btn-next" data-last="Finish">Next<i class="icon-arrow-right"></i></button>-->
<!--                            </div>-->
                        </div>
                        <div class="step-content">
                            <div class="step-pane active" id="step1">
                                <br />
                                <h4>Data Pribadi</h4>
                                <br />
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2"> Nama <span class="wajib"></span></label>
                                                <input type="text" class="form-control form-control-sm" id="name" name="name" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Jenis Kelamin <span class="wajib"></span></label>
                                                <select class="form-control form-control-sm" id="gender" name="gender" required>
                                                    <option value="" disabled selected> Pilih Jenis Kelamin</option>
                                                    @foreach($gender as $j)
                                                    <option value="{{ $j->id }}" {{(old('gender') == $j->id?'selected':'')}}>{{$j->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">NIK</label>
                                                <input type="text" id="nik" name="nik" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">NPWP</label>
                                                <input type="text" id="npwp" name="npwp" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Tempat Lahir</label>
                                                <input type="text" class="form-control form-control-sm" id="place_birth" name="place_birth" >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Tanggal Lahir</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                    <input type="text" id="date_birth" name="date_birth" class="form-control form-control-sm datepicker" data-date-format="DD/MMM/YYYY" type="date" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Alamat</label>
                                                <input type="text" class="form-control form-control-sm" id="address" name="address" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Hobi</label>
                                                <input type="text" id="hobby" name="hobby" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Status Pernikahan</label>
                                                <select name="marital_status" id="marital_status" class="form-control select2 select2-sm" required>
                                                    <option value=""  disabled selected>== Pilih Status Pernikahan ==</option>
                                                    @foreach ($marital as $mrtl)
                                                    <option value="{{ $mrtl->id }}" {{(old('marital_status') == $mrtl->id?'selected':'')}}>{{$mrtl->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Jumlah Tanggungan</label>
                                                <input type="text" id="number_of_dependents" name="number_of_dependents" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Agama</label>
                                                <select name="religion" id="religion" class="form-control select2 select2-sm" required>
                                                    <option value=""  disabled selected>== Pilih Agama ==</option>
                                                    @foreach ($religion as $rel)
                                                    <option value="{{ $rel->id }}" {{(old('religion') == $rel->id?'selected':'')}}>{{$rel->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <label class="col-md-12">Foto</label>
                                            <input type="file" id="photo" name="photo" accept="image/*" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group d-flex justify-content-center mt-3">
                                    <button type="button" class="btn btn-success btn-next">
                                        Next <i class="icon-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="step-pane" id="step3">
                                <br />
                                <h4>Data Pendidikan dan Keahlian</h4>
                                <br />
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Jenjang Pendidikan</label>
                                                <select name="education" id="education" class="form-control select2 select2-sm" required>
                                                    <option value=""  disabled selected>== Pilih Jenjang Pendidikan ==</option>
                                                    @foreach ($education as $e)
                                                    <option value="{{ $e->id }}" {{(old('education') == $e->id?'selected':'')}}>{{$e->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">IPK</label>
                                                <input type="text" id="gpa" name="gpa" class="form-control form-control-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label class="col-md-12">Keahlian Khusus</label>
                                                <textarea class="form-control" id="specific_skill" name="specific_skill" rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label class="col-md-12">Prestasi</label>
                                                <textarea class="form-control" id="achievements" name="achievements" rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group d-flex justify-content-center gap-2 mt-3">
                                    <button type="button" class="btn btn-secondary btn-prev">
                                        <i class="icon-arrow-left"></i> Prev
                                    </button>
                                    <button type="button" class="btn btn-success btn-next" style="margin-left: 10px;">
                                         <i class="icon-arrow-right"></i> Next
                                    </button>
                                </div>
                            </div>

                            <div class="step-pane" id="step4">
                                <br />
                                <h4>Data Kepegawaian</h4>
                                <br />
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Status Karyawan</label>
                                                <select name="status_employe" id="status_employe" class="form-control select2 select2-sm" required>
                                                    <option value=""  disabled selected>== Pilih Status Karyawan ==</option>
                                                    @foreach ($employee as $emply)
                                                    <option value="{{ $emply->id }}" {{(old('status_employe') == $emply->id?'selected':'')}}>{{$emply->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <label class="col-md-12">Tanggal Bergabung</label>
                                            <div class="form-group col-md-5">
                                                <input type="text" id="start_date" name="start_date" class="form-control form-control-sm datepicker" data-date-format="DD/MMM/YYYY" type="date" required>
                                            </div>
                                            <div class="form-group col-md-2 d-flex align-items-center justify-content-center">
                                                <span class="badge badge-secondary badge-large">s/d</span>
                                            </div>

                                            <div class="form-group col-md-5">
                                                <input type="text" id="end_date" name="end_date" class="form-control form-control-sm" placeholder="End Date">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Jabatan</label>
                                                <select name="profession" id="profession" class="form-control select2 select2-sm" required>
                                                    <option value=""  disabled selected>== Pilih Jabatan ==</option>
                                                    @foreach ($profession as $pr)
                                                    <option value="{{ $pr->id }}" {{(old('profession') == $pr->id?'selected':'')}}>{{$pr->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <label class="col-md-12">Sallary</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">Rp.</div>
                                                </div>
                                                <input type="text" class="form-control" id="exampleAppPre">
                                                <div class="input-group-append">
                                                    <div class="input-group-text">.00</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Divisi</label>
                                                <select name="division" id="division" class="form-control select2 select2-sm" required>
                                                    <option value=""  disabled selected>== Pilih Divisi ==</option>
                                                    @foreach ($divisi as $dv)
                                                    <option value="{{ $dv->id }}" {{(old('division') == $dv->id?'selected':'')}}>{{$dv->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <label class="col-md-12">Region</label>
                                            <select name="region" id="region" class="form-control select2 select2-sm" required>
                                                <option value=""  disabled selected>== Pilih Region ==</option>
                                                @foreach ($region as $reg)
                                                <option value="{{ $reg->id }}" {{(old('region') == $reg->id?'selected':'')}}>{{$reg->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Job Desc</label>
                                                <textarea class="form-control" id="job_desc" name="job_desc" rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label for="datepickerDateComponent2">Pengalaman</label>
                                                <textarea class="form-control" id="experience" name="experience" rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group d-flex justify-content-center mt-3">
                                    <button type="button" class="btn btn-secondary btn-prev"><i class="icon-arrow-left"></i> Prev</button>
                                    <button type="submit" class="btn btn-primary" style="margin-left: 20px;">Simpan</button>
                                </div>
                            </div>
                        </div>
                </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/themes') }}/components/cselect2/select2.min.css">
<link rel="stylesheet" href="{{ asset('assets/themes') }}/components/bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/themes') }}/css/compiled/wizard.css" />

@endsection

@section('js')
<script src="{{ asset('assets/themes') }}/components/cselect2/select2.min.js"></script>

<script src="{{ asset('assets/themes') }}/components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<script src="{{ asset('assets/themes') }}/components-custom/ckeditor/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad"></script>
<script src="{{ asset('assets/themes') }}/components-custom/wizard/wizard.js"></script>

<script>

    $(function($) {
        $('#myWizard').wizard();

        $('#date_birth').datepicker({
            format: 'dd-M-yyyy',
            autoclose: true
        });

        $('#start_date').datepicker({
            format: 'dd-M-yyyy',
            autoclose: true
        });

        $('#end_date').datepicker({
            format: 'dd-M-yyyy',
            autoclose: true
        });

        $('#date_birth').datepicker({
            format: 'dd-M-yyyy',
            autoclose: true
        });

        $('#start_date').datepicker({
            format: 'dd-M-yyyy',
            autoclose: true
        });

        $('#end_date').datepicker({
            format: 'dd-M-yyyy',
            autoclose: true
        });

        // intercept tombol NEXT
        $('.btn-next').on('click', function () {
            let $currentStep = $(this).closest('.step-pane'); // cari step aktif
            let isValid = true;

            $currentStep.find('[required]').each(function () {
                if (!$(this).val() || $(this).val() === '') {
                    $(this).addClass('is-invalid'); // kasih efek merah
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (isValid) {
                $('#myWizard').wizard('next'); // pindah step kalau valid
            } else {
                alert('Harap lengkapi semua field wajib di step ini sebelum lanjut.');
            }
        });

        // tombol PREV tetap normal
        $('.btn-prev').on('click', function () {
            $('#myWizard').wizard('previous');
        });
    });

</script>




@endsection
