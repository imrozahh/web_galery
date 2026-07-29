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
          <td><h5 class="card-header">Table Bank</h5></td>
          <td><button
            type="button"
            class="btn btn-primary btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#basicModal"
          >
            Tambah
          </button></td>
          
      </tr>
  </table>
  
 
  <div class="container table-responsive text-nowrap">
    <table id="myTable" class="table">
      <thead>
        <tr>
          <th>No.</th>
          <th>Nama</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
          @foreach ($bank as $row)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $row->jenis_bank }}</td>
          <td>
            
              <button class="btn btn-sm btn-danger"><a href="{{ route('deltBank',$row->id) }}" onclick="return confirm('Apakah anda yakin ingin menghapus?')" class="text-white">Delete</a></button></td>
        </tr>


        <div class="col-lg-4 col-md-6">
          <small class="text-light fw-semibold"></small>
          <div class="mt-3">
            <!-- Button trigger modal -->
            
        
            <!-- Modal -->
            <div class="modal fade" id="basicModal{{ $row->id }}" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel1">Edit Bank</h5>
                    <button
                      type="button"
                      class="btn-close"
                      data-bs-dismiss="modal"
                      aria-label="Close"
                    ></button>
                  </div>
                  <form id="formAuthentication" class="mb-3" action="/bank/{{ $row->id }}" method="POST" enctype="multipart/form-data">
                  <div class="modal-body">
                          @csrf
                          @method('put')
                      <div class="row mb-2">
                      <div class="col">
                        <label for="email" class="form-label">Jenis Bank</label>
                          <input type="text" value="{{ $row->jenis_bank }}" required class="form-control" id="basic-default-name" name="jenis_bank" placeholder="... " />
                        </div>
                      </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                      Close
                    </button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                  </div>
              </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</div>
</div>


<div class="col-lg-4 col-md-6">
  <small class="text-light fw-semibold"></small>
  <div class="mt-3">
    <!-- Button trigger modal -->
    

    <!-- Modal -->
    <div class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel1">Tambah Bank</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <form id="formAuthentication" class="mb-3" action="/bank/store" method="POST" enctype="multipart/form-data">
          <div class="modal-body">
                  @csrf
                  <div class="row mb-2">
              <div class="col">
                <label for="email" class="form-label">Jenis Bank</label>
                  <input type="text" required class="form-control" id="basic-default-name" name="jenis_bank" placeholder="... " />
                </div>
                  </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              Close
            </button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
      </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection