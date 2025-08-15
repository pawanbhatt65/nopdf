<!-- Footer Section -->
<footer class="container mx-auto px-4 py-8 mt-12 border-t border-gray-200">
    <div class="flex flex-col md:flex-row justify-between items-center text-center">
        <div class="mb-4 md:mb-0">
            <p class="text-gray-600">&copy; {{ date('Y') }} NoPDF. All rights reserved.</p>
        </div>
        <div class="flex space-x-4">
            <a href="{{ route('get.privacyPolicy') }}" class="text-gray-600 hover:text-primary">Privacy Policy</a>
            {{-- <a href="#" class="text-gray-600 hover:text-primary">Terms of Service</a>
            <a href="#" class="text-gray-600 hover:text-primary">Contact</a> --}}
        </div>
    </div>
</footer>
