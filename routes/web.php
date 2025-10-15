<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicDictionaryController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DictionaryController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Đây là file định nghĩa tất cả route web của ứng dụng.
| Route được sắp xếp theo nhóm chức năng: Trang chủ, Auth, Từ điển,
| Thuật ngữ, Tác giả, Search, API, v.v...
|
*/

// ------------------------
// TRANG CHỦ
// ------------------------
Route::get('/', [HomeController::class, 'home'])->name('home');

// ------------------------
// AUTHENTICATION
// ------------------------
// Login / Logout
Route::get('/login-auth', [AuthController::class, 'showLogin'])->name('login.auth');
Route::post('/login-auth', [AuthController::class, 'login']);
Route::get('/logout', function () {
    session()->flush();
    return redirect()->route('login.auth');
})->name('logout');

// Register
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Profile / Change Password
Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::get('/edit-profile', [AuthController::class, 'editProfile'])->name('edit-profile');
Route::post('/edit-profile', [AuthController::class, 'updateProfile'])->name('edit-profile.update');
Route::get('/change-password', [AuthController::class, 'changePasswordForm'])->name('change-password');
Route::post('/change-password', [AuthController::class, 'changePassword'])->name('change-password.update');

// Recover password
Route::get('/recover-password', [AuthController::class, 'showRecoverPasswordForm'])->name('recover-password');
Route::post('/recover-password', [AuthController::class, 'recoverPassword'])->name('recover-password.send');

// ------------------------
// TỪ ĐIỂN CÔNG KHAI (PUBLIC DICTIONARY)
// ------------------------
Route::get('/public-term', [PublicDictionaryController::class, 'index'])->name('public.term');
Route::get('/public-term/category/{id}', [PublicDictionaryController::class, 'byCategory'])->name('dictionary.byCategory');
Route::get('/dictionaries/show-suggestion/{id}', [PublicDictionaryController::class, 'showSuggestion'])->name('dictionaries.showSuggestion');

// ------------------------
// TỪ ĐIỂN CỦA TÁC GIẢ
// ------------------------
// Dashboard tác giả
Route::get('/dashboard', [DictionaryController::class, 'index'])->name('dashboard');

// Danh sách từ điển của tác giả
Route::get('/author/dictionaries', [DictionaryController::class, 'listAuthorDictionaries'])->name('author.dictionaries');

// Lọc theo danh mục
Route::get('/author/dictionaries/category/{id}', [DictionaryController::class, 'byCategory'])->name('author.dictionaries.byCategory');

// Tạo, lưu, hiển thị, chỉnh sửa từ điển
Route::get('/dictionaries/create', [DictionaryController::class, 'create'])->name('dictionaries.create');
Route::post('/dictionaries/store', [DictionaryController::class, 'store'])->name('dictionaries.store');
Route::get('/dictionaries/show/{id}', [DictionaryController::class, 'show'])->name('dictionaries.show');
Route::get('/dictionaries/{id}/edit', [DictionaryController::class, 'edit'])->name('dictionaries.edit');
Route::put('/dictionaries/{id}', [DictionaryController::class, 'update'])->name('dictionaries.update');

// Xóa từ điển (vừa viết)
Route::delete('/dictionaries/{id}', [DictionaryController::class, 'destroy'])->name('dictionaries.destroy');

// Danh sách thuật ngữ của từ điển thuộc tác giả
Route::get('/author/dictionary/{id}/terms', [DictionaryController::class, 'listTermsOfAuthorDictionary'])->name('author.dictionary.terms');

// ------------------------
// THUẬT NGỮ (TERM)
// ------------------------
// Hiển thị tất cả thuật ngữ (index đặc biệt)
Route::get('/index-term', [TermController::class, 'index'])->name('index.term');

// Viết thuật ngữ mới
Route::get('/write-term/select-dictionary', [TermController::class, 'selectDictionary'])->name('terms.selectDictionary');
Route::get('/write-term/{dictionary}', [TermController::class, 'create'])->name('terms.write');
Route::post('/write-term', [TermController::class, 'store'])->name('terms.store');

// Hiển thị một thuật ngữ
Route::get('/show-term/{id}', [TermController::class, 'show'])->name('show.term');

// Danh sách thuật ngữ của tác giả
Route::get('/terms/author', [TermController::class, 'termsOfAuthor'])->name('terms.of.author');

// Tìm kiếm và autocomplete
Route::get('/terms', [TermController::class, 'search'])->name('terms.search');
Route::get('/terms/autocomplete', [TermController::class, 'autocomplete'])->name('terms.autocomplete');

// Resource route chuẩn (edit, update, destroy) trừ các route đã khai báo riêng
Route::resource('terms', TermController::class)->except(['create', 'store', 'show', 'index']);

// Danh sách thuật ngữ theo từ điển
Route::get('/dictionary/{id}/terms', [TermController::class, 'SearchTermsByDictionary'])->name('dictionary.terms');

// Xem trước thuật ngữ
Route::get('/term/preview/{id}', [TermController::class, 'preview']);

// API list thuật ngữ
Route::get('/api/terms', [TermController::class, 'jsonList'])->name('api.terms');

// ------------------------
// SEARCH CHUNG
// ------------------------
Route::get('/search', [SearchController::class, 'search'])->name('search');
