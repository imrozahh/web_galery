<!--
=========================================================
* Argon Dashboard 2 - v2.0.4
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard
* Copyright 2022 Creative Tim (https://www.creative-tim.com)
* Licensed under MIT (https://www.creative-tim.com/license)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="plugins/img/apple-icon.png">
  <link rel="icon" type="image/png" href="plugins/img/favicon.png">
  <title>
    {{ $title }}
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="plugins/css/nucleo-icons.css" rel="stylesheet" />
  <link href="plugins/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="plugins/css/nucleo-svg.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="plugins/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
</head>

<body class="">
  <div class="container position-sticky z-index-sticky top-0">
    <div class="row">
      <div class="col-12">
        <!-- Navbar -->

        <!-- End Navbar -->
      </div>
    </div>
  </div>
  <main class="main-content  mt-0">
    <section>
      <div class="page-header min-vh-100">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-6  col-md-7 d-flex flex-column mx-lg-0 mx-auto">
              <div class="card card-plain">
                <div class="card-header pb-0 text-start">
                  <h4 class="font-weight-bolder">Sign Up</h4>
                </div>
                <div class="card-body">
                  <form id="formAuthentication" class="mb-3" action="/register/store" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-2">
                      <div class="col">
                  <label for="email" class="form-label">Jenis Bank</label>
                    <select required name="bank_id" class="form-control" id="">
                      <option value="">--Pilih Bank--</option>
                      @foreach ($bank as $row1)
                      <option value="{{ $row1->id }}">{{ $row1->jenis_bank }}</option>
                      @endforeach
                    </select>
                  </div>
                <div class="col">
                  <label for="email" class="form-label">Virtual Account</label>
                    <input type="number" required class="form-control" id="basic-default-name" name="virtual_account" placeholder="... " />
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
                    placeholder="Enter your name"
                    autofocus
                  />
                </div>
                <div class="col">
                  <label for="email" class="form-label">Foto Profile</label>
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
                    <span>min 10 maks 13</span>
                    <input
                      type="number"
                      class="form-control"
                      required
                      name="notelp" min="0"
                      placeholder="Enter your notelp"
                      autofocus
                    />
                  </div>
                  <div class="mb-2">
                    <label for="email" class="form-label">Alamat</label>
                    <input type="text" required name="alamat" id="alamat" class="form-control" cols="30" rows="10">
                  </div>
                  <div class="row mb-2">
                     <div class="col">
                    <label for="email" class="form-label">Email</label>
                    <input
                      type="text"
                      class="form-control"
                      id="email"
                      name="email"
                      required
                      placeholder="Enter your email"
                      autofocus
                    />
                  </div>
                <div class="col form-password-toggle">
                  <div class="d-flex justify-content-between">
                    <label class="form-label" for="password">Password</label>
                    <span>minimal 8 karakter</span>
                  </div>
                  <div class="input-group input-group-merge">
                    <input
                      type="password"
                      id="password"
                      required
                      class="form-control"
                      name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password"
                    />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                </div>
                  </div>
                 <div class="row">
                   <div class="col">
                    <label for="email" class="form-label"></label>
                    <input type="hidden" name="level" value="user">
                  </div>
                 </div>
                
                <div class="mb-2">
                  <button class="btn btn-primary d-grid w-100" type="submit">Register</button>
                </div>
              </form>
                </div>
                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                  <p class="mb-4 text-sm mx-auto">
                    Have an account?
                    <a href="auth-login-basic.html" class="text-primary text-gradient font-weight-bold">Sign in</a>
                  </p>
                </div>
              </div>
            </div>
            <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
              <div class="position-relative bg-gradient-primary h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden" style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-plugins/master/argon-dashboard-pro/plugins/img/signin-ill.jpg');
          background-size: cover;">
                <span class="mask bg-gradient-primary opacity-6"></span>
                <h4 class="mt-5 text-white font-weight-bolder position-relative">"Let's make an account!"</h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  <!--   Core JS Files   -->
  <script src="plugins/js/core/popper.min.js"></script>
  <script src="plugins/js/core/bootstrap.min.js"></script>
  <script src="plugins/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="plugins/js/plugins/smooth-scrollbar.min.js"></script>

  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="plugins/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>

</html>