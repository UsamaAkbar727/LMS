<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use illuminate\Support\Facades\View;

class Usercontroller extends Controller
{
    // function getname() {
    //     echo "Usama";
    // }

    // function getcast($cast) {
    //     return view('welcome', ["cast"=> $cast]);

    // }

    function userHome(){
   $name = 'usama ';
   $users = ['usama','jutt','iqbal'];
   return view('home',["name"=>$name, "users"=>$users]);
 }

}


 