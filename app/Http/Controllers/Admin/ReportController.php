<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function exportPDF()
    {
        $users = \App\Models\User::all();
        $payments = \App\Models\Payment::with('user')->latest()->get();
        $stats = [
            'active_users' => \App\Models\User::where('status', 'active')->count(),
            'monthly_income' => \App\Models\Payment::whereMonth('created_at', now()->month)->sum('amount'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.report-pdf', compact('users', 'payments', 'stats'));

        return $pdf->download('reporte-gimnasio.pdf');
    }
}
