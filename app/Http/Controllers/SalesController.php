<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class SalesController extends Controller
{
    // ── Dashboard ──────────────────────────────────────────────
    public function dashboard() { return Inertia::render('Sales/Dashboard'); }

    // ── Lead Management ────────────────────────────────────────
    public function leads()        { return Inertia::render('Sales/Leads/Index'); }
    public function leadsNew()     { return Inertia::render('Sales/Leads/New'); }
    public function leadsStatus()  { return Inertia::render('Sales/Leads/Status'); }
    public function leadsNotes()   { return Inertia::render('Sales/Leads/Notes'); }
    public function leadsFollowup(){ return Inertia::render('Sales/Leads/Followup'); }

    // ── Admission Management ───────────────────────────────────
    public function admission()          { return Inertia::render('Sales/Admission/Index'); }
    public function admissionRegister()  { return Inertia::render('Sales/Admission/Register'); }
    public function admissionDocuments() { return Inertia::render('Sales/Admission/Documents'); }
    public function admissionFees()      { return Inertia::render('Sales/Admission/Fees'); }
    public function admissionDiscount()  { return Inertia::render('Sales/Admission/Discount'); }
    public function admissionReceipt()   { return Inertia::render('Sales/Admission/Receipt'); }

    // ── Student Management ─────────────────────────────────────
    public function students()       { return Inertia::render('Sales/Students/Index'); }
    public function studentProfile() { return Inertia::render('Sales/Students/Profile'); }
    public function studentCourses() { return Inertia::render('Sales/Students/Courses'); }
    public function studentFeeStatus(){ return Inertia::render('Sales/Students/FeeStatus'); }

    // ── Reports ────────────────────────────────────────────────
    public function reports()           { return Inertia::render('Sales/Reports/Index'); }
    public function reportsLeads()      { return Inertia::render('Sales/Reports/Leads'); }
    public function reportsAdmission()  { return Inertia::render('Sales/Reports/Admission'); }
    public function reportsSales()      { return Inertia::render('Sales/Reports/Sales'); }
}
