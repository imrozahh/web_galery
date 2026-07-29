@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-lg-12">

        
      <div class="card content-left">
        <div class="card-header">
          <h1 class="text-center">SELAMAT DATANG!!</h1>
          <h3 class="text-center">DI HALAMAN ADMIN AGASTUR GALLERY</h3>
          <h3 class="text-center">{{ auth()->user()->name }}</h3>
        </div>
        <div class="card-body">
          <img src="{{ asset('images/galeri30.jpg') }}" width="100%" alt="">
        </div>
      </div>
    </div>
  </div>
@endsection