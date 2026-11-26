<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use Barryvdh\DomPDF\Facade\Pdf;

class RepairPdfController
{
    public function download($id)
    {
        $repair = Repair::with('ship.ownerShip')->findOrFail($id);
        $pdf = Pdf::loadView('pdf.repair_invoice', compact('repair'));

        return $pdf->download('zlecenie_naprawy_' . $repair->id . '.pdf');
    }
}
