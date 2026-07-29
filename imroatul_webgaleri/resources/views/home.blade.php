@extends('layouts.main')

@section('content')
<header class="header-2">
    <div class="page-header min-vh-75 relative" style="background-image: url('../images/galeri11.jpg')">
      <span class="mask bg-gradient-primary opacity-4"></span>
      <div class="container">
        <div class="row">
          <div class="col-lg-7 text-center mx-auto">
            <h1 class="text-white pt-3 mt-n5">AGASTUR GALLERY</h1>
            <!-- {{-- <p class="lead text-white mt-3">Free & Open Source Web UI Kit built over Bootstrap 5. <br/> Join over 1.6 million developers around the world. </p> --}} -->
          </div>
        </div>
      </div>
    </div>
  </header>
  
  <div class="card card-body blur shadow-blur mx-3 mx-md-4 mt-n6">
    
    
    <section class="pt-3 pb-4" id="count-stats">
        <div class="container">
          <div class="row">
            <div class="col-lg-9 mx-auto py-3">
              <div class="row">
                {{-- @foreach ($produk as $produk) --}}
                <div class="col-md-6">
                  <div class="p-3">
                    <div class="card shadow-sm">
                      {{-- <img class="bd-placeholder-img card-img-top" src="{{ asset('watermarked-image3.jpg') }}" width="100%" height="225px" alt=""> --}}
                      <div class="card-body">
                        <p class="card-text"><i>Untaian keindahan kuabadikan melalui foto-foto ini. Betapa indahnya momen ini yang tak bisa terulang lagi.</i></p>
                        
                      </div>
                    </div>
  
                  </div>
                </div>
                {{-- @endforeach --}}
                <div class="col-md-6">
                  <div class="p-3">
                    <div class="card shadow-sm">
                      {{-- <img class="bd-placeholder-img card-img-top" src="{{ asset('watermarked-image3.jpg') }}" width="100%" height="225px" alt=""> --}}
                      <div class="card-body">
                        <p class="card-text"><i>Kisah ini bermualai denganmu dan akan berakhir denganmu juga.</i></p>
                        
                      </div>
                    </div>
  
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
@endsection