<?php
namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfParser\CrossReference\CrossReferenceException;
use Smalot\PdfParser\Parser;
use Spatie\PdfToImage\Pdf;
use Symfony\Component\HttpFoundation\Response;

class PdfController extends Controller
{
    /**
     * Show the PDF2Text tool page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Show the PDF2Text tool page.
     *
     * @return \Illuminate\View\View
     */
    public function showPdf2TextTool()
    {
        return view('pdf2text-tool');
    }

    /**
     * Show the PDF to Image tool page.
     *
     * @return \Illuminate\View\View
     */
    public function showPdf2ImageTool()
    {
        return view('pdf2image-tool');
    }

    /**
     * show merge pdf page
     */
    public function mergePDF()
    {
        return view('mergepdf');
    }

    /**
     * show split pdf page
     */
    public function splitPdf()
    {
        return view('splitpdf');
    }

    /**
     * compress pdf page
     */
    public function getCompressPdf()
    {
        return view('compressPdf');
    }

    /**
     * pdf 2 word page
     */
    public function pdf2Word()
    {
        return view('pdf2Word');
    }

    /**
     * Process the uploaded PDF file and extract text.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function extractText(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'pdfFile' => 'required|file|mimes:pdf|max:10240', // Max 10MB
        ]);

        // Get the uploaded file
        $file     = $request->file('pdfFile');
        $fileName = $file->getClientOriginalName();

        // Generate a unique name for the file
        $uniqueFileName = Str::uuid() . '.pdf';

        // Store the file temporarily
        $filePath = $file->storeAs('temp', $uniqueFileName);
        $fullPath = Storage::path($filePath);

        try {
            // Create PDF Parser instance
            $parser = new Parser();

            // Parse PDF file
            $pdf = $parser->parseFile($fullPath);

            // Extract text from PDF
            $extractedText = $pdf->getText();

            // If text is empty, try extracting page by page
            if (empty(trim($extractedText))) {
                $extractedText = '';
                $pages         = $pdf->getPages();

                foreach ($pages as $pageNumber => $page) {
                    $extractedText .= "Page " . ($pageNumber + 1) . ":\n";
                    $extractedText .= $page->getText() . "\n\n";
                }
            }

            // If still empty, show an error message
            if (empty(trim($extractedText))) {
                $extractedText = "No text could be extracted from this PDF. The file might be scanned images or protected.";
            }

        } catch (Exception $e) {
            // Handle any errors during PDF parsing
            $extractedText = "Error extracting text: " . $e->getMessage();
        } finally {
            // Clean up - delete the temporary file
            Storage::delete($filePath);
        }

        // Return the extracted text
        return view('pdf2text-tool', [
            'extractedText' => $extractedText,
            'fileName'      => $fileName,
        ]);
    }

    /**
     * Process the uploaded PDF file convert to image
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function convertPdf2Image(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'pdfFile'     => 'required|file|mimes:pdf|max:10240',
            'imageFormat' => 'required',
            'dpi'         => 'required',
        ]);

        $pdfPath = $request->file('pdfFile')->store('pdfs');
        $pdf     = new Pdf(storage_path('app/' . $pdfPath));

        // Get the total number of pages
        $pageCount = $pdf->getNumberOfPages();

        // Specify the output directory
        $outputDirectory = 'images';
        Storage::makeDirectory($outputDirectory);

        $imagePaths = [];

        for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
            $imageName = 'page_' . $pageNumber . '.' . $request->imageFormat;
            $imagePath = $outputDirectory . '/' . $imageName;
            $pdf->selectPage($pageNumber)->saveImage(storage_path('app/' . $imagePath));
            $imagePaths[] = $imagePath;
        }

        // You can now access the converted images using the paths stored in $imagePaths

        return response()->json(['message' => 'PDF converted to images', 'images' => $imagePaths]);
    }

    /**
     * procee the merge pdf
     */
    public function postMergePdf(Request $request)
    {
        $request->validate([
            'pdfFile'   => 'required|array',
            'pdfFile.*' => 'mimes:pdf',
        ]);

        if ($request->hasFile('pdfFile')) {
            $pdf = new Fpdi();
            foreach ($request->file('pdfFile') as $key => $value) {
                try {
                    $pageCount = $pdf->setSourceFile($value->getPathName());
                    for ($i = 0; $i < $pageCount; $i++) {
                        $pdf->AddPage();
                        $tplit = $pdf->importPage($i + 1);
                        $pdf->useTemplate($tplit);
                    }
                } catch (\setasign\Fpdi\PdfParser\PdfParserException $e) {
                    $notification = [
                        'message'    => 'One of the PDF files is encrypted and cannot be merged.',
                        'alert-type' => 'error',
                    ];
                    return back()->with($notification);
                }
            }
            // return response($pdf->output())->download($pdf->output())->header('Content-Type', 'application/pdf');
            return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="merged.pdf"');
        }
    }

    /**
     * split pdf process
     */
    public function postSplitPdf(Request $request)
    {
        $request->validate([
            'pdfFile' => 'required|mimes:pdf',
        ]);

        $file            = $request->file('pdfFile');
        $originalPdfPath = $file->getPathname();

        try {
            $pdf       = new Fpdi();
            $pageCount = $pdf->setSourceFile($originalPdfPath);
        } catch (CrossReferenceException $e) {
            return back()->with([
                'message'    => 'This PDF is encrypted and cannot be split.',
                'alert-type' => 'error',
            ]);
        } catch (\Exception $e) {
            return back()->with([
                'message'    => 'Something went wrong while processing the PDF.',
                'alert-type' => 'error',
            ]);
        }

        $zip         = new \ZipArchive();
        $zipFileName = 'split_pdfs.zip';
        $zipFilePath = storage_path($zipFileName);

        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            for ($i = 1; $i <= $pageCount; $i++) {
                $newPdf = new Fpdi();
                $newPdf->AddPage();

                $newPdf->setSourceFile($originalPdfPath);
                $tplId = $newPdf->importPage($i);
                $newPdf->useTemplate($tplId);

                $tempPath = storage_path("app/temp_page_{$i}.pdf");
                $newPdf->Output($tempPath, 'F');

                $zip->addFile($tempPath, "page_{$i}.pdf");
            }
            $zip->close();

            for ($i = 1; $i <= $pageCount; $i++) {
                $tempPath = storage_path("app/temp_page_{$i}.pdf");
                @unlink($tempPath);
            }

            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } else {
            return response()->json(['error' => 'Failed to create ZIP archive'], 500);
        }
    }

    /**
     * compress pdf process
     */
    public function postCompressPdf(Request $request)
    {
        $request->validate([
            'pdfFile' => 'required|mimes:pdf',
        ]);

        $file           = $request->file('pdfFile');
        $originalPath   = $file->getPathname();
        $compressedPath = storage_path('app/public/compressed_' . time() . '.pdf');

        $command = "gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook -dNOPAUSE -dQUIET -dBATCH -sOutputFile={$compressedPath} {$originalPath}";

        exec($command, $output, $return_var);

        if ($return_var !== 0 || ! file_exists($compressedPath)) {
            return response()->json(['status' => 'error', 'message' => 'Compression failed.']);
        }

        return response()->download($compressedPath)->deleteFileAfterSend(true);
    }

    /**
     * pdf to word tool process
     */
    public function postPdf2Word(Request $request)
    {
        $request->validate([
            'pdfFile' => 'required|mimes:pdf|max:10240', // Max 10 MB
        ]);

        $pdfFile = $request->file('pdfFile');

        $text = '';
        try {
            $parser = new Parser();
            // This is where the encrypted PDF throws error
            $pdf = $parser->parseFile($pdfFile->getPathName());

            // This line only runs if the above line succeeds
            $text = $pdf->getText();
        } catch (Exception $e) {
            return back()->with([
                'message'    => 'This PDF is encrypted or cannot be processed.',
                'alert-type' => 'error',
            ]);
        }

        // Create Word document
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $section->addText($text);

        // Save to temporary file
        $filename = 'converted_' . time() . '.docx';
        $tempPath = storage_path('app/' . $filename);
        $writer   = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempPath);

        // Return download response
        return response()->download($tempPath, $filename)->deleteFileAfterSend(true);
    }

    /**
     * privacy-policy page
     */
    public function getPrivacyPolicy()
    {
        return view('privacyPolicy');
    }
}
