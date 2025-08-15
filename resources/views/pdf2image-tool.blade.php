@extends('layouts.master')

@section('title', 'NoPDF - Convert PDF Pages to Images')

@section('styles')
    <style>
        /* Additional styles specific to this page can go here */
    </style>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="container mx-auto px-4 py-12 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Convert PDF to Images</h1>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">Free online tool to convert PDF pages to image formats like
            JPG, PNG, and more. No installation required.</p>

        <div class="bg-white rounded-lg shadow-lg p-8 max-w-4xl mx-auto">
            <form id="pdfForm" action="{{ route('pdf2image.image') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div id="dropZone"
                    class="drop-zone border-2 border-dashed border-gray-300 rounded-lg p-12 flex flex-col items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-400 mb-4" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    <p id="fileNameDisplay" class="text-lg text-gray-500 mb-4">Drag & drop your PDF file here</p>
                    <p class="text-sm text-gray-400 mb-6">or</p>
                    <input type="file" id="fileInput" name="pdfFile" class="file-input" accept="application/pdf" />
                    <label for="fileInput"
                        class="bg-primary hover:bg-primary/90 text-white font-medium py-3 px-6 rounded-lg transition duration-300 cursor-pointer">
                        Select PDF File
                    </label>
                </div>

                <div class="mt-6">
                    <h3 class="text-lg font-semibold mb-3">Conversion Options</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="imageFormat" class="block text-sm font-medium text-gray-700 mb-1">Image
                                Format</label>
                            <select id="imageFormat" name="imageFormat"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="jpg">JPG</option>
                                <option value="png">PNG</option>
                                <option value="webp">WebP</option>
                                <option value="tiff">TIFF</option>
                            </select>
                        </div>
                        <div>
                            <label for="dpi" class="block text-sm font-medium text-gray-700 mb-1">Resolution
                                (DPI)</label>
                            <select id="dpi" name="dpi"
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="72">72 DPI (Screen)</option>
                                <option value="150">150 DPI (Medium)</option>
                                <option value="300" selected>300 DPI (Print)</option>
                                <option value="600">600 DPI (High Quality)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <button type="submit"
                        class="bg-primary hover:bg-primary/90 text-white font-medium py-3 px-8 rounded-lg transition duration-300">
                        Convert to Images
                    </button>
                </div>
            </form>
        </div>

        <div id="loadingIndicator" class="hidden loading-indicator mt-8">
            <svg class="spinner h-10 w-10 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <p class="mt-3 text-gray-600">Converting your PDF to images...</p>
        </div>
    </section>

    <!-- Why Choose Our PDF2Image Tool Section -->
    <section class="container mx-auto px-4 py-16">
        <h2 class="text-2xl font-bold text-center mb-12">Why Choose Our PDF to Image Tool?</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="feature-card bg-white p-6 rounded-lg shadow-md">
                <div class="bg-primary/10 p-3 rounded-full w-14 h-14 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h4 class="text-xl font-semibold mb-2">High Quality</h4>
                <p class="text-gray-600">Convert PDF to high-quality images with customizable resolution settings.</p>
            </div>

            <!-- Feature 2 -->
            <div class="feature-card bg-white p-6 rounded-lg shadow-md">
                <div class="bg-primary/10 p-3 rounded-full w-14 h-14 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h4 class="text-xl font-semibold mb-2">100% Secure</h4>
                <p class="text-gray-600">Your files are automatically deleted after processing. We never store your
                    documents.</p>
            </div>

            <!-- Feature 3 -->
            <div class="feature-card bg-white p-6 rounded-lg shadow-md">
                <div class="bg-primary/10 p-3 rounded-full w-14 h-14 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h4 class="text-xl font-semibold mb-2">Multiple Formats</h4>
                <p class="text-gray-600">Convert to various image formats including JPG, PNG, WebP, and TIFF.</p>
            </div>

            <!-- Feature 4 -->
            <div class="feature-card bg-white p-6 rounded-lg shadow-md">
                <div class="bg-primary/10 p-3 rounded-full w-14 h-14 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                    </svg>
                </div>
                <h4 class="text-xl font-semibold mb-2">No Installation</h4>
                <p class="text-gray-600">Works directly in your browser. No need to download or install any software.</p>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // The file handling functionality is already in app.js
            // This is for any additional page-specific JavaScript
        });
    </script>
@endsection
