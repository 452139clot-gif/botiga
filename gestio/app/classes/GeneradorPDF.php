<?php

namespace App\Classes;

// use Dompdf\Dompdf;

class GeneradorPDF
{
    public static function generar(string $html, string $nomFitxer): void
    {
        // TODO: Implementar DomPDF real
        // $dompdf = new Dompdf();
        // $dompdf->loadHtml($html);
        // $dompdf->render();
        // $dompdf->stream($nomFitxer);

        // Simulació
        echo "<h1>Simulació PDF: $nomFitxer</h1>";
        echo $html;
    }
}
