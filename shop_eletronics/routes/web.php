<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

//home
Route::get('/', [HomeController::class, 'home']);
// ----------------------------------
//phân quyền
Route::get('/login', [UserController::class, 'login']);
Route::post('/login_submit', [UserController::class, 'login_submit']);
//register
Route::get('/register', [UserController::class, 'register']);
Route::post('/register_submit', [UserController::class, 'register_submit']);
//log out
Route::get('/logout', [UserController::class, 'logout']);
// ----------------------------------
//Admin
Route::middleware('admin')->group(function () {
//>>>>>>>> PRODUCTS <<<<<<<<
    Route::get('/manage', [UserController::class, 'manage']);
    Route::get('/products', [ProductController::class, 'list']);
    //adđ
    Route::get('/add', [ProductController::class, 'add']);
    Route::post('/addsp', [ProductController::class, 'add_sp']);
    //dele
    Route::get('/del/{id}', [ProductController::class, 'del']);
    //edit
    Route::get('/edit/{id}', [ProductController::class, 'edit']);
    Route::post('/edit_submit/{id}', [ProductController::class, 'edit_submit']);
    //find by name
    Route::get('/find', [ProductController::class, 'findName']);

//>>>>>>>>> CATEGORIES <<<<<<<<<<
    Route::get('/categories', [CategoryController::class, 'list']);
    //add
    Route::get('/categories/add', [CategoryController::class, 'add']);
    Route::post('categories/add_cate', [CategoryController::class, 'add_submit']);
    //edit
    Route::get('/categories/edit/{id}', [CategoryController::class, 'edit']);
    Route::post('/categories/edit_submit/{id}', [CategoryController::class, 'edit_submit']);
    //delete
    Route::get('/categories/del/{id}', [CategoryController::class, 'del']);
    //find by name
    Route::get('/categories/find', [CategoryController::class, 'find']);
});

//add cart
Route::get('/cart/add/{id}',[HomeController::class,'add_cart']);
//cart
Route::get('/cart',[HomeController::class,'cart']);
//cart_ delete
Route::get('/cart/del/{id}',[HomeController::class,'del']);
//cart_increase_pd
Route::get('/cart/inc/{id}',[HomeController::class,'inc']);
Route::get('/cart/dec/{id}',[HomeController::class,'dec']);

//Checkout
Route::get('/checkout',[HomeController::class,'checkout']);

//danh sach order
Route::get('/orders',[HomeController::class,'orders']);