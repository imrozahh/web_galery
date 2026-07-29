@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-lg-12">

        
      <div class="card content-left">
        <div class="card-header">
          <h3 class="text-center">PROFIL SAYA</h3>
        </div>
        <div class="card-body">
            <img src="{{ asset('storage/'.auth()->user()->profile) }}" alt="" width="400px">
            <table class="mt-2">
                <tr>
                    <td>Nama</td><td> : {{ auth()->user()->name }}</td>
                </tr>
                <tr>
                    <td>No. Telp</td><td> : {{ auth()->user()->notelp }}</td>
                </tr>
                <tr>
                    <td>Alamat</td><td> : {{ auth()->user()->alamat }}</td>
                </tr>
                <tr>
                    <td>Email</td><td> : {{ auth()->user()->email }}</td>
                </tr>
                <tr><td>
                    <button
                    type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#basicModal{{ auth()->user()->id }}"
                  >
                    Edit Profil
                  </button>
                </td></tr>
            </table>
            <div class="col-lg-4 col-md-6">
                <small class="text-light fw-semibold"></small>
                <div class="mt-3">
                  <!-- Button trigger modal -->
                  

                  <!-- Modal -->
                  <div class="modal fade" id="basicModal{{ auth()->user()->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="exampleModalLabel1">Edit Profil</h5>
                          <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                          ></button>
                        </div>
                        <form id="formAuthentication" class="mb-3" action="/user/{{ auth()->user()->id }}" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                                @csrf
                                @method('put')
                                <div class="row mb-2">
                                  <div class="col">
                              <label for="email" class="form-label">Jenis Bank</label>
                                <select required name="bank_id" class="form-control" id="">
                                  <option value="{{ auth()->user()->bank_id }}">{{ auth()->user()->bank->jenis_bank }}</option>
                                  @foreach ($bank as $row1)
                                  <option value="{{ $row1->id }}">{{ $row1->jenis_bank }}</option>
                                  @endforeach
                                </select>
                              </div>
                            <div class="col">
                              <label for="email" class="form-label">Virtual Account</label>
                                <input type="number" value="{{ auth()->user()->virtual_account }}" required class="form-control" id="basic-default-name" name="virtual_account" placeholder="... " />
                              </div>
                                </div>
                            <div class="row mb-2">
                              <div class="col">
                              <label for="email" class="form-label">Nama</label>
                              <input
                                type="text"
                                class="form-control"
                                required
                                name="name"
                                value="{{ auth()->user()->name }}"
                                placeholder="Enter your name"
                                autofocus
                              />
                            </div>
                            <div class="col">
                              <label for="email" class="form-label">Foto Profile</label>
                              <input type="hidden" name="OldImage" value="{{ auth()->user()->bank_id }}">
                              <input
                                type="file"
                                class="form-control"
                                name="profile"
                                autofocus
                              />
                            </div>
                          </div>
                            <div class="mb-2">
                                <label for="email" class="form-label">No. Telp</label>
                                <input
                                  type="number"
                                  class="form-control"
                                  required
                                  name="notelp"
                                  value="{{ auth()->user()->notelp }}"
                                  placeholder="Enter your notelp"
                                  autofocus
                                />
                              </div>
                              <div class="mb-2">
                                <label for="email" class="form-label">Alamat</label>
                                <input type="text" value="{{ auth()->user()->alamat }}" required name="alamat" id="alamat" class="form-control" cols="30" rows="10">
                              </div>
                              <div class="row mb-2">
                                 <div class="col">
                                <label for="email" class="form-label">Email</label>
                                <input
                                  type="text"
                                  class="form-control"
                                  id="email"
                                  name="email"
                                  value="{{ auth()->user()->email }}"
                                  required
                                  placeholder="Enter your email"
                                  autofocus
                                />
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
        </div>
      </div>
    </div>
  </div>
@endsection