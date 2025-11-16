<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForumController;

Route::get('/' , [ForumController::class , 'home'])->name('home');
Route::get('/about' , [ForumController::class , 'about'])->name('about');
Route::get('/hotel' , [ForumController::class , 'hotel'])->name('hotel');
Route::get('/faq' , [ForumController::class , 'faq'])->name('faq');
Route::get('/contact' , [ForumController::class , 'contact'])->name('contact');
Route::get('/exhibit' , [ForumController::class , 'exhibit'])->name('exhibit');
Route::get('/gallery' , [ForumController::class , 'gallery'])->name('gallery');
Route::get('/blog' , [ForumController::class , 'blog'])->name('blog');
Route::get('/blog/{id}', [ForumController::class, 'show'])->name('blog.show');
Route::get('/programme' , [ForumController::class , 'programme'])->name('programme');
Route::get('/Intervenants' , [ForumController::class , 'Intervenants'])->name('Intervenants');
Route::get('/contact' , [ForumController::class , 'contact'])->name('contact');
Route::get('/visiteur' , [ForumController::class , 'visiteur'])->name('visiteur');
Route::get('/exibiteur' , [ForumController::class , 'exibiteur'])->name('exibiteur');
Route::post('/visiteur_contact' , [ForumController::class , 'visiteur_contact'])->name('visiteur_contact');
Route::post('/exibitor_contact' , [ForumController::class , 'exibitor_contact'])->name('exibitor_contact');
Route::post('/' , [ForumController::class , 'newsletter'])->name('newsletter');



Route::get('/language/{lang}', [ForumController::class, 'switchLanguage'])->name('switch.language');


Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
