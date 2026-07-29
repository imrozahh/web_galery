@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-xxl">
        <div class="card mb-4">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Bukti Bayar</h5>
            
          </div>
          <div class="card-body">
            <table class="mb-4">
              <tr><td>Kirimkan ke bawah ini</td></tr>
              <tr><td>Nama akun</td><td> : Imroatul Azizah</td></tr>
              <tr><td>Nama bank</td><td> : BNI</td></tr>
              <tr><td>No. Rekening</td><td> : 99009087897</td></tr>
              <tr><td>Nama bank</td><td> : BRI</td></tr>
              <tr><td>No. Rekening</td><td> : 00998889909</td></tr>
              <tr><td>Nama bank</td><td> : BCA</td></tr>
              <tr><td>No. Rekening</td><td> : 67789988767</td></tr>
              <tr><td>Nama bank</td><td> : BANK JATIM</td></tr>
              <tr><td>No. Rekening</td><td> : 45544556655</td></tr>
          </table>
            <form action="/pembayaran/store" class="mt-3" method="POST" enctype="multipart/form-data">
                @csrf
              <div class="row mb-3">
                <label class="col-sm-2 col-form-label" for="basic-default-company">Bukti</label>
                <div class="col-sm-10">
                  @foreach ($jual as $row)
                        <input type="hidden" name="penjualan_id" value="{{ $row->id }}">
                    @endforeach
                    <input
                    type="file"
                    id="basic-default-message"
                    class="form-control"
                    placeholder="..." name="bukti"
                    aria-describedby="basic-icon-default-message2"
                  >
                </div>
              </div>
              <div class="row justify-content-end">
                <div class="col-sm-10">
                  <button type="submit" class="btn btn-primary">Send</button>
                  <a href="/transaksi" class="text-white"><button type="button" class="btn btn-danger">Back</button></a>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
</div>


@endsection