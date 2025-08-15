<?php

use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', [PdfController::class, 'index']);

// PDF2Text tool routes
Route::get('/pdf-2-text', [PdfController::class, 'showPdf2TextTool'])->name('pdf2text.tool');
Route::post('/extract-text', [PdfController::class, 'extractText'])->name('extract.text');

// PDF2Image tool routes
Route::get('/pdf-2-image', [PdfController::class, 'showPdf2ImageTool'])->name('pdf2image.tool');
Route::post('/convert-image', [PdfController::class, 'convertPdf2Image'])->name('pdf2image.image');

// merge pdf routes
Route::get('/merge-pdf', [PdfController::class, 'mergePDF'])->name(('mergePDF.tool'));
Route::post('/merge-pdf', [PdfController::class, 'postMergePdf'])->name('post.mergePDF');

// split pdf routes
Route::get('/split-pdf', [PdfController::class, 'splitPdf'])->name('splitPdf.tool');
Route::post('/split-pdf', [PdfController::class, 'postSplitPdf'])->name('post.splitPdf');

// compress pdf
Route::get('/compress-pdf', [PdfController::class, 'getCompressPdf'])->name('compressPdf.tool');
Route::post('/compress-pdf', [PdfController::class, 'postCompressPdf'])->name('post.compressPdf');

// pdf to word
Route::get('pdf-2-word', [PdfController::class, 'pdf2Word'])->name('pdf2Word.tool');
Route::post('/pdf-2-word', [PdfController::class, 'postPdf2Word'])->name('post.postPdf2Word');

// privacy-policy
Route::get('privacy-policy', [PdfController::class, 'getPrivacyPolicy'])->name('get.privacyPolicy');
