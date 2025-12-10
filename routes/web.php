<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Buyer authentication views
Route::get('/buyer/login', function () {
    return view('buyer.login');
})->name('buyer.login');

Route::get('/buyer/register', function () {
    return view('buyer.register');
})->name('buyer.register');

// buyer password reset (forgot password) views
Route::get('/buyer/forgot', function () {
    return view('buyer.forgot-password');
})->name('buyer.forgot');

Route::post('/buyer/forgot', function (Request $request) {
    // placeholder: in real app, send reset email
    return back()->with('status', 'Password reset request submitted (demo).');
})->name('buyer.forgot.post');

// simple demo POST handlers (replace with real controllers later)
Route::post('/buyer/login', function (Request $request) {
    // TODO: replace with real auth logic
    return redirect()->route('buyer.home');
});

Route::post('/buyer/register', function (Request $request) {
    // TODO: persist registration data, validate and create user
    return redirect()->route('buyer.login');
});

Route::get('/buyer/home', function () {
    return view('buyer.home');
})->name('buyer.home');

Route::get('/buyer/dashboard', function () {
    return view('buyer.dashboard');
})->name('buyer.dashboard');

Route::get('/buyer/orders', function () {
    return view('buyer.my_orders');
})->name('buyer.orders');

Route::get('/buyer/wishlist', function () {
    return view('buyer.wishlist');
})->name('buyer.wishlist');

Route::get('/buyer/medicines', function () {
    return view('buyer.medicines');
})->name('buyer.medicines');

Route::get('/buyer/prescriptions', function () {
    return view('buyer.prescriptions');
})->name('buyer.prescriptions');

Route::get('/buyer/health-records', function () {
    return view('buyer.health_records');
})->name('buyer.health-records');

Route::get('/buyer/reminders', function () {
    return view('buyer.reminders');
})->name('buyer.reminders');

Route::get('/buyer/profile', function () {
    return view('buyer.profile');
})->name('buyer.profile');

Route::get('/buyer/settings', function () {
    return view('buyer.settings');
})->name('buyer.settings');

Route::get('/buyer/support', function () {
    return view('buyer.support');
})->name('buyer.support');

Route::get('/buyer/cart', function () {
    return view('buyer.cart');
})->name('buyer.cart');

// Seller simple auth views (added to prevent missing route errors in views)
Route::get('/seller/login', function () {
    return view('seller.login');
})->name('seller.login');

Route::post('/seller/login', function (Request $request) {
    // placeholder: in a real app this wouldcheck credentials and authenticate
    return redirect()->route('buyer.home');
})->name('seller.login.post');

// Seller register / forgot placeholders
Route::get('/seller/register', function () {
    // if you add a registration view later, it will render here
    return view('seller.register');
})->name('seller.register');

Route::post('/seller/register', function (Request $request) {
    // placeholder - persist seller account and redirect to login
    return redirect()->route('seller.login');
})->name('seller.register.post');

Route::get('/seller/forgot', function () {
    return view('seller.forgot-password');
})->name('seller.forgot');

Route::post('/seller/forgot', function (Request $request) {
    return back()->with('status', 'Password reset request submitted (demo).');
})->name('seller.forgot.post');

// Seller Dashboard Routes
Route::get('/seller/dashboard', function () {
    return view('seller.dashboard');
})->name('seller.dashboard');

Route::get('/seller/orders', function () {
    return view('seller.orders');
})->name('seller.orders');

Route::get('/seller/inventory', function () {
    return view('seller.inventory');
})->name('seller.inventory');

Route::get('/seller/financial', function () {
    return view('seller.financial');
})->name('seller.financial');

Route::get('/seller/analytics', function () {
    return view('seller.analytics');
})->name('seller.analytics');

Route::get('/seller/profile', function () {
    return view('seller.profile');
})->name('seller.profile');

Route::get('/seller/notifications', function () {
    return view('seller.notifications');
})->name('seller.notifications');

Route::get('/seller/messages', function () {
    return view('seller.messages');
})->name('seller.messages');

Route::get('/seller/shipping', function () {
    return view('seller.shipping');
})->name('seller.shipping');

Route::get('/seller/settings', function () {
    return view('seller.settings');
})->name('seller.settings');

/*
 |--------------------------------------------------------------------------
 | Admin routes (simple view stubs for templates in resources/views/admin)
 |--------------------------------------------------------------------------
 | These are intentionally simple closures to render the views while you
 | wire proper controllers and authentication later. Names match the
 | usages across admin Blade templates (admin.login, admin.dashboard, etc.).
 */

Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    // placeholder: perform credential checks and set session
    return redirect()->route('admin.dashboard');
})->name('admin.login.post');

Route::get('/admin/register', function () {
    return view('admin.register');
})->name('admin.register');

Route::post('/admin/register', function (Request $request) {
    // placeholder: persist admin user and redirect to login
    return redirect()->route('admin.login');
})->name('admin.register.post');

Route::get('/admin/forgot', function () {
    return view('admin.forgot-password');
})->name('admin.forgot');

Route::post('/admin/forgot', function (Request $request) {
    // placeholder: trigger password reset
    return back()->with('status', 'Password reset request submitted (demo).');
})->name('admin.forgot.post');

// Admin dashboard and content pages
Route::get('/admin/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');
Route::get('/admin/buyers', function () { return view('admin.buyers'); })->name('admin.buyers');
Route::get('/admin/sellers', function () { return view('admin.sellers'); })->name('admin.sellers');
Route::get('/admin/products', function () { return view('admin.products'); })->name('admin.products');
Route::get('/admin/orders', function () { return view('admin.orders'); })->name('admin.orders');
Route::get('/admin/reports', function () { return view('admin.reports'); })->name('admin.reports');
Route::get('/admin/settings', function () { return view('admin.settings'); })->name('admin.settings');

// Admin search used by the topbar search form — simple demo handler
Route::get('/admin/search', function (Request $request) {
    $q = $request->query('q');
    // For now show dashboard and pass search query for demo filtering in templates
    return view('admin.dashboard', ['searchQuery' => $q]);
})->name('admin.search');

// General logout route used by admin sidebar form and other logout buttons
Route::post('/logout', function (Request $request) {
    // Invalidate session and regenerate CSRF token
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // If the logout request came from admin area, send to admin login page
    if ($request->is('admin/*')) {
        return redirect()->route('admin.login');
    }

    // Otherwise redirect to buyer login as a reasonable default
    return redirect()->route('buyer.login');
})->name('logout');

// Admin-specific logout route — ensures admin users are redirected back to admin login
Route::post('/admin/logout', function (Request $request) {
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('admin.login');
})->name('admin.logout');
