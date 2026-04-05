<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HostController extends Controller
{
    public function hostRequest()
    {

        return view('host.host_request');
    }


        public function hostUsers()
    {

        return view('host.host_users');
    }
}
