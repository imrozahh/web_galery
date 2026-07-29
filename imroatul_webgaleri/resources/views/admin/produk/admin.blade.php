@extends('admin.layouts.main')

@section('content')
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
          <td><h5 class="card-header">Table Produk</h5></td>
          <td>
            </td>
          
      </tr>
  </table>
  
 
  <div class="container table-responsive text-nowrap">
    <table id="myTable" class="table">
      <thead>
        <tr>
          <th>No.</th>
          <th>Nama</th>
          <th>Gambar</th>
          <th>Harga</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
          @foreach ($produk as $row)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td><a href="/produk/{{ $row->slug }}" class="text-dark">{{ $row->nama_produk }}</a></td>
          <td><img src="{{ asset('storage/'.$row->image ) }}" alt="" width="200px"></td>
          <td>Rp. {{ number_format($row->harga) }}</td>
          <td>
        
            @if ($row->status == 0)
                <a href="/edit/{{ $row->id }}" class="text-white"><button class="btn btn-info btn-sm">Upload</button></a>
            @endif
        </tr>
        </div>
        
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</div>
</div>

@endsection