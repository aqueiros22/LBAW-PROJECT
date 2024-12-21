<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuctionController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\BidHistoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Auth\PasswordResetController;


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

// Home
Route::redirect('/', '/login');

// Auctions
Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions.index');
Route::get('/auction/create', [AuctionController::class, 'create'])->name('auction.create');
Route::post('/auction/create', [AuctionController::class, 'store'])->name('auction.store');
Route::get('/auction/{id}', [AuctionController::class, 'show'])->name('auction.show');
Route::delete('/auction/{id}', [AuctionController::class, 'destroy'])->name('auction.destroy');
Route::get('/auction/{id}/bids', [AuctionController::class, 'bidHistory'])->name('auction.bidHistory');
Route::get('/auction/{id}/edit', [AuctionController::class, 'edit'])->name('auction.edit');
Route::put('/auction/{id}', [AuctionController::class, 'update'])->name('auction.update');
Route::post('/auction/{id}/pause', [AuctionController::class, 'pause'])->name('auction.pause');
Route::post('/auction/{id}/resume', [AuctionController::class, 'resume'])->name('auction.resume');
Route::get('/auctions/{id}/shipping', [AuctionController::class, 'shipping'])->name('auctions.shipping');
Route::post('/auctions/{id}/shipping', [AuctionController::class, 'submitShipping'])->name('auctions.shipping.submit');


// Mails
Route::post('/forgot-password', [MailController::class, 'send'])->name('password.email');



//PasswordReset
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
Route::get('/forgot-password', function () {return view('auth.forgot_password');})->name('password.request');

// Profile
Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit')->middleware('auth');
Route::post('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

// Bids
Route::controller(BidController::class)->group(function () {
    Route::post('/bids', 'store')->name('bids.store');
    Route::delete('/bids/{id}', 'destroy');
});
Route::get('/bids/history', [BidHistoryController::class, 'index'])->name('bids.history');

// Reviews
Route::middleware('auth')->group(function () {
    Route::get('profile/{id}/review', [ReviewController::class, 'create'])->name('review.create');
    Route::post('profile/{id}/review', [ReviewController::class, 'store'])->name('review.store');
});


// Notifications
Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markRead'])
    ->name('notifications.markRead');

Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
    ->name('notifications.markAllRead');

Route::get('/notifications/notify-ending-auctions', [NotificationController::class, 'notifyEndingAuctions'])
    ->middleware('auth')
    ->name('notifications.notifyEndingAuctions');

Route::get('/notifications/notify-ended-auctions', [NotificationController::class, 'notifyEndedAuctions'])
    ->middleware('auth')
    ->name('notifications.notifyEndedAuctions');

// Transactions
Route::controller(TransactionController::class)->group(function () {
    Route::post('/transactions', 'store');
    Route::get('/transactions/{id}', 'show');
});

// Watchlists
Route::controller(WatchlistController::class)->group(function () {
    Route::get('/watchlists', 'index');
    Route::post('/watchlists', 'store');
    Route::delete('/watchlists/{id}', 'destroy');
});

// Categories
Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'index');
    Route::post('/categories', 'store');
    Route::put('/categories/{id}', 'update');
    Route::delete('/categories/{id}', 'destroy');
});

// Items
Route::controller(ItemController::class)->group(function () {
    Route::get('/items', 'index');
    Route::post('/items', 'store');
    Route::put('/items/{id}', 'update');
    Route::delete('/items/{id}', 'destroy');
});

Route::get('/reports/create/{id}', [ReportController::class, 'create'])->name('reports.create');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
Route::get('/auctions/{id}/reports', [ReportController::class, 'show'])->name('reports.show');


// Authentication
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout');
});

Route::post('login/appeal', [LoginController::class, 'submitAppeal'])->name('login.appeal');

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register');
});

use App\Models\Auction;

Route::get('/test-db', function () {
    $auctions = Auction::all();
    return $auctions;
});

// ADMIN 
use App\Http\Controllers\AdminAuctionController;

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::delete('/admin/auctions/{id}', [AdminAuctionController::class, 'destroy'])->name('admin.auctions.destroy');
});

Route::delete('/auction/{id}', [AuctionController::class, 'destroy'])->name('auction.destroy');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->middleware('is_admin')->name('user.destroy');
Route::post('/user/{id}/block', [AdminController::class, 'blockUser'])->name('user.block');
Route::post('/user/{id}/unblock', [AdminController::class, 'unblockUser'])->name('user.unblock');
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users.index');
});
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users.index');
});
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
});
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirect')->name('google-auth');
    Route::get('auth/google/call-back', 'callbackGoogle')->name('google-call-back');
});

Route::post('/file/upload', [FileController::class, 'upload']);

Route::post('/favourites/toggle/{auction}', [FavouriteController::class, 'toggleFavourite'])->name('favourites.toggle');
Route::get('/favourites', [FavouriteController::class, 'index'])->name('favourites.index');

Route::get('/balance/add', [BalanceController::class, 'showAddCreditForm'])->name('balance.add');
Route::post('/balance/add', [BalanceController::class, 'addCredit'])->name('balance.add.post');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/features', [PageController::class, 'features'])->name('features');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');

Route::delete('/profile/{id}', [ProfileController::class, 'destroy'])->name('profile.destroy');