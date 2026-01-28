<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PdfController extends Controller
{
    public function exportRegistrationProof()
    {
        $user = Auth::user();
        $user->load(['province', 'regency', 'religion']); // Ensure relations are loaded

        $pdf = Pdf::loadView('pdf.registration_proof', compact('user'));
        return $pdf->download('bukti-pendaftaran-tangankita.pdf');
    }
}
