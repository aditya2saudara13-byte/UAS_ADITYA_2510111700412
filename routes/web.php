<?php

use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminCompanyProfileController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuRestoranController;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\MenuRestoran;
use Illuminate\Support\Facades\Route;

// ===== Halaman publik =====
Route::get('/', function () {
    return view('page.home', [
        'menus' => MenuRestoran::orderBy('id_menu')->take(8)->get(),
        'articles' => Article::latest()->take(3)->get(),
    ]);
})->name('home');

Route::get('/about', function () {
    return view('page.about', ['profile' => CompanyProfile::current()]);
});

Route::get('/katalog', [MenuRestoranController::class, 'index'])->name('menu.index');
Route::get('/katalog/{id}', [MenuRestoranController::class, 'show'])->name('menu.show');

Route::get('/artikel', [ArticleController::class, 'index'])->name('article.index');
Route::get('/artikel/{id}', [ArticleController::class, 'show'])->name('article.show');

Route::get('/contact', function () {
    return view('page.contact', ['profile' => CompanyProfile::current()]);
});

// ===== Authentication (manual, session) =====
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.action');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== Halaman admin (middleware auth) =====
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    Route::get('/menu/pdf', [AdminMenuController::class, 'exportPDF'])->name('menu.pdf');
    Route::resource('menu', AdminMenuController::class);

    Route::resource('articles', AdminArticleController::class)->except('show');
    Route::resource('users', AdminUserController::class)->except('show');

    Route::get('/profile', [AdminCompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminCompanyProfileController::class, 'update'])->name('profile.update');
});