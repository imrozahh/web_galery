@extends('layouts.main')

@section('content')
<?php 
use App\Models\Ulasan;
?>
<header class="header-2">
    <div class="page-header min-vh-75 relative" style="background-image: url('../images/galeri11.jpg')">
      <span class="mask bg-gradient-primary opacity-4"></span>
      <div class="container">
        <div class="row">
          <div class="col-lg-7 text-center mx-auto">
            <form action="/produks">
            <div class="input-group">
              <input type="text" placeholder="search berdasarkan nama produk..." name="search" value="{{ request('search') }}" class="form-control col-lg-6"
              style="height:40px;background-color:beige;">
              <button class="btn btn-danger" type="submit">Search</button>
            </div>
            </form>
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
                @foreach ($produk as $row)
                    
                
                <?php 
                  $image = imagecreatefromjpeg('storage/'.$row->image);
                  $watermark = imagecreatefrompng('images/watermark.png');
                              
                  $watermarkWidth = imagesx($watermark);
                  $watermarkHeight = imagesy($watermark);
                              
                  imagecopy($image, $watermark, 0, 0, 0, 0, $watermarkWidth, $watermarkHeight);
                              
                  imagejpeg($image, 'storage/'.$row->image);
                  
                  
                  ?>
                <div class="col-md-4">
                  <div class="p-3">
                    <div class="card shadow-sm">
                      <img class="bd-placeholder-img card-img-top" src="{{ asset('storage/'.$row->image) }}" width="100%" height="225px" alt="">
                      <div class="card-body">
                        <h4>{{ $row->nama_produk }}</h4>
                        <p class="card-text">Rp. {{ number_format($row->harga) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                          <div class="btn-group">
                            
                            <button type="button" class="btn btn-sm btn-outline-secondary"><a href="/detail/{{ $row->slug }}" class="text-dark"> View Detail</a></button>
                          </div>
                          
                        </div>
                      </div>
                    </div>
  
                  </div>
                </div>
                @endforeach
  
              </div>
            </div>
          </div>
        </div>
      </section>
@endsection