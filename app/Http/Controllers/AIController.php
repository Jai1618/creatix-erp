<?php

namespace App\Http\Controllers;

class AIController extends Controller
{
    public function assistant()   { return view('shared.ai-assistant'); }
    public function assignments() { return view('shared.ai-assignments'); }
}
