@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-lg-12">

        
      <div class="card content-left">
        <div class="card-header">
          <h3 class="text-center">Bukti Kirim</h3>
        </div>

        <div class="card-body">
          @foreach ($kirim as $row)
              
          
            <img src="{{ asset('storage/'.$row->bukti_kirim) }}" alt="" width="200px">
            
            @endforeach
        </div>
      </div>
    </div>
  </div>
@endsection