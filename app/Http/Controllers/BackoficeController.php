<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BackoficeController extends Controller
{

    public function dashboard(){
        return view('backoffice.pages.dashboard');

    }

    public function clients(){

        return view('backoffice.pages.clients.index');
    }

    public function inventaire()
    {
        return view('backoffice.pages.inventaire.index');
    }
}
