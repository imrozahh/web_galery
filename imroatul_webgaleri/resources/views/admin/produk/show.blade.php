<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.104.2">
    <title>{{ $title }}</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.2/examples/blog/">

    

    

<link href="{{ asset('dist/dist/css/bootstrap.min.css') }}" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }

      .b-example-divider {
        height: 3rem;
        background-color: rgba(0, 0, 0, .1);
        border: solid rgba(0, 0, 0, .15);
        border-width: 1px 0;
        box-shadow: inset 0 .5em 1.5em rgba(0, 0, 0, .1), inset 0 .125em .5em rgba(0, 0, 0, .15);
      }

      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }

      .bi {
        vertical-align: -.125em;
        fill: currentColor;
      }

      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }

      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="https://fonts.googleapis.com/css?family=Playfair&#43;Display:700,900&amp;display=swap" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="blog.css" rel="stylesheet">
  </head>
  <body>
    
<div class="container">
  <header class="blog-header lh-1 py-3">
   
  </header>
@foreach ($produk as $row)
    

<main class="container">
  <div class="p-4 p-md-5 mb-4 rounded text-bg-dark" style="background-image: url({{ asset('storage/'.$row->image) }});width: 700px; height: 300px;background-size:cover:">
    <div class="col-md-6 px-0">
      <h1 class="display-4 fst-italic">AGASTUR <br>GALLERY</h1>
      <p class="lead my-3"></p>
      <p class="lead mb-0"></p>
    </div>
  </div>



  <div class="row g-5">
    <div class="col-md-8">
     

      <article class="blog-post">
        <h2 class="blog-post-title mb-1">{{ $row->nama_produk }}</h2>
        <p class="blog-post-meta">Rp. {{ number_format($row->harga) }}</p>

       
        <p>{{ $row->deskripsi }}</p>
        

   <a href="/produk" class="text-white"><button class="btn btn-danger">Back</button></a>

    </div>

    
  </div>

</main>
@endforeach
</div>
  </body>
</html>
