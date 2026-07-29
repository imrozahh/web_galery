@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-lg-12">

        
      <div class="card content-left">
        <div class="card-header">
          <h3 class="text-center">Bukti Bayar</h3>
        </div>

        <div class="card-body">
          @foreach ($bayar as $row)
              
          
            <img src="{{ asset('storage/'.$row->bukti) }}" alt="" width="200px">
            
            @endforeach
        </div>
      </div>
    </div>
  </div>
@endsection