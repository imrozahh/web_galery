<?php

use App\Models\Bank;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KirimController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\WebProdukController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\WebGalleryController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [WebGalleryController::class, 'index']);

Route::get('/produks', [WebProdukController::class, 'index']);
Route::get('/detail/{produk:slug}', [WebProdukController::class, 'show']);
Route::get('/webkategori/{id}', [WebProdukController::class, 'kategori']);

Route::get('/login', [LoginController::class, 'index']);
Route::post('login', [LoginController::class, 'cek'])->name('login');
Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/verif', [LoginController::class, 'verif']);
Route::get('/reset', [LoginController::class, 'reset']);
Route::put('/sandi/{id}', [LoginController::class, 'sandi']);

Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register/store', [RegisterController::class, 'store']);

// Route::get('/email/verify', function(){
//     return view('auth.verify-email');
// })->name('verification.notice');

// Route::post('/email/verification-notification', function (Request $request) {
//     $request->user()->sendEmailVerificationNotification();
 
//     return back()->with('message', 'Verification link sent!');
// })->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
//     $request->fulfill();
 
//     return redirect('/dashboard');
// })->middleware(['auth', 'signed'])->name('verification.verify');

Route::group(['middleware' => 'auth'], function (){
    Route::get('/dashboard', function(){
        // dd(auth()->user()->getRoleNames());
        if (auth()->user()->can('view_dashboard')) {
            return view('admin.dashboard', [
                'title' => 'Dashboard'
            ]);
        }
        return abort(403);
        
    });
    Route::get('/profil', function(){
        return view('admin.profil', [
            'title' => 'Profil Saya',
            'bank' => Bank::all()
        ]);
    });
    Route::put('/user/{id}', [UserController::class, 'update']);

    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/delete/{deltUser}', [UserController::class, 'destroy'])->name('deltUser');


    Route::get('/bank', [BankController::class, 'index']);
    Route::post('/bank/store', [BankController::class, 'store']);
    Route::put('/bank/{id}', [BankController::class, 'update']);
    Route::get('/bank/delete/{deltBank}', [BankController::class, 'destroy'])->name('deltBank');

    Route::get('/kategori', [KategoriController::class, 'index']);
    Route::post('/kategori/store', [KategoriController::class, 'store']);
    Route::put('/kategori/{id}', [KategoriController::class, 'update']);
    Route::get('/kategori/delete/{deltKategori}', [KategoriController::class, 'destroy'])->name('deltKategori');

    Route::get('/produk', [ProdukController::class, 'index']);
    Route::post('/produk/store', [ProdukController::class, 'store']);
    Route::put('/produk/{id}', [ProdukController::class, 'update']);
    Route::get('/edit/{id}', [ProdukController::class, 'status']);
    Route::get('/produk/{produk:slug}', [ProdukController::class, 'show']);
    Route::get('/produk/delete/{deltproduk}', [ProdukController::class, 'destroy'])->name('deltproduk');


    Route::get('/keranjang', [KeranjangController::class, 'index']);
    Route::post('/keranjang/store', [KeranjangController::class, 'store']);
    Route::get('/keranjang/delete/{deltkeranjang}', [KeranjangController::class, 'destroy'])->name('deltkeranjang');

    Route::get('/transaksi', [PenjualanController::class, 'index']);
    Route::post('/transaksi/store', [PenjualanController::class, 'store']);
    Route::get('/editstatus/{id}', [PenjualanController::class, 'editStatus']);

    Route::get('/pembayaran/{id}', [PembayaranController::class, 'index']);
    Route::post('/pembayaran/store', [PembayaranController::class, 'store']);
    Route::get('/view/{id}', [PembayaranController::class, 'show']);

    Route::get('/penjualan', [PenjualanController::class, 'penjualan']);
    Route::get('/penjualan/{id}', [PenjualanController::class, 'destroy']);


    Route::get('/send-email/{id}', [PenjualanController::class, 'email']);

    Route::get('/ulasan/{id}', [UlasanController::class, 'index']);
    Route::post('/ulasan/store', [UlasanController::class, 'store']);

    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::post('/laporan/cetak', [LaporanController::class, 'cetak']);

    Route::get('/kirim/{id}', [KirimController::class, 'index']);
    Route::post('/kirim/store', [KirimController::class, 'store']);
    Route::get('/viewkirim/{id}', [KirimController::class, 'show']);

});