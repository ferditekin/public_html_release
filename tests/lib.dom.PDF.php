<?php

namespace App\Services;

use DOMDocument;
use Dompdf\Dompdf;
use Dompdf\Options;

class XmlToPdfConverter
{
    private string $xmlFilePath;

    public function __construct(string $xmlFilePath)
    {
        $this->xmlFilePath = $xmlFilePath;
    }

    public function generatePdf(): void
    {
        // 1. Load and parse the XML file using DOMDocument
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->load($this->xmlFilePath);

        // 2. Extract data from XML nodes (modify tag names to match your XML structure)
        $title = $dom->getElementsByTagName('Title')->item(0)?->nodeValue ?? 'Untitled Report';
        $items = $dom->getElementsByTagName('Item');

        // 3. Construct an HTML string representation for Dompdf
        $html = '<html><head><style>';
        $html .= 'body { font-family: sans-serif; margin: 30px; color: #333; }';
        $html .= 'h1 { color: #0056b3; border-bottom: 2px solid #eee; padding-bottom: 10px; }';
        $html .= 'ul { line-height: 1.6; }';
        $html .= '</style></head><body>';
        $html .= '<h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1>';
        $html .= '<ul>';

        foreach ($items as $item) {
            $html .= '<li>' . htmlspecialchars($item->nodeValue, ENT_QUOTES, 'UTF-8') . '</li>';
        }

        $html .= '</ul></body></html>';

        // 4. Initialize Dompdf Options and instance
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new Dompdf($options);
        
        // 5. Load HTML and set paper size
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');

        // 6. Render PDF (Process geometry & font metrics)
        $dompdf->render();

        // 7. Output/Stream generated PDF directly to the browser
        $dompdf->stream('output.pdf', ['Attachment' => true]);
    }
}

?>