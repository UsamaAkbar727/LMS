<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class User extends Controller
{
    function getUser($name)
    {
        return view("welcome", ["name" => $name]);
    }

    function print()
    {
        echo "Hello";
    }

    function login($email, $pass)
    {
        if ($email === "usmajaat@gmail.com" && $pass === "Us@43871") {
            return view("auth.login");
        }else{
            return redirect("/");
        }
    }
}
