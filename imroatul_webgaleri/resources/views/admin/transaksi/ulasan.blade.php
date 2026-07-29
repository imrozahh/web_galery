@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-xxl">
        <div class="card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Beri Penilaian</h5>
          </div>
          <div class="card-body">
            <form action="/ulasan/store" method="POST" enctype="multipart/form-data">
                @csrf
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-phone">Ulasan</label>
                <div class="col-sm-10">
                    @foreach ($ulasan as $row)
                        
                    
                    <input type="hidden" name="produk_id" value="{{ $row->id }}">
                    @endforeach
                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                  <textarea name="ulasan" class="form-control" id="" cols="30" rows="10"></textarea>
              </div>
              <div class="row mt-3 mb-3">
                <div class="col">
                    <input type="radio" name="suka" value="suka"> Suka
                </div>
                <div class="col">
                    <input type="radio" name="suka" value="tdksuka"> Tidak Suka
                </div>
              </div>
              <div class="row justify-content-end">
                <div class="col-sm-10">
                  <button type="submit" class="btn btn-primary">Send</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
</div>
@endsection