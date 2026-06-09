    <?php

    use Illuminate\Support\Facades\Route;
    use Illuminate\View\View; // اضافه کردن این خط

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

    // مسیرهای صفحه اصلی و درباره ما
    Route::get('/', function () {
        return view('home'); // صفحه اصلی
    });

    Route::get('/about', function () {
        return view('about'); // صفحه درباره ما
    });
