<?php

namespace App\Http\Controllers;

class SharedController extends Controller
{
    public function notifications() { return view('shared.notifications'); }
    public function attendance()    { return view('shared.attendance'); }
    public function leave()         { return view('shared.leave'); }
    public function crm()           { return view('shared.crm'); }
}
