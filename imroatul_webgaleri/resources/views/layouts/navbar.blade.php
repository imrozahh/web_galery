<nav class="navbar navbar-expand-lg  blur border-radius-xl top-0 z-index-fixed shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
    <div class="container-fluid px-0">
      <a class="nav-item  font-weight-bolder ms-sm-3" href="/" rel="tooltip" title="Designed and Coded by Creative Tim" data-placement="bottom">
        Home
      </a>
      <div class="collapse navbar-collapse pt-3 pb-2 py-lg-0 w-100" id="navigation">
        <ul class="navbar-nav navbar-nav-hover">
          <li class="nav-item mx-2 ">
            <a class="nav-link ps-2 d-flex cursor-pointer align-items-center" id="dropdownMenuPages"  aria-expanded="false" href="/produks">
              <i class="material-icons opacity-6 me-2 text-md"></i>
              Produk
            </a>
          </li>
          @auth
          @if (auth()->user()->level == 'user')
          <li class="nav-item mx-2 ">
            <a class="nav-link ps-2 d-flex cursor-pointer align-items-center" id="dropdownMenuPages"  aria-expanded="false" href="/keranjang">
              <i class="material-icons opacity-6 me-2 text-md"></i>
              Keranjang
            </a>
          </li>
          
          @endif
          <li class="nav-item mx-2 ">
            <a class="nav-link ps-2 d-flex cursor-pointer align-items-center" id="dropdownMenuPages"  aria-expanded="false" href="/dashboard">
              <i class="material-icons opacity-6 me-2 text-md"></i>
              Dashboard
            </a>
          </li>
          <li class="nav-item mx-2 ">
            <a class="nav-link ps-2 d-flex cursor-pointer align-items-center" onclick="return confirm('Apakah anda yakin ingin logout?')" id="dropdownMenuPages"  aria-expanded="false" href="/logout">
              <i class="material-icons opacity-6 me-2 text-md"></i>
              Log out 
            </a>
          </li>
              @else
              <li class="nav-item mx-2 ">
                <a class="nav-link ps-2 d-flex cursor-pointer align-items-center" id="dropdownMenuPages"  aria-expanded="false" href="/keranjang">
                  <i class="material-icons opacity-6 me-2 text-md"></i>
                  Keranjang
                </a>
              </li>
              <li class="nav-item mx-2 ">
                <a class="nav-link ps-2 d-flex cursor-pointer align-items-center" id="dropdownMenuPages"  aria-expanded="false" href="/login">
                  <i class="material-icons opacity-6 me-2 text-md"></i>
                  Login
                </a>
              </li>
          @endauth
          <li class="nav-item dropdown dropdown-hover mx-2">
            <a class="nav-link ps-2 d-flex cursor-pointer align-items-center" id="dropdownMenuPages" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="material-icons opacity-6 me-2 text-md"></i>
              Kategori
            </a>
            <div class="dropdown-menu dropdown-menu-animation ms-n3 dropdown-md p-3 border-radius-xl mt-0 mt-lg-3" aria-labelledby="dropdownMenuPages">
              <div class="d-none d-lg-block">
                @foreach ($kategori as $row)
                    
                
                <a href="/webkategori/{{ $row->id }}" class="dropdown-item border-radius-md">
                  <span>{{ $row->nama_kategori }}</span>
                </a>
                @endforeach
            </div>
            </div>
          </li>
  </div>
  
  
        </ul>
      </div>
    </div>
  </nav>