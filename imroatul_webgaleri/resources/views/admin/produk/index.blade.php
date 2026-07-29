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
          <td>@if (auth()->user()->level == 'user')
            <button
            type="button"
            class="btn btn-primary btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#basicModal"
          >
            Tambah
          </button>
          @endif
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
        
            @if (auth()->user()->level == 'user')
            <button
            type="button"
            class="btn btn-warning btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#basicModal{{ $row->id }}">
            Edit
          </button>
            @endif
            
              <button class="btn btn-sm btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus?')"><a href="{{ route('deltproduk',$row->id) }}" class="text-white">Delete</a></button></td>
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
                    <h5 class="modal-title" id="exampleModalLabel1">Edit produk</h5>
                    <button
                      type="button"
                      class="btn-close"
                      data-bs-dismiss="modal"
                      aria-label="Close"
                    ></button>
                  </div>
                  <form id="formAuthentication" class="mb-3" action="/produk/{{ $row->id }}" method="POST" enctype="multipart/form-data">
                  <div class="modal-body">
                          @csrf
                          @method('put')
                      <<div class="row mb-2">
                        <div class="col">
                    <label for="email" class="form-label">Jenis Kategori</label>
                      <select required name="kategori_id" class="form-control" id="">
                        <option value="{{ $row->kategori_id }}">{{ $row->kategori->nama_kategori }}</option>
                        @foreach ($kategori as $row1)
                        <option value="{{ $row1->id }}">{{ $row1->jenis_bank }}</option>
                        @endforeach
                      </select>
                    </div>
                  <div class="col">
                    <label for="email" class="form-label"></label>
                      <input type="hidden" value="{{ auth()->user()->id }}" required class="form-control" id="basic-default-name" name="user_id" placeholder="... " />
                    </div>
                      </div>
                  
                  <div class="row mb-2">
                    <div class="col">
                    <label for="email" class="form-label">Nama Produk</label>
                    <input
                      type="text"
                      class="form-control"
                      required
                      value="{{ $row->nama_produk }}"
                      name="nama_produk"
                      placeholder="Enter..."
                      autofocus
                    />
                  </div>
                  <div class="col">
                      <label for="email" class="form-label">Slug</label>
                      <input
                        type="text"
                        class="form-control"
                        required
                        name="slug"
                        value="{{ $row->slug }}"
                        placeholder="Enter your slug"
                        autofocus
                      />
                    </div>
                  <div class="col">
                    <label for="email" class="form-label">Foto</label>
                    <input type="hidden" name="OldImage" value="{{ $row->image }}">
                    <input
                      type="file"
                      class="form-control"
                      name="image"
                      autofocus
                    />
                  </div>
                </div>
                  <div class="mb-2">
                      <label for="email" class="form-label">Harga</label>
                      <input
                        type="number"
                        class="form-control"
                        required
                        name="harga" min="0"
                        placeholder="Enter..."
                        value="{{ $row->harga }}"
                        autofocus
                      />
                    </div>
                    <div class="mb-2">
                      <label for="email" class="form-label">Deskripsi</label>
                      <textarea type="text" value="{{ $row->deskripsi }}" required name="deskripsi" id="alamat" class="form-control" cols="30" rows="10">{{ $row->deskripsi }}</textarea>
                      <input type="hidden" name="status" value="{{ $row->status }}">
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
              <h5 class="modal-title" id="exampleModalLabel1">Tambah Produk</h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>
            <form id="formAuthentication" class="mb-3" action="/produk/store" method="POST" enctype="multipart/form-data">
            <div class="modal-body">
                    @csrf
                    <div class="row mb-2">
                      <div class="col">
                  <label for="email" class="form-label">Jenis Kategori</label>
                    <select required name="kategori_id" class="form-control" id="">
                      <option value="">--Pilih Kategori--</option>
                      @foreach ($kategori as $row1)
                      <option value="{{ $row1->id }}">{{ $row1->nama_kategori }}</option>
                      @endforeach
                    </select>
                  </div>
                <div class="col">
                  <label for="email" class="form-label"></label>
                    <input type="hidden" value="{{ auth()->user()->id }}" required class="form-control" id="basic-default-name" name="user_id" placeholder="... " />
                  </div>
                    </div>
                
                <div class="row mb-2">
                  <div class="col">
                  <label for="email" class="form-label">Nama Produk</label>
                  <input
                    type="text"
                    class="form-control"
                    required
                    name="nama_produk"
                    placeholder="Enter..."
                    autofocus
                  />
                </div>
                <div class="col">
                    <label for="email" class="form-label">Slug</label>
                    <input
                      type="text"
                      class="form-control"
                      required
                      name="slug"
                      placeholder="Enter your slug"
                      autofocus
                    />
                  </div>
                <div class="col">
                  <label for="email" class="form-label">Foto</label>
                  <input
                    type="file"
                    class="form-control"
                    name="image"
                    autofocus
                  />
                </div>
              </div>
                <div class="mb-2">
                    <label for="email" class="form-label">Harga</label>
                    <input
                      type="number"
                      class="form-control"
                      required
                      name="harga" min="0"
                      placeholder="Enter..."
                      autofocus
                    />
                  </div>
                  <div class="mb-2">
                    <label for="email" class="form-label">Deskripsi</label>
                    <span>Wajib disertai resolusi</span>
                    <textarea type="text" required name="deskripsi" id="alamat" class="form-control" cols="30" rows="10"></textarea>
                    <input type="hidden" name="status" value="0">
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