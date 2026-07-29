@extends('layouts.main')

@section('content')
<?php 
use App\Models\Vdetail;
use App\Models\Ulasan;
use App\Models\Vulasan;


?>
<div class="container row mt-5 ">
    
</div>
<div class="container mt-3">
    @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <b>{{ session('success') }}</b>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      @elseif(session()->has('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <b>{{ session('error') }}</b>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div
      @elseif(session()->has('ada'))
      <div class="alert alert-info  alert-dismissible fade show" role="alert">
        <b>{{ session('ada') }}</b>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div
    @endif
    <header class="blog-header lh-1 py-3">
     
    </header>
  @foreach ($produk as $row)
      
  <?php 
  $sql = Vulasan::where('id_pemilik_barang', $row->user_id)->get();
   $suka = 0;
   $tdksuka = 0;
    foreach ($sql as $row1) {
      $suka = $suka+$row1['suka'];
     $tdksuka = $tdksuka+$row1['tidaksuka'];
   }
  ?>
  <main class="container">
    <div class="p-4 p-md-5 mb-4 rounded text-bg-dark" style="background-image: url({{ asset('storage/'.$row->image) }});width: 700px; height: 300px;background-size:cover;">
      <div class="col-md-6 px-0">
        <h1 class="display-4 fst-italic">AGASTUR <br>GALLERY</h1>
        <p class="lead my-3"></p>
        <p class="lead mb-0"></p>
      </div>
    </div>
  
  
  
    <div class="row g-5">
      <div class="col-md-8">
       
  
        <article class="blog-post">
          <h2 class="blog-post-title mb-1">{{ $row->nama_produk }}</h2>
          <p class="blog-post-meta">Rp. {{ number_format($row->harga) }}</p>
          <p class="blog-post-meta">Toko : {{ $row->user->name }}</p>
          <p class="card-text"><i class="fa fa-thumbs-up" aria-hidden="true"></i> {{ $suka }}</p>
          <p class="card-text"><i class="fa fa-thumbs-down" aria-hidden="true"></i> {{ $tdksuka }}</p>
          <p>{{ $row->deskripsi }}</p>
          
  
     <a href="/produks" class="text-white d-box d-inline"><button class="btn btn-danger">Back</button></a>
     <?php 
     $cek = Vdetail::where('produk_id', $row->id)->where('status', '!=', 'batal')->get()->count();
     $sql = Ulasan::where('produk_id', $row->id)->get();
     ?>
     @auth
     <?php 
     $cek1 = Ulasan::where('produk_id', $row->id)->where('user_id', auth()->user()->id)->get();
     
     ?>
     @if (auth()->user()->level == 'user')
         
     
        @if ($cek > 0)
      <button class="btn btn-warning">Sold Out</button>
        @elseif($cek <= 0)
            <form action="/keranjang/store" class="d-inline" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                <input type="hidden" name="produk_id" value="{{ $row->id }}">
                <input type="hidden" name="subtotal" value="{{ $row->harga }}">
                <button class="btn btn-warning d-inline" type="submit">Add Cart</button>
            </form>
        @endif
        @endif
        @if ($cek1->count() > 0)
            <form action="/ulasan/store" class="d-block mt-3" method="POST">
              @csrf
              <table>
                <tr>
                  <td>Ulasan : </td>
                  <td>
                   <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                   <input type="hidden" name="produk_id" value="{{ $row->id }}">
                   <textarea name="ulasan"></textarea>
                  </td>
                </tr>
                <tr>
                  <td>
                    <input type="radio" name="suka" value="suka"> Suka
                  </td>
                  <td>
                    <input type="radio" name="suka" value="tdksuka"> Tidak Suka
                  </td>
                </tr>
              </table>
              <button class="btn btn-warning d-block" type="submit">Send</button>
          </form>
          @elseif($cek1->count() <= 0)
             <table class="mt-5">
              <tr><td><h3>Penilaian : </h3></td></tr>
              @foreach ($sql as $data)
              <tr>
                <td><span>{{ $data->user->name }}</span></td> <td>: {{ $data->ulasan }}</td>
              </tr>
              @endforeach
            </table> 
          @endif
    
      @else
      
      <a href="/login" class="text-white d-inline"><button class="btn btn-warning">Add Cart</button></a>
      <table class="mt-5">
        <tr><td><h3>Penilaian : </h3></td></tr>
        @foreach ($sql as $data)
        <tr>
          <td><span>{{ $data->user->name }}</span></td> <td>: {{ $data->ulasan }}</td>
        </tr>
        @endforeach
      </table> 
    @endauth
      </div>
  
      
    </div>
  
  </main>
  @endforeach
  </div>
@endsection