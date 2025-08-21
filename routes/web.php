<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return view('user');

});
 

Route::view('/','about');
Route::view('/adm','admin.login');

Route::get('/name',[UserController::class,'getname']);
Route::get('/cast/{cast}',[UserController::class,'getcast']);
Route::get('/admin',[UserController::class,'adminlogin']);
Route::get('/userHome',[UserController::class,'userHome']);

//LECTURE 01

// Route::get('/', function () {
//     $arr = "UsmaaJatt";
//     return view('welcome',["arr"=>$arr]);
// });
// Route::redirect("/index","/home");

// Route::view("/index","home");

// Route::get('/home/{name}/{id}',function($name, $id){
//     echo $name;
//     $arr = "Usama Akbar";
//     return view('home',["name"=>$name, "id"=>$id, "arr"=>$arr]);
// });
 





// Route::get("/index/{id}/{name}",function ($id,$name) {
//     return view("home",["id"=>$id,"name"=>$name]);
// });

// // LECTURE 02

// Route::get("/index/{name}",[User::class,"getUser"]);
// Route::get("print",[User::class,"print"]);
// Route::get("/login/{email}/{pass}",[User::class,"login"]);