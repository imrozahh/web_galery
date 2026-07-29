@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-xxl">
        <div class="card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Lihat Laporan</h5>
          </div>
          <div class="card-body">
            <form action="/laporan/cetak" method="POST">
                @csrf
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-phone">Dari</label>
                <div class="col-sm-10">
                  <input type="date" name="dari" class="form-control">
              </div>
              <div class="row mt-3 mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-phone">Sampai</label>
                <div class="col-sm-10">
                  <input type="date" name="sampai" class="form-control">
              </div>
              </div>
              <div class="row justify-content-end">
                <div class="col-sm-10">
                  <button type="submit" class="btn btn-primary" onclick="return confirm('Ingin mencetak laporan?')">Cetak</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
</div>
@endsection