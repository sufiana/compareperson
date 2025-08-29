@extends('layouts/master')
@section('title','Dashboard')
@section('css')
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-12">
                <div id="content-header" class="clearfix">
                    <div class="float-left">
                        <ol class="breadcrumb">
                            <li><a href="#">Home</a></li>
                            <li class="active"><span>Dashboard</span></li>
                        </ol>
                        <h1>Dashboard</h1>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            @foreach($person as $i)
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="main-box clearfix profile-box-contact">
                    <div class="main-box-body clearfix">
                        <div class="profile-box-header gray-bg clearfix">
                            <img src="img/samples/kunis-300.jpg" alt="" class="profile-img img-fluid">
                            <h2><a href="{{ route('show', ['id' => $i->id]) }}" style="color: white">{{ $i->name }}</a></h2>
                            <div class="job-position">
                                Actress
                            </div>
                            <ul class="contact-details">
                                <li>
                                    <i class="fa fa-map-marker"></i> San Francisco
                                </li>
                                <li>
                                    <i class="fa fa-envelope"></i> mila@kunis.com
                                </li>
                                <li>
                                    <i class="fa fa-phone"></i> (823) 321-0192
                                </li>
                            </ul>
                        </div>
                        <div class="profile-box-footer clearfix">
                            <a href="#">
                                <span class="value">44</span>
                                <span class="label">Usia</span>
                            </a>
                            <a href="#">
                                <span class="value">91</span>
                                <span class="label">Tahun Pengalaman</span>
                            </a>
                            <a href="#">
                                <span class="value">3</span>
                                <span class="label">Prestasi</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>



    </div>



@endsection

@section('js')
@endsection
