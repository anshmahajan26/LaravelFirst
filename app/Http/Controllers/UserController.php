<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function addUser(Request $request){
        echo "add user function called";
       echo "user name $request->username";
       echo "<br>";
       echo "user city $request->city";
       echo "<br>";
       echo "user email is $request->email";
    }
}
