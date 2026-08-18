<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ReceptionistController extends Controller
{
    public function dashboard() { return Inertia::render('Receptionist/Dashboard'); }
}
