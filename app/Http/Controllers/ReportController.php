<?php

namespace App\Http\Controllers;

use App\Models\ServicesServicedoc;
use App\Services\ServiceDocPdfService;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function exportSdPdf(int $id, ServiceDocPdfService $pdfService)
    {
        $sd = ServicesServicedoc::with('user')->findOrFail($id);

        try {
            $pdfContent = $pdfService->generate($sd);
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('homepage')
                ->with('warning', $e->getMessage());
        }

        $filename = 'servisny_list_' . ($sd->sd_number ?? $sd->id) . '.pdf';

        return new Response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}