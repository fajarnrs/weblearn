<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
    @filamentStyles
    @vite('resources/css/app.css')
</head>
<body class="antialiased">
    {{ $slot }}
    
    @filamentScripts
    @vite('resources/js/app.js')
    
    <!-- TinyMCE Init -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initTinyMCE();
            
            // Reinit on Livewire updates
            document.addEventListener('livewire:navigated', initTinyMCE);
        });
        
        function initTinyMCE() {
            setTimeout(function() {
                const textareas = document.querySelectorAll('textarea.tinymce-editor');
                
                textareas.forEach(function(textarea) {
                    if (!textarea.dataset.tinymceInit) {
                        textarea.dataset.tinymceInit = 'true';
                        
                        tinymce.init({
                            target: textarea,
                            height: 500,
                            menubar: 'file edit view insert format tools table',
                            plugins: [
                                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
                                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                                'insertdatetime', 'media', 'table', 'help', 'wordcount'
                            ],
                            toolbar: 'undo redo | blocks fontfamily fontsize | ' +
                                'bold italic underline strikethrough forecolor backcolor | ' +
                                'alignleft aligncenter alignright alignjustify | ' +
                                'bullist numlist outdent indent | ' +
                                'removeformat | image link table | code fullscreen',
                            font_family_formats: 'Arial=arial,helvetica,sans-serif; ' +
                                'Courier New=courier new,courier,monospace; ' +
                                'Georgia=georgia,palatino,serif; ' +
                                'Times New Roman=times new roman,times,serif; ' +
                                'Trebuchet MS=trebuchet ms,geneva,sans-serif; ' +
                                'Verdana=verdana,geneva,sans-serif;',
                            font_size_formats: '8pt 10pt 12pt 14pt 16pt 18pt 24pt 36pt 48pt',
                            content_style: 'body { font-family:Arial,sans-serif; font-size:14px }',
                            
                            setup: function(editor) {
                                editor.on('change keyup paste', function() {
                                    textarea.value = editor.getContent();
                                    textarea.dispatchEvent(new Event('input', { bubbles: true }));
                                });
                                
                                editor.on('init', function() {
                                    if (textarea.value) {
                                        editor.setContent(textarea.value);
                                    }
                                });
                            }
                        });
                    }
                });
            }, 500);
        }
    </script>
</body>
</html>
