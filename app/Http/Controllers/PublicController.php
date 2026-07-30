<?php

namespace App\Http\Controllers;

class PublicController extends Controller
{
    public function home()    { return view('public.home'); }
    public function login()   { return view('public.login'); }
    public function verify()  { return view('public.verify'); }
}
