<?php
use Illuminate\Support\Facades\Route;
use App\Models\{Service,Master,Promotion,Review};
Route::get('/',function(){return view('home.index',['services'=>Service::where('is_active',true)->with('category')->get(),'masters'=>Master::where('is_active',true)->with('user')->get(),'promotions'=>Promotion::where('is_active',true)->get(),'reviews'=>Review::where('is_published',true)->latest()->limit(6)->get()]);})->name('home');
Route::view('/login','auth.login')->name('login');
Route::view('/portal','portal.index')->name('portal');
