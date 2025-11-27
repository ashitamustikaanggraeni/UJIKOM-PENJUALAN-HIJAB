<?php
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangMasukController;
use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
    return view('login');
    });
    route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
    route::get('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');
    
    route::middleware(['auth'])->group(function () {
    route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    //BARANG MASUK
    // route::resource('barangmasuk', BarangMasukController::class);
    route::get('/barangmasuk', [BarangMasukController::class, 'index'])->name('barangmasuk.index');
    route::get('/barangmasuk/tambah', [BarangMasukController::class, 'create'])->name('barangmasuk.create');
    route::post('/barangmasuk/simpan', [BarangMasukController::class, 'store'])->name('barangmasuk.store');
    //SUPPLIER
    route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    route::get('/supplier/tambah', [SupplierController::class, 'create'])->name('supplier.create');
    route::post('/supplier/simpan', [SupplierController::class, 'store'])->name('supplier.store');
    route::get('/supplier/edit/{id}', [SupplierController::class, 'edit'])->name('supplier.edit');
    route::post('/supplier/update/{id}', [SupplierController::class, 'update'])->name('supplier.update');
    route::delete('/supplier/hapus/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');
    // USER
    route::get('/user', [UserController::class, 'index'])->name('user.index');
    route::get('/user/tambah', [UserController::class, 'create'])->name('user.create');
    route::post('/user/simpan', [UserController::class, 'store'])->name('user.store');
    route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    route::post('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
    route::delete('/user/hapus/{id}', [UserController::class, 'destroy'])->name('user.destroy');
    // BARANG
    route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
    route::post('/barang/simpan', [BarangController::class, 'store'])->name('barang.store');
    route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
    route::post('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');
    route::delete('/barang/hapus/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
     // JENIS
    route::get('/jenis', [JenisController::class, 'index'])->name('jenis.index');
    route::get('/jenis/tambah', [JenisController::class, 'create'])->name('jenis.create');
    route::post('/jenis/simpan', [JenisController::class, 'store'])->name('jenis.store');
    route::get('/jenis/edit/{id}', [JenisController::class, 'edit'])->name('jenis.edit');
    route::post('/jenis/update/{id}', [JenisController::class, 'update'])->name('jenis.update');
     // Penjualan
    route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    route::get('/penjualan/tambah', [PenjualanController::class, 'create'])->name('penjualan.create');
    route::post('/penjualan/simpan', [PenjualanController::class, 'store'])->name('penjualan.store');
    route::post('/penjualan/update/{id}', [PenjualanController::class, 'update'])->name('penjualan.update');
    route::get('/penjualan/struk/{id}', [PenjualanController::class, 'struk'])->name('penjualan.struk');

    // Detail Penjualan
    route::get('/detailpenjualan/{id}', [DetailPenjualanController::class, 'index'])->name('detailpenjualan.index');
    route::get('/detailpenjualan/create/{id}', [DetailPenjualanController::class, 'create'])->name('detailpenjualan.create');
    route::post('/detailpenjualan/simpan', [DetailPenjualanController::class, 'store'])->name('detailpenjualan.store');
    route::post('/detailpenjualan/update/{id}', [DetailPenjualanController::class, 'update'])->name('detailpenjualan.update');
    route::get('/detailpenjualan/checkout/{id}', [DetailPenjualanController::class, 'checkout'])->name('detailpenjualan.checkout');
    route::post('/detailpenjualan/actioncheckout/{id}', [DetailPenjualanController::class, 'actioncheckout'])->name('detailpenjualan.actioncheckout');

    });


