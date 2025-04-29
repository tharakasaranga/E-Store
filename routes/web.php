<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/Register',action: function(){
    return view('customerRegister');
})->name('customerRegister');

Route::resource('products',ProductController::class);
Route::resource('employees',EmployeeController::class);
Route::resource('customers',CustomerController::class);



Route::get('/adminLogin', function(){
    return view('AdminPages.dashboard');
})->name('adminLogin');



Route::post('/CusLogin', [CustomerController::class, 'login'])->name('CusLogin');


Route::get('/customers/place-order/{product}', [CustomerController::class, 'placeOrder'])->name('customers.placeOrder');
