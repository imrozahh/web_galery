@extends('admin.layouts.main')

@section('content')
<?php 
// use App\Models\Vdetail;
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
          <td><h5 class="card-header">Table Transaksi</h5></td>
      </tr>
  </table>
  
 
  <div class="container table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>No.</th>
          <th>Nama</th>
          <th>Gambar</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php 
            $detail = Vdetail::where('id_pemilik_barang', auth()->user()->id)
            ->groupBy('penjualan_id')->orderBy('id', 'desc')->get();
            ?>
          @foreach ($detail as $row)
          <?php 
          $id_penjualan = $row->penjualan_id;
          ?>
          <tr>
            <td>
                Penjualan : {{ $row->penjualan_id }}
            </td>
          </tr>
          <?php 
          $detail1 = Vdetail::where('id_pemilik_barang', auth()->user()->id)
            ->where('penjualan_id', $id_penjualan)->get();
          ?>
          @foreach ($detail1 as $row1)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $row1->nama_produk }}</td>
          <td><img src="{{ asset('storage/'.$row1->image ) }}" alt="" width="200px"></td>
          <td><input type="hidden" value="{{ $row1->subtotal }}" name="subtotal">Rp. {{ number_format($row1->subtotal) }}</td>
        </tr>
        @endforeach
        @if ($row->status == 'belum bayar' || $row->status == 'selesai')
        <tr>
            <td>
                Status : {{ $row->status }}
            </td>
            <td colspan="2"></td>
        </tr>
        @elseif($row->status == 'sudah bayar')
        <tr>
            <td>
                Status : {{ $row->status }}
            </td>
            <td></td>
            <td>
                <a href="/kirim/{{ $row->penjualan_id }}" class="text-white">
                <button class="btn btn-info" type="button">Bukti kirim</button></a>
            </td>
            <td>
                <a href="/send-email/{{ $row->penjualan_id }}" class="text-white">
                <button class="btn btn-primary" type="button" onclick="return confirm('Ingin mengirimkan gambar?')">Send via email</button></a>
            </td>
        </tr>
        @elseif($row->status == 'batal')
        <tr>
            <td>
                <i>Transaksi dibatalkan admin</i>
            </td>
        </tr>
        @else
        <tr>
          <td>
            Status : {{ $row->status }}
          </td>
        </tr>
        @endif
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</div>
</div>
@endsection