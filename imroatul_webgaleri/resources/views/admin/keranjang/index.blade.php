@extends('admin.layouts.main')

@section('content')
<?php 
use App\Models\Vkeranjang;
use App\Models\Vdetail;

?>
<div class="row">
    <div class="col-lg-12">

  

        @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @elseif(session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div
          @elseif(session()->has('ada'))
          <div class="alert alert-secondary alert-dismissible fade show" role="alert">
            {{ session('ada') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div
        @endif
<div class="card">
  <table>
      <tr>
          <td><h5 class="card-header">Table Keranjang</h5></td>
      </tr>
  </table>
  
 
  <div class="container table-responsive text-nowrap">
    <form action="/transaksi/store" method="POST">
    @csrf
    <table class="table">
      <thead>
        <tr>
          <th>No.</th>
          <th>Nama</th>
          <th>Gambar</th>
          <th>Subtotal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php 
            $keranjang = Vkeranjang::where('id_pemilik_keranjang', auth()->user()->id)
            ->groupBy('id_pemilik_barang')->orderBy('id', 'desc')->get();
            $total = 0;

            ?>
          @foreach ($keranjang as $row)
          <?php 
          $idPemilikBarang = $row->id_pemilik_barang;
          ?>
          <tr>
            <td>
                Toko : <input type="hidden" name="pemilikBarang" value="{{ $row->id_pemilik_barang }}">{{ $row->produk->user->name }}
            </td>
          </tr>
          <?php 
          $keranjang1 = Vkeranjang::where('id_pemilik_keranjang', auth()->user()->id)
            ->where('id_pemilik_barang', $idPemilikBarang)->orderBy('id', 'desc')->get();
          ?>
          @foreach ($keranjang1 as $row1)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td><input type="hidden" name="produk_id" value="{{ $row1->produk_id }}"><a href="/produk/{{ $row1->slug }}" class="text-dark">{{ $row1->nama_produk }}</a></td>
          <td><img src="{{ asset('storage/'.$row1->image ) }}" alt="" width="200px"></td>
          <td><input type="hidden" value="{{ $row1->subtotal }}" name="subtotal">Rp. {{ number_format($row1->subtotal) }}</td>
          <td>
              <button class="btn btn-sm btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus?')"><a href="{{ route('deltkeranjang',$row1->id) }}" class="text-white">Delete</a></button></td>
        </tr>
        <?php 
        $cek = Vdetail::where('produk_id', $row1->produk_id)->get()->count();
        $biaya = 20000;
        $total = $biaya + $row1->subtotal;
        ?>
        @endforeach
        <tr>
            <td colspan="2"></td>
            <td>
              Biaya Admin : Rp. <input type="number" readonly name="total" value="{{ $biaya }}">
              <input type="hidden" readonly name="idPemilikKeranjang" value="{{ $row->id_pemilik_keranjang }}">
            </td>
            <td>
              Total : Rp. <input type="number" readonly name="total" value="{{ $total }}">
            <input type="hidden" name="tgl_jual" value="{{ date('Y-m-d') }}">
            </td>
            <td><button class="btn btn-warning" type="submit">Check Out</button></td>
        </tr>
        @endforeach
      </tbody>
    </table>
</form>
  </div>
</div>
</div>
</div>
@endsection