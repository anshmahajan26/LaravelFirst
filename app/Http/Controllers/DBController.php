<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//this we add 
use Illuminate\Support\Facades\DB;

class DBController extends Controller
{
    function user(){
        $users= DB::select('select * from users');
        return view('users',['users' => $users]);

    }
}
