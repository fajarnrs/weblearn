<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    function initTinyMCE() {
        setTimeout(function() {
            const textareas = document.querySelectorAll('textarea.tinymce-editor:not([data-tinymce-init])');
            
            textareas.forEach(function(textarea) {
                textarea.setAttribute('data-tinymce-init', 'true');
                
                tinymce.init({
                    target: textarea,
                    height: 500,
                    menubar: 'edit view insert format tools table',
                    plugins: [
                        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
                        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                        'insertdatetime', 'media', 'table', 'help', 'wordcount', 'textcolor', 'colorpicker'
                    ],
                    toolbar: 'undo redo | blocks fontfamily fontsize | ' +
                        'bold italic underline strikethrough | forecolor backcolor | ' +
                        'alignleft aligncenter alignright alignjustify | ' +
                        'bullist numlist outdent indent | ' +
                        'removeformat | link image table | code fullscreen',
                    font_family_formats: 'Arial=arial,helvetica,sans-serif; ' +
                        'Times New Roman=times new roman,times,serif; ' +
                        'Courier New=courier new,courier,monospace; ' +
                        'Georgia=georgia,palatino,serif; ' +
                        'Verdana=verdana,geneva,sans-serif; ' +
                        'Tahoma=tahoma,arial,helvetica,sans-serif;',
                    font_size_formats: '8px 10px 12px 14px 16px 18px 20px 24px 28px 32px 36px 48px 72px',
                    content_style: 'body { font-family:Arial,sans-serif; font-size:14px; padding: 10px; }',
                    relative_urls: false,
                    remove_script_host: false,
                    
                    setup: function(editor) {
                        editor.on('blur change', function() {
                            editor.save();
                            textarea.value = editor.getContent();
                            textarea.dispatchEvent(new Event('input', { bubbles: true }));
                        });
                        
                        editor.on('init', function() {
                            const content = textarea.value;
                            if (content) {
                                editor.setContent(content);
                            }
                        });
                    }
                });
            });
        }, 300);
    }
    
    // Initialize on page load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTinyMCE);
    } else {
        initTinyMCE();
    }
    
    // Reinitialize on Livewire navigation
    document.addEventListener('livewire:navigated', initTinyMCE);
</script>

