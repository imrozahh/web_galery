@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-xxl">
        <div class="card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Bukti Kirim</h5>
          </div>
          <div class="card-body">
            <form action="/kirim/store" method="POST" enctype="multipart/form-data">
                @csrf
              <div class="row mb-3">
                {{-- <label class="col-sm-2 col-form-label" for="basic-default-name">Bank</label> --}}
                <div class="col-sm-10">
                    @foreach ($jual as $row)
                        <input type="hidden" name="penjualan_id" value="{{ $row->id }}">
                    @endforeach
                </div>
              </div>
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-company">Bukti</label>
                <div class="col-sm-10">
                    <input
                    type="file"
                    id="basic-default-message"
                    class="form-control"
                    placeholder="..." name="bukti_kirim"
                    aria-describedby="basic-icon-default-message2"
                  >
                </div>
              </div>
              <div class="row justify-content-end">
                <div class="col-sm-10">
                  <button type="submit" class="btn btn-primary">Send</button>
                  <a href="/penjualan" class="text-white"><button type="button" class="btn btn-danger">Back</button></a>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
</div>
@endsection