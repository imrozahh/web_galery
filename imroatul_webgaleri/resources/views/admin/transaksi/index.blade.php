@extends('admin.layouts.main')

@section('content')
<?php 
// use App\Models\Vdetail;
use App\Models\Vdetail;
use App\Models\Ulasan;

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
    @if (auth()->user()->level == 'user')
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
            $detail = Vdetail::where('id_pemilik_transaksi', auth()->user()->id)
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
          $detail1 = Vdetail::where('id_pemilik_transaksi', auth()->user()->id)
            ->where('penjualan_id', $id_penjualan)->get();
            $cek = Ulasan::where('produk_id', $row->produk_id)->where('user_id', auth()->user()->id)->get();
          ?>
          @foreach ($detail1 as $row1)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $row1->nama_produk }}</td>
          <td><img src="{{ asset('storage/'.$row1->image ) }}" alt="" width="200px"></td>
          <td><input type="hidden" value="{{ $row1->subtotal }}" name="subtotal">Rp. {{ number_format($row1->subtotal) }}</td>
        </tr>
        @endforeach
        @if ($row->status == 'belum bayar')
        <tr>
            <td>
                Status : {{ $row->status }}
            </td>
            <td></td>
            <td><a href="/penjualan/{{ $row->id }}" class="text-white"><button class="btn btn-danger" onclick="return confirm('Apakah anda yakin membatalkan pesanan?')">Batal</button></a></td>
            <td>
                <a href="/pembayaran/{{ $row->penjualan_id }}" class="text-white">
                <button class="btn btn-info" onclick="return confirm('Ingin melakukan pembayaran?')">Bayar</button></a>
            </td>
        </tr>
        @elseif($row->status == 'proses kirim')
        <tr>
            <td>
                Status : {{ $row->status }}
            </td>
            <td colspan="2">Cek di email anda</td>
        </tr>
        @elseif($row->status == 'selesai')
        <tr>
          <td>
            Status : {{ $row->status }}
          </td>
          <td colspan="2"></td>
          @if ($cek->count() <= 0)
          <td>
            <a href="/ulasan/{{ $row->produk_id }}" class="text-white">
              <button class="btn btn-warning" onclick="return confirm('Ingin memberi ulasan?')">Beri nilai</button></a>
          </td>
          @elseif($cek->count() > 0)
             <td>Terima kasih</td> 
          @endif
          
        </tr>
        
        @elseif($row->status == 'proses kirim')
        <tr>
          <td>
              Status : {{ $row->status }}
          </td>
          <td>
              Periksa email anda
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
    @elseif(auth()->user()->level == 'admin')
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
        @foreach ($admin as $row)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $row->nama_produk }}</td>
          <td><img src="{{ asset('storage/'.$row->image ) }}" alt="" width="200px"></td>
          <td><input type="hidden" value="{{ $row->subtotal }}" name="subtotal">Rp. {{ number_format($row->subtotal) }}</td>
        </tr>
        @if($row->status == 'konfirmasi')
        <tr>
          <td>
            Status : {{ $row->status }}
        </td>
        <td>
          <a href="/view/{{ $row->penjualan_id }}" class="text-white">
            <button class="btn btn-info">View Bayar</button></a>
        </td>
        <td>
          <form action="/editstatus/{{ $row->penjualan_id }}">
            @csrf
        <input type="hidden" name="status" value="batal">
        <button class="btn btn-warning" type="submit">Tolak Transaksi</button>
        </form>
        </td>
        <td>
            <form action="/editstatus/{{ $row->penjualan_id }}">
                @csrf
            <input type="hidden" name="status" value="sudah bayar">
            <button class="btn btn-warning" type="submit">Konfirmasi</button>
            </form>
        </td>
        </tr>
        @elseif($row->status == 'batal')
        <tr>
            <td>
              <i>Transaksi dibatalkan admin</i>
            </td>
        </tr>
        @elseif($row->status == 'proses kirim')
        <tr>
            <td>
                Status : {{ $row->status }}
            </td>
            <td colspan="2">
              <a href="/viewkirim/{{ $row->penjualan_id }}" class="text-white">
                <button class="btn btn-info">View Pengiriman</button></a>
            </td>
            <td>
              <form action="/editstatus/{{ $row->penjualan_id }}">
                @csrf
            <input type="hidden" name="status" value="selesai">
            <button class="btn btn-warning" type="submit">Pesanan diterima</button>
            </form>
            </td>
        </tr>
        @else
        <tr>
          <td>
            {{ $row->status }}
          </td>
        </tr>
        @endif
        @endforeach
      </tbody>
    </table>
    @endif
  </div>
</div>
</div>
</div>


@endsection