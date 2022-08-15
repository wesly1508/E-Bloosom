<!-- <?php


use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ViewMitraController;
use App\Models\mitra;
use Illuminate\Support\Facades\Route;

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


// index
Route::get('/', function () {
    return view('index');
});



Route::get('katalogmitra', function () {
    return view('katalog-mitra');
});

Route::get('/product-mitra', [ViewMitraController::class, 'index2'])->name('product-mitra');


// Route::get('/myaccount', function () {
//     return view('my-account');
// });

// Route::get('/productmitra', function () {
//     return view('product-mitra');
// });




Route::get('toko', function () {
    return view('toko');
});

Route::get('myaccountmitra', function () {
    return view('my-account-mitra');
});

Route::get('/allproduct', function () {
    return view('all-product');
});

Route::get('/contact-mitra', function () {
    return view('contact-mitra');
});

//katalog
Route::get('/katalog-mitra', [ProductController::class, 'index'])->name('katalog.mitra');
Route::post('/store-product', [ProductController::class, 'store'])->name('store.product');
Route::put('/update-product/{id}', [ProductController::class, 'update'])->name('update.product');
Route::delete('/delete-product/{id}', [ProductController::class, 'destroy'])->name('delete.product');
Route::get('/product-mitra/{id}', [ProductController::class, 'show'])->name('product-mitra.show');
// Route untuk halaman edit produk
Route::get('/edit-product/{id}', [ProductController::class, 'edit'])->name('edit.product');






//register mitra
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);


// login

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);



// Route::get('/index-mitra', [MitraController::class, 'index'])->name('index-mitra');
Route::get('/index-mitra', [ViewMitraController::class, 'index'])->name('index-mitra')->middleware('auth');

// logout
Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('web');


//edit name
Route::post('/myaccountmitra', [LoginController::class, 'updateAccount'])->name('update.account');

//edit addreas
Route::put('/update-address-linktree', [LoginController::class, 'updateAddressAndLinktree'])->name('update.address.linktree');
Route::get('/editaddreas', [LoginController::class, 'showEditAddressForm'])->name('edit.address.form');


//edit password
Route::get('/editpassword', [LoginController::class, 'showEditPasswordForm'])->name('editpassword.form');
Route::post('/edit-password', [LoginController::class, 'updatePassword'])->name('update.password');