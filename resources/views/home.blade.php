@extends('layouts.master')

@section('title', 'NoPDF - Free Online PDF Tools')

@section('content')
    <!-- Hero Section -->
    <section class="container mx-auto px-4 py-12 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Free Online PDF Tools</h1>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">All the tools you need to work with PDFs in one place. 100%
            free and easy to use.</p>
    </section>

    <!-- Tools Grid Section -->
    <section class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <!-- PDF to Text Tool -->
            <a href="{{ url('/pdf-2-text') }}"
                class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 flex flex-col items-center text-center">
                <div class="bg-primary/10 p-4 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">PDF to Text</h3>
                <p class="text-gray-600 text-sm">Extract text from PDF files quickly and easily.</p>
            </a>

            <!-- PDF to Image Tool (Placeholder) -->
            {{-- <a href="{{ url('/pdf-2-image') }}"
                class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 flex flex-col items-center text-center">
                <div class="bg-primary/10 p-4 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">PDF to Image</h3>
                <p class="text-gray-600 text-sm">Convert PDF pages to images in various formats.</p>
            </a> --}}

            <!-- Merge PDF Tool (Placeholder) -->
            <a href="{{ route('mergePDF.tool') }}"
                class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 flex flex-col items-center text-center">
                <div class="bg-primary/10 p-4 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Merge PDF</h3>
                <p class="text-gray-600 text-sm">Combine multiple PDF files into one document.</p>
            </a>

            <!-- Split PDF Tool (Placeholder) -->
            <a href="{{ route('splitPdf.tool') }}"
                class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 flex flex-col items-center text-center">
                <div class="bg-primary/10 p-4 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 11v-3m0 0h3m-3 0H8m0 0v3m0-3V8" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Split PDF</h3>
                <p class="text-gray-600 text-sm">Extract pages from a PDF or split into multiple files.</p>
            </a>

            <!-- Compress PDF Tool (Placeholder) -->
            {{-- <a href="{{ route('compressPdf.tool') }}"
                class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 flex flex-col items-center text-center">
                <div class="bg-primary/10 p-4 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Compress PDF</h3>
                <p class="text-gray-600 text-sm">Reduce file size while maintaining quality.</p>
            </a> --}}

            <!-- PDF to Word Tool (Placeholder) -->
            <a href="{{ route('pdf2Word.tool') }}"
                class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 flex flex-col items-center text-center">
                <div class="bg-primary/10 p-4 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">PDF to Word</h3>
                <p class="text-gray-600 text-sm">Convert PDF to editable Word documents.</p>
            </a>

            <!-- Protect PDF Tool (Placeholder) -->
            {{-- <a href="#"
                class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 flex flex-col items-center text-center">
                <div class="bg-primary/10 p-4 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Protect PDF</h3>
                <p class="text-gray-600 text-sm">Add password protection to your PDF files.</p>
            </a> --}}

            <!-- Rotate PDF Tool (Placeholder) -->
            {{-- <a href="#"
                class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 flex flex-col items-center text-center">
                <div class="bg-primary/10 p-4 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-primary" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Rotate PDF</h3>
                <p class="text-gray-600 text-sm">Rotate PDF pages to the correct orientation.</p>
            </a> --}}
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="container mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center mb-12">Why Choose Our PDF Tools?</h2>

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
                <p class="text-gray-600">Process your PDF files in seconds with our high-speed tools.</p>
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
                <p class="text-gray-600">All our tools are completely free with no hidden costs or subscription fees.</p>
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
