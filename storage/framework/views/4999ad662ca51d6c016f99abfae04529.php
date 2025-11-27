<style>
/* Custom Login Page Styling */
.fi-simple-layout {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    position: relative;
    overflow: hidden;
}

.fi-simple-layout::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

.fi-simple-main {
    z-index: 1;
}

.fi-simple-main-ctn {
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95) !important;
    border-radius: 1.5rem !important;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.fi-simple-header {
    padding-bottom: 1.5rem !important;
}

.fi-simple-header-heading {
    font-size: 1.875rem !important;
    font-weight: 800 !important;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.fi-simple-header-subheading {
    color: #6b7280 !important;
    font-size: 1rem !important;
}

.fi-btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: none !important;
    font-weight: 600 !important;
    padding: 0.75rem 1.5rem !important;
    border-radius: 0.75rem !important;
    transition: all 0.3s ease !important;
}

.fi-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4) !important;
}

.fi-input {
    border-radius: 0.75rem !important;
    border: 2px solid #e5e7eb !important;
    padding: 0.75rem 1rem !important;
    transition: all 0.3s ease !important;
}

.fi-input:focus {
    border-color: #667eea !important;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
}

.fi-fo-field-wrp-label {
    font-weight: 600 !important;
    color: #374151 !important;
    margin-bottom: 0.5rem !important;
}

/* Logo Styling */
.fi-simple-header-logo {
    margin-bottom: 1rem;
}

.fi-simple-header-logo img {
    max-height: 4rem;
    width: auto;
    margin: 0 auto;
    display: block;
    filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
}

/* Checkbox Styling */
.fi-checkbox-input:checked {
    background-color: #667eea !important;
    border-color: #667eea !important;
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fi-simple-main-ctn {
    animation: fadeInUp 0.6s ease-out;
}

/* Hide filename and controls on RichEditor images - ULTIMATE FIX */

/* Method 1: Make links transparent and remove pointer events */
.ProseMirror a[href*="/storage/"] {
    all: unset !important;
    display: inline-block !important;
    cursor: default !important;
}

.ProseMirror a[href*="/storage/"] img {
    display: block !important;
    max-width: 100% !important;
    height: auto !important;
    cursor: pointer !important;
}

/* Method 2: Use visibility to hide text but keep layout */
.ProseMirror a[href*="/storage/"]::after,
.ProseMirror a[href*="/storage/"] span,
.ProseMirror a[href*="/storage/"] strong,
.ProseMirror a[href*="/storage/"] em {
    visibility: hidden !important;
    display: none !important;
    width: 0 !important;
    height: 0 !important;
    font-size: 0 !important;
    line-height: 0 !important;
}

/* Method 3: Target file attachment directly */
.ProseMirror p:has(> a[href*="/storage/"]) {
    line-height: 0 !important;
}

.ProseMirror p > a[href*="/storage/"] {
    display: block !important;
    width: fit-content !important;
}

/* Method 4: Remove all possible text containers */
.tiptap-file-attachment-wrapper,
.tiptap-file-attachment-info,
.tiptap-file-attachment-controls,
.tiptap-file-attachment-name,
.tiptap-file-attachment-size,
[data-tiptap-file-attachment-caption],
.file-attachment-caption {
    display: none !important;
    visibility: hidden !important;
    position: absolute !important;
    width: 0 !important;
    height: 0 !important;
    overflow: hidden !important;
}

/* CRITICAL FIX: Hide ONLY the link text in ProseMirror, keep images visible */
/* Style links inside editor to hide text but show images */
.ProseMirror a[href*="/storage/"] {
    font-size: 0 !important;
    line-height: 0 !important;
    text-decoration: none !important;
}

.ProseMirror a[href*="/storage/"] img {
    font-size: initial !important;
    line-height: initial !important;
    display: inline-block !important;
    max-width: 100% !important;
    height: auto !important;
}

/* Hide preview links that appear OUTSIDE ProseMirror */
.fi-fo-rich-editor > a[href*="/storage/"],
.fi-fo-rich-editor > div > a[href*="/storage/"]:not(.ProseMirror a) {
    display: none !important;
}
</style>

<script>
// Aggressively remove text nodes from file attachment links in RichEditor
(function() {
    function cleanFileAttachments() {
        // Target all ProseMirror editors
        const editors = document.querySelectorAll('.ProseMirror, [contenteditable="true"]');
        
        editors.forEach(editor => {
            // Find all links containing images
            const links = editor.querySelectorAll('a[href*="/storage/"], a[href*="post-images"]');
            
            links.forEach(link => {
                const img = link.querySelector('img');
                if (img) {
                    // Clone the image
                    const imgClone = img.cloneNode(true);
                    
                    // Clear all content
                    while (link.firstChild) {
                        link.removeChild(link.firstChild);
                    }
                    
                    // Add back only the image
                    link.appendChild(imgClone);
                    
                    // Remove link functionality
                    link.removeAttribute('href');
                    link.style.textDecoration = 'none';
                    link.style.cursor = 'default';
                }
            });
            
            // Also clean up any standalone text after images
            const paragraphs = editor.querySelectorAll('p');
            paragraphs.forEach(p => {
                const img = p.querySelector('img');
                if (img && img.parentNode.tagName === 'A') {
                    // Remove any text nodes in the paragraph
                    Array.from(p.childNodes).forEach(node => {
                        if (node.nodeType === Node.TEXT_NODE && node.textContent.trim()) {
                            node.textContent = '';
                        }
                    });
                }
            });
        });
    }
    
    // Run immediately
    cleanFileAttachments();
    
    // Run after DOM is loaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', cleanFileAttachments);
    }
    
    // Run periodically
    setInterval(cleanFileAttachments, 300);
    
    // Watch for changes
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.addedNodes.length > 0) {
                setTimeout(cleanFileAttachments, 100);
            }
        });
    });
    
    // Observe the entire document
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
    
    // Also run on Livewire updates
    document.addEventListener('livewire:load', cleanFileAttachments);
    document.addEventListener('livewire:update', cleanFileAttachments);
    
    // CRITICAL: Clean links OUTSIDE the editor (not inside)
    function cleanExternalLinks() {
        // Find the rich editor container
        const richEditors = document.querySelectorAll('.fi-fo-rich-editor');
        
        richEditors.forEach(container => {
            // Find links that are SIBLINGS to .ProseMirror (not children)
            const allLinks = container.querySelectorAll('a[href*="/storage/"]');
            
            allLinks.forEach(link => {
                // Check if this link is a direct child of the editor container
                // but NOT inside .ProseMirror
                const isInsideEditor = link.closest('.ProseMirror');
                
                if (!isInsideEditor && link.querySelector('img')) {
                    // This is a preview link outside the editor - hide it
                    link.style.display = 'none !important';
                }
            });
        });
    }
    
    // Run external link cleanup
    setInterval(cleanExternalLinks, 300);
})();
</script>
<?php /**PATH /var/www/ourotech/resources/views/filament/custom-styles.blade.php ENDPATH**/ ?>