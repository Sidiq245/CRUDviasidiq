<?php

namespace App\Http\Controllers;

use App\Models\LogEntry;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportLogController extends Controller
{
    public function exportPdf()
    {
        // Ambil semua data log dari database
        $logs = LogEntry::all();

        // Buat file PDF dengan tampilan yang sudah disiapkan
        $pdf = Pdf::loadView('exports.logbook-pdf', compact('logs'));

        // Download file PDF
        return $pdf->download('logbook_' . date('Y-m-d') . '.pdf');
    }
}