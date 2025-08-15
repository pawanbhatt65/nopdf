// File Upload Handling
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('fileInput');
    const dropZone = document.getElementById('dropZone');
    const pdfForm = document.getElementById('pdfForm');
    const fileNameDisplay = document.getElementById('fileNameDisplay');
    const loadingIndicator = document.getElementById('loadingIndicator');
    const resultSection = document.getElementById('resultSection');
    const extractedTextContainer = document.getElementById('extractedText');
    const copyButton = document.getElementById('copyButton');

    // Only initialize if elements exist (for pages that use this functionality)
    if (fileInput && dropZone) {
        // File Input Change Event
        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        // Drag and Drop Events
        ['dragover', 'dragenter'].forEach(eventName => {
            dropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('active');
            }, false);
        });

        ['dragleave', 'dragend'].forEach(eventName => {
            dropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('active');
            }, false);
        });

        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.remove('active');

            const dt = e.dataTransfer;
            const files = dt.files;

            handleFiles(files);
        }, false);
    }

    // Form submission handling
    if (pdfForm) {
        loadingIndicator.classList.add('hidden');
        loadingIndicator.classList.remove("loading-indicator");
        pdfForm.addEventListener('submit', function() {
            if (loadingIndicator) {
                loadingIndicator.classList.remove('hidden');
                loadingIndicator.classList.add("loading-indicator");
            } else {
                loadingIndicator.classList.add('hidden');
                loadingIndicator.classList.remove("loading-indicator");
            }
        });
    }

    // Copy button functionality
    if (copyButton && extractedTextContainer) {
        copyButton.addEventListener('click', function() {
            const textToCopy = extractedTextContainer.textContent;
            navigator.clipboard.writeText(textToCopy).then(function() {
                // Visual feedback
                const originalText = copyButton.textContent;
                copyButton.textContent = 'Copied!';
                copyButton.classList.add('bg-green-500');
                copyButton.classList.remove('bg-primary');

                setTimeout(function() {
                    copyButton.textContent = originalText;
                    copyButton.classList.remove('bg-green-500');
                    copyButton.classList.add('bg-primary');
                }, 2000);
            }).catch(function(err) {
                console.error('Could not copy text: ', err);
            });
        });
    }
});

// Handle selected files
function handleFiles(files) {
    if (files.length === 0) return;

    const fileInput = document.getElementById('fileInput');
    const fileNameDisplay = document.getElementById('fileNameDisplay');
    const pdfForm = document.getElementById('pdfForm');

    // Check if file is PDF
    const file = files[0];
    if (file.type !== 'application/pdf') {
        alert('Please select a PDF file');
        return;
    }

    // Display file name
    if (fileNameDisplay) {
        fileNameDisplay.textContent = file.name;
        fileNameDisplay.classList.remove('hidden');
    }

    // Set the file to the input
    if (fileInput) {
        fileInput.files = files;
    }

    // Auto submit the form
    if (pdfForm) {
        pdfForm.submit();
    }
}
