@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')

@section('adminlte_css')
    @stack('css')
    @yield('css')
    <!-- Toast Image Editor -->
    <link rel="stylesheet" href="https://uicdn.toast.com/tui-image-editor/latest/tui-image-editor.min.css">

    <!-- Start of animation pop up notifcation -->
    <style>
        .animate-bounce {
            animation: bounce 1s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
    <!-- End of animation pop up notifcation -->
@stop


@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
    <div class="wrapper">
        <!-- start of modal validation -->
        <link rel="icon" type="image/png" href="{{ asset('uploads/images/icon.JPG') }}">
        <div class="modal fade" id="backConfirmModal" tabindex="-1" role="dialog" aria-labelledby="backConfirmLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content text-center p-4">
                    <!-- Animated Circle Icon -->
                    <div class="mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="animate-bounce" width="50" height="50"
                            fill="#FFC107" viewBox="0 0 16 16">
                            <path
                                d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm0-12a.905.905 0 0 1 .9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 3.995A.905.905 0 0 1 8 3zm.002 6a1 1 0 1 1-2.002 0 1 1 0 0 1 2.002 0z" />
                        </svg>
                    </div>

                    <!-- Modal Message -->
                    <div class="modal-body mb-3">
                        Please fill up the required fields before leaving the page. Do you want to leave?
                    </div>

                    <!-- Footer Buttons -->
                    <div class="modal-footer d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-success" data-dismiss="modal">Stay</button>
                        <a href="#" class="btn btn-danger leave-page">Leave</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of modal animation -->

        {{-- Preloader Animation (fullscreen mode) --}}
        @if ($preloaderHelper->isPreloaderEnabled())
            @include('adminlte::partials.common.preloader')
        @endif

        {{-- Top Navbar --}}
        @if ($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.navbar.navbar-layout-topnav')
        @else
            @include('adminlte::partials.navbar.navbar')
        @endif

        {{-- Left Main Sidebar --}}
        @if (!$layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.sidebar.left-sidebar')
        @endif

        {{-- Content Wrapper --}}
        @empty($iFrameEnabled)
            @include('adminlte::partials.cwrapper.cwrapper-default')
        @else
            @include('adminlte::partials.cwrapper.cwrapper-iframe')
        @endempty

        {{-- Footer --}}
        @include('layouts.footer')
        @hasSection('footer')
            @include('adminlte::partials.footer.footer')
        @endif

        {{-- Right Control Sidebar --}}
        @if ($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.sidebar.right-sidebar')
        @endif

    </div>
@stop

@section('adminlte_js')
    @stack('js')
    @yield('js')

    {{-- start of bangla-date --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // English → Bangla number map
            const engToBan = {
                '0': '০',
                '1': '১',
                '2': '২',
                '3': '৩',
                '4': '৪',
                '5': '৫',
                '6': '৬',
                '7': '৭',
                '8': '৮',
                '9': '৯'
            };

            // Month map (English → Bangla)
            const months = {
                'January': 'জানুয়ারি',
                'February': 'ফেব্রুয়ারি',
                'March': 'মার্চ',
                'April': 'এপ্রিল',
                'May': 'মে',
                'June': 'জুন',
                'July': 'জুলাই',
                'August': 'আগস্ট',
                'September': 'সেপ্টেম্বর',
                'October': 'অক্টোবর',
                'November': 'নভেম্বর',
                'December': 'ডিসেম্বর'
            };

            function convertToBanglaDate(text) {
                if (!text) return text;

                // Replace English numbers → Bangla
                let converted = text.replace(/[0-9]/g, d => engToBan[d]);

                // Replace English months → Bangla months
                for (const [en, bn] of Object.entries(months)) {
                    converted = converted.replace(en, bn);
                }

                return converted;
            }

            // Apply conversion to all elements with .bangla-date
            document.querySelectorAll(".bangla-date").forEach(function(el) {
                el.innerText = convertToBanglaDate(el.innerText.trim());
            });
        });
    </script>
    {{-- end of bangla-date --}}

    {{-- start of validation --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let isDirty = false;
            let lastBackHref = null;

            // Track changes on all forms
            document.querySelectorAll("form").forEach(form => {
                form.querySelectorAll("input, textarea, select").forEach(input => {
                    input.addEventListener("change", () => {
                        isDirty = true;
                    });
                });

                // Reset dirty flag on submit
                form.addEventListener("submit", () => {
                    isDirty = false;
                });
            });

            // Handle all back buttons
            document.querySelectorAll(".back-btn").forEach(btn => {
                btn.addEventListener("click", function(e) {
                    const href = btn.getAttribute("href");
                    if (isDirty) {
                        e.preventDefault();
                        lastBackHref = href; // save the target URL
                        $('#backConfirmModal').modal('show');
                    } else {
                        window.location.href = href;
                    }
                });
            });

            // Leave page from modal
            const leaveBtn = document.querySelector("#backConfirmModal .leave-page");
            leaveBtn.addEventListener("click", function() {
                if (lastBackHref) {
                    isDirty = false;
                    window.location.href = lastBackHref; // go to correct index page dynamically
                }
            });

            // Warn user if leaving by browser navigation
            window.addEventListener("beforeunload", function(e) {
                if (isDirty) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        });
    </script>
    {{-- end of validation --}}

    <!-- start of image editor -->
    <script src="https://uicdn.toast.com/tui.code-snippet/latest/tui-code-snippet.min.js"></script>
    <script src="https://uicdn.toast.com/tui-color-picker/latest/tui-color-picker.min.js"></script>
    <script src="https://uicdn.toast.com/tui-image-editor/latest/tui-image-editor.min.js"></script>
    <!--end of image editor -->

    <!-- start of image function for toast editor code -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('iconInput');
            const preview = document.getElementById('imagePreview');
            const iconDataInput = document.getElementById('iconData');

            // Create modal container for the editor (you can style this with CSS)
            let editorModal = document.createElement('div');
            editorModal.id = 'editorModal';
            editorModal.style.position = 'fixed';
            editorModal.style.top = '0';
            editorModal.style.left = '0';
            editorModal.style.width = '100vw';
            editorModal.style.height = '100vh';
            editorModal.style.backgroundColor = 'rgba(0,0,0,0.7)';
            editorModal.style.display = 'none';
            editorModal.style.justifyContent = 'center';
            editorModal.style.alignItems = 'center';
            editorModal.style.zIndex = '9999';

            // Inner container for editor and buttons
            editorModal.innerHTML = `
                    <div style="width: 80vw; height: 80vh; background: white; position: relative; display: flex; flex-direction: column;">
                    <div id="tuiImageEditorContainer" style="flex-grow: 1;"></div>
                    <div style="padding: 10px; text-align: right;">
                        <button id="cancelEditBtn" class="btn btn-secondary">Cancel</button>
                        <button id="applyEditBtn" class="btn btn-primary">Apply</button>
                    </div>
                    </div>
                    `;

            document.body.appendChild(editorModal);

            let imageEditor = null;

            input.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image file.');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    // Show modal
                    editorModal.style.display = 'flex';

                    // Initialize editor or reset if already exists
                    if (imageEditor) {
                        imageEditor.destroy();
                        imageEditor = null;
                    }

                    imageEditor = new tui.ImageEditor(document.getElementById(
                        'tuiImageEditorContainer'), {
                        includeUI: {
                            loadImage: {
                                path: e.target.result,
                                name: file.name,
                            },
                            theme: {}, // default theme
                            menu: [
                                'crop', 'resize', 'flip', 'rotate',
                                'draw', 'shape', 'icon', 'text', 'mask', 'filter'
                            ],
                            initMenu: 'crop',
                            menuBarPosition: 'bottom',
                        },
                        cssMaxWidth: 700,
                        cssMaxHeight: 500,
                        selectionStyle: {
                            cornerSize: 20,
                            rotatingPointOffset: 70,
                        },
                    });

                    // Remove the default "Download" button from UI
                    setTimeout(() => {
                        const downloadBtn = document.querySelector(
                            '.tui-image-editor-download-btn');
                        if (downloadBtn) {
                            downloadBtn.style.display = 'none';
                        }
                    }, 500);

                };
                reader.readAsDataURL(file);
            });

            // Cancel button closes modal, clears input, no change
            document.getElementById('cancelEditBtn').addEventListener('click', () => {
                editorModal.style.display = 'none';
                if (imageEditor) {
                    imageEditor.destroy();
                    imageEditor = null;
                }
                input.value = '';
            });

            // Apply button gets edited image and updates preview + hidden input
            document.getElementById('applyEditBtn').addEventListener('click', () => {
                if (!imageEditor) return;

                // Get dataURL (base64) of edited image
                const dataURL = imageEditor.toDataURL();

                // Set hidden input value and preview src
                iconDataInput.value = dataURL;
                preview.src = dataURL;

                // Close modal and destroy editor instance
                editorModal.style.display = 'none';
                imageEditor.destroy();
                imageEditor = null;
            });
        });
    </script>
    <!-- end of image function for toast editor code -->

    <!-- start of image preview section -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('iconInput');
            const preview = document.getElementById('imagePreview');
            const iconDataInput = document.getElementById('iconData');
            const MAX_WIDTH = 800;
            const MAX_HEIGHT = 800;

            // Resize image and remove background (white) before preview and submit
            input.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    alert('Please select a valid image file.');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.onload = function() {
                        // Create canvas to resize and remove background
                        const canvas = document.createElement('canvas');
                        let width = img.width;
                        let height = img.height;

                        // Calculate new dimensions preserving aspect ratio
                        if (width > height) {
                            if (width > MAX_WIDTH) {
                                height *= MAX_WIDTH / width;
                                width = MAX_WIDTH;
                            }
                        } else {
                            if (height > MAX_HEIGHT) {
                                width *= MAX_HEIGHT / height;
                                height = MAX_HEIGHT;
                            }
                        }

                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');

                        // Draw white background (or transparent)
                        ctx.clearRect(0, 0, width, height);
                        // Optional: Remove white background by setting pixels with white color to transparent
                        ctx.drawImage(img, 0, 0, width, height);

                        // You can add image background removal here if you want (complex)
                        // For now we just resize

                        // Update preview image src
                        preview.src = canvas.toDataURL(file.type);

                        // Convert to Blob and then to Base64 to put in hidden input
                        canvas.toBlob(function(blob) {
                            const reader2 = new FileReader();
                            reader2.onloadend = function() {
                                iconDataInput.value = reader2
                                    .result; // base64 string to send in form
                            };
                            reader2.readAsDataURL(blob);
                        }, file.type, 0.9);
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });

            // Smart description formatting (paste and blur)
            const textarea = document.getElementById('description');

            function smartFormat(text) {
                text = text.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
                let lines = text.split('\n');
                lines = lines.map(line => line.trim());

                let cleanedLines = [];
                let emptyCount = 0;
                for (let line of lines) {
                    if (line === '') {
                        emptyCount++;
                        if (emptyCount <= 1) cleanedLines.push(line);
                    } else {
                        emptyCount = 0;
                        cleanedLines.push(line);
                    }
                }

                cleanedLines = cleanedLines.map(line => {
                    if (/^[-*•]\s+/.test(line)) {
                        line = line.replace(/^([-*•])\s+/, '• ');
                        line = line[0] + line.slice(1).replace(/^\w/, c => c.toUpperCase());
                    } else if (/^\d+\.\s+/.test(line)) {
                        line = line.replace(/^(\d+\.\s+)(\w)/, (m, p1, p2) => p1 + p2.toUpperCase());
                    } else {
                        line = line.replace(/^\w/, c => c.toUpperCase());
                    }
                    line = line
                        .replace(/(^|[\s(\[{<])'/g, "$1‘")
                        .replace(/'/g, "’")
                        .replace(/(^|[\s(\[{<])"/g, "$1“")
                        .replace(/"/g, "”");
                    return line;
                });

                return cleanedLines.join('\n');
            }

            textarea.addEventListener('paste', function(e) {
                e.preventDefault();
                let pasteText = (e.clipboardData || window.clipboardData).getData('text');
                let formattedText = smartFormat(pasteText);
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const textBefore = textarea.value.substring(0, start);
                const textAfter = textarea.value.substring(end);
                textarea.value = textBefore + formattedText + textAfter;
                const cursorPos = start + formattedText.length;
                textarea.selectionStart = textarea.selectionEnd = cursorPos;
            });

            textarea.addEventListener('blur', function() {
                textarea.value = smartFormat(textarea.value);
            });
        });
    </script>
    <!-- end of of image preview section -->

    <!-- start of notification toaster notification -->
    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        @if (session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Warning',
                text: "{{ session('warning') }}",
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        @if (session('info'))
            Swal.fire({
                icon: 'info',
                title: 'Info',
                text: "{{ session('info') }}",
                timer: 2500,
                showConfirmButton: false
            });
        @endif
    </script>
    <!-- end of notification toaster notification -->
@stop
