<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\PaginationService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class PdfController extends Controller
{
    public function generate(Book $book)
    {
        Log::info('PDF generation started', ['book_id' => $book->id]);

        // 1️⃣ Reuse PDF if exists
        if ($book->pdf_path && Storage::exists($book->pdf_path)) {
            Log::info('PDF reused', ['path' => $book->pdf_path]);

            return response()->download(
                storage_path("app/{$book->pdf_path}")
            );
        }

        // 2️⃣ Pagination
        $pages = PaginationService::split($book->content_html);

        Log::info('Pagination result', [
            'page_count' => count($pages),
            'pages' => $pages
        ]);

        if (count($pages) === 0) {
            Log::error('Pagination failed – no pages created');
            abort(500, 'Pagination failed');
        }

        // 3️⃣ Render pages → images (Puppeteer)
        $images = [];

        foreach ($pages as $index => $pageContent) {
            Log::info("Rendering page {$index}");

            $html = View::make('pdf.page', [
                'content'   => $pageContent,
                'watermark' => 'CONFIDENTIAL',
            ])->render();

            $htmlFile = storage_path("app/tmp_page_{$index}.html");
            $imgFile  = storage_path("app/tmp_page_{$index}.jpg");

            file_put_contents($htmlFile, $html);

            $command = sprintf(
                'node %s %s %s',
                escapeshellarg(base_path('node/render.js')),
                escapeshellarg($htmlFile),
                escapeshellarg($imgFile)
            );

            Log::info('Running puppeteer command', ['cmd' => $command]);

            exec($command, $output, $status);

            Log::info('Puppeteer result', [
                'status' => $status,
                'output' => $output
            ]);

            if (!file_exists($imgFile)) {
                Log::error('Image not generated', [
                    'expected_path' => $imgFile
                ]);
                abort(500, "Image generation failed for page {$index}");
            }

            $images[] = $imgFile;
        }

        // 4️⃣ Create PDF from images (🔥 WINDOWS FIX HERE)
        $dompdf = new Dompdf();

        $pdfHtml = '<html><body style="margin:0;padding:0;">';

        foreach ($images as $img) {
            $realPath = realpath($img);

            Log::info('Embedding image', [
                'original' => $img,
                'realpath' => $realPath
            ]);

            if ($realPath === false) {
                Log::error('Invalid image path', ['img' => $img]);
                abort(500, 'Invalid image path');
            }

            // ✅ WINDOWS DOMPDF FIX
            $imgUrl = 'file:///' . str_replace('\\', '/', $realPath);

            $pdfHtml .= '<img src="' . $imgUrl .
                        '" style="width:100%;page-break-after:always;">';
        }

        $pdfHtml .= '</body></html>';

        $dompdf->loadHtml($pdfHtml);
        $dompdf->setPaper('A4');
        $dompdf->render();

        // 5️⃣ Save PDF
        $pdfDir = storage_path("app/pdfs/{$book->id}");
        if (!is_dir($pdfDir)) {
            mkdir($pdfDir, 0755, true);
        }

        $pdfPath = "pdfs/{$book->id}/final.pdf";
        file_put_contents(
            storage_path("app/{$pdfPath}"),
            $dompdf->output()
        );

        $book->update([
            'pdf_path'         => $pdfPath,
            'page_count'       => count($images),
            'pdf_generated_at' => now(),
        ]);

        Log::info('PDF saved successfully', [
            'path' => $pdfPath,
            'pages' => count($images)
        ]);

        // 6️⃣ Cleanup temp files
        foreach ($images as $img) {
            @unlink($img);
        }

        foreach (glob(storage_path('app/tmp_page_*.html')) as $file) {
            @unlink($file);
        }

        Log::info('PDF generation completed');

        return response()->download(
            storage_path("app/{$pdfPath}")
        );
    }
}
