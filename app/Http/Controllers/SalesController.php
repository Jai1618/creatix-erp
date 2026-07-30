<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalesController extends Controller
{
    // ── Dashboard ──────────────────────────────────────────────
    public function dashboard()
    {
        return view('sales.dashboard');
    }

    // ── Lead Management ────────────────────────────────────────
    public function leads()
    {
        return view('sales.leads.index');
    }

    public function leadsNew()
    {
        return view('sales.leads.new');
    }

    public function leadsStatus()
    {
        return view('sales.leads.status');
    }

    public function leadsNotes()
    {
        return view('sales.leads.notes');
    }

    public function leadsFollowup()
    {
        return view('sales.leads.followup');
    }

    // ── Admission Management ───────────────────────────────────
    public function admission()
    {
        return view('sales.admission.index');
    }

    public function admissionRegister()
    {
        return view('sales.admission.register');
    }

    public function admissionDocuments()
    {
        return view('sales.admission.documents');
    }

    public function admissionFees()
    {
        return view('sales.admission.fees');
    }

    public function admissionDiscount()
    {
        return view('sales.admission.discount');
    }

    public function admissionReceipt()
    {
        return view('sales.admission.receipt');
    }

    // ── Student Management ─────────────────────────────────────
    public function students()
    {
        return view('sales.students.index');
    }

    public function studentProfile()
    {
        return view('sales.students.profile');
    }

    public function studentCourses()
    {
        return view('sales.students.courses');
    }

    public function studentFeeStatus()
    {
        return view('sales.students.fee-status');
    }

    // ── Reports ────────────────────────────────────────────────
    public function reports()
    {
        return view('sales.reports.index');
    }

    public function reportsLeads()
    {
        return view('sales.reports.leads');
    }

    public function reportsAdmission()
    {
        return view('sales.reports.admission');
    }

    public function reportsSales()
    {
        return view('sales.reports.sales');
    }
}
