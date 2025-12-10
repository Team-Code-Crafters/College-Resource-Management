<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\ResourceController;
use App\Mail\UserRegister;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;
use App\Models\Customer;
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

Route::get('/', function () {
    return view('welcome');
});

//Admin
Route::get('adminhome', [AdminController::class, 'adminhome'])->name('adminhome');
Route::get('loginadmin', [LoginController::class, 'AdminLogin'])->name('loginadmin');
Route::post('adminlogin_process', [LoginController::class, 'adminlogin_process'])->name('adminlogin_process');
Route::get('resource', [ResourceController::class, 'adminresource'])->name('resource');
Route::post('resourse_insert', [ResourceController::class, 'resourse_insert'])->name('resourse_insert');
Route::get('viewresource', [ResourceController::class, 'viewresource'])->name('viewresource');
Route::get('editresource/{resourceid}', [ResourceController::class, 'editresource'])->name('editresource');
Route::post('update_resource/{resource}', [ResourceController::class, 'update_resource'])->name('update_resource');
Route::get('deleteresource/{resourceid}', [ResourceController::class, 'deleteresource'])->name('deleteresource');


//categoryinsertfunction

Route::get('category', [ResourceController::class, 'categoryview'])->name('category');
Route::get('categoryview', [CategoryController::class, 'viewcategory'])->name('categoryview');
Route::post('category_insert', [CategoryController::class, 'category_insert'])->name('category_insert');



Route::get('editcategory/{categoryid}', [CategoryController::class, 'editcategory'])->name('editcategory');
Route::post('update_category/{category}', [CategoryController::class, 'update_category'])->name('update_category');
Route::get('deletecategory/{categoryid}', [CategoryController::class, 'deletecategory'])->name('deletecategory');

Route::get('viewcustomer', [AdminController::class, 'regview'])->name('viewcustomer');
Route::get('bookingdetails', [AdminController::class, 'bookingdetails'])->name('bookingdetails');
Route::get('bookingsingleview/{bookingid}', [AdminController::class, 'bookingsingleview'])->name('bookingsingleview');
Route::post('remark', [AdminController::class, 'remark'])->name('remark');

Route::get('logout', [LogoutController::class, 'logout'])->name('logout');
 Route::get('datewisereport', [ReportController::class, 'datewisereport'])->name('datewisereport');
 Route::get('bookingreport', [ReportController::class, 'bookingreport'])->name('bookingreport');
//Guest
Route::get('', [GuestController::class, 'guesthome'])->name('guesthome');
Route::get('customerreg', [CustomerController::class, 'customer'])->name('customerreg');
Route::post('customer_insert', [CustomerController::class, 'customer_insert'])->name('customer_insert');
Route::get('loginmember', [GuestController::class, 'MemberLogin'])->name('loginmember');
Route::post('memberlogin_process', [GuestController::class, 'memberlogin_process'])->name('memberlogin_process');
// Route::get('logout', [GuestController::class, 'logout'])->name('logout');

//customer
Route::get('customerhome', [CustomerController::class, 'customerhome'])->name('customerhome');
Route::get('requirementview/{categoryid}', [CustomerController::class, 'requirementview'])->name('requirementview');
Route::post('resourceview', [CustomerController::class, 'resourceview'])->name('resourceview');
Route::get('booking', [BookingController::class, 'bookings'])->name('booking');
Route::get('requestbookingview/{categoryid}', [CustomerController::class, 'requestbookingview'])->name('requestbookingview');
Route::post('resoursebooking_insert', [BookingController::class, 'resoursebooking_insert'])->name('resoursebooking_insert');
Route::get('Viewprofile',[CustomerController::class,'Viewprofile'])->name('Viewprofile');





