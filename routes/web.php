<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

// Route::get('/', function () {
//     return view('welcome');
// });

// frontend Routes:
Route::get('/', [HomeController::class, 'index'])->name('frontend.index');
Route::get('/about', [HomeController::class, 'about'])->name('frontend.about');
Route::get('/products', [HomeController::class, 'products'])->name('frontend.products');
Route::get('/product/premium-sona-masoori', [HomeController::class, 'premiumSonaMasoori'])->name('frontend.product.premium');
Route::get('/product/bpt-rice', [HomeController::class, 'bptRice'])->name('frontend.product.bpt');
Route::get('/product/hmt-rice', [HomeController::class, 'hmtRice'])->name('frontend.product.hmt');
Route::get('/product/jsr-rice', [HomeController::class, 'jsrRice'])->name('frontend.product.jsr');

Route::get('/certification', [HomeController::class, 'certification'])->name('frontend.certification');
Route::get('/packaging', [HomeController::class, 'packaging'])->name('frontend.packaging');
Route::get('/term', [HomeController::class, 'term'])->name('frontend.term');

Route::get('/contacts', [HomeController::class, 'contact'])->name('frontend.contact');



Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');