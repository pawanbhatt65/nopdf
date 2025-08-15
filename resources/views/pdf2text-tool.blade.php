@extends('layouts.master')

@section('title', 'NoPDF - Extract Text from PDF Files')

@section('styles')
    <style>
        /* Additional styles specific to this page can go here */
    </style>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="container mx-auto px-4 py-12 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Extract Text from PDF Files</h1>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">Free online tool to extract text from PDF documents. No
            installation required, works on all platforms.</p>

        <div class="bg-white rounded-lg shadow-lg p-8 max-w-4xl mx-auto">
            <form id="pdfForm" action="{{ route('extract.text') }}" method="post" enctype="multipart/form-data">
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
            </form>
        </div>

        @if (isset($extractedText))
            <div id="resultSection" class="mt-8 bg-white rounded-lg shadow-lg p-8 max-w-4xl mx-auto">
                <h3 class="text-xl font-bold mb-4">Extracted Text from: {{ $fileName ?? 'PDF File' }}</h3>
                <div class="bg-gray-50 p-4 rounded border overflow-auto result-container">
                    <pre id="extractedText" class="whitespace-pre-wrap text-sm">{{ $extractedText }}</pre>
                </div>
                <div class="mt-4 flex justify-end">
                    <button id="copyButton"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-lg transition duration-300 mr-2">
                        Copy Text
                    </button>
                    <a href="{{ url('/pdf-2-text') }}"
                        class="bg-primary hover:bg-primary/90 text-white font-medium py-2 px-4 rounded-lg transition duration-300">
                        Extract Another PDF
                    </a>
                </div>
            </div>
        @endif

        <div id="loadingIndicator" class="hidden mt-8">
            <svg class="spinner h-10 w-10 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <p class="mt-3 text-gray-600">Processing your PDF...</p>
        </div>
    </section>

    <!-- Why Choose Our PDF2Text Tool Section -->
    <section class="container mx-auto px-4 py-16">
        <h2 class="text-2xl font-bold text-center mb-12">Why Choose Our PDF2Text Tool?</h2>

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
                <h4 class="text-xl font-semibold mb-2">Fast Processing</h4>
                <p class="text-gray-600">Extract text from your PDF files in seconds with our high-speed processing.</p>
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
                <h4 class="text-xl font-semibold mb-2">Free to Use</h4>
                <p class="text-gray-600">Our tool is completely free with no hidden costs or subscription fees.</p>
            </div>

            <!-- Feature 4 -->
            <div class="feature-card bg-white p-6 rounded-lg shadow-md">
                <div class="bg-primary/10 p-3 rounded-full w-14 h-14 flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-primary" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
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
        // Any additional page-specific JavaScript can go here
    </script>
@endsection
