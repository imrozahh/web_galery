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
          <td><h5 class="card-header">Table User</h5></td>
          {{-- <td><a href="form-layouts-horizontal.html" class="text-white"><button class="btn btn-primary btn-sm">Tambah</button></a></td> --}}
          
      </tr>
  </table>
  
 
  <div class="container table-responsive text-nowrap">
    <table id="myTable" class="table">
      <thead>
        <tr>
          <th>No.</th>
          <th>Nama</th>
          <th>No. Telp</th>
          <th>Alamat</th>
          <th>Level</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
          @foreach ($user as $row)
              
         
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $row->name }}</td>
          <td>{{ $row->notelp }}</td>
          <td>{{ $row->alamat }}</td>
          <td>{{ $row->level }}</td>
          <td>
              @if ($row->level == 'user')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus?')"><a href="{{ route('deltUser', $row->id) }}" class="text-white">Delete</a></button>
                  
              @endif
            </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</div>
</div>
@endsection