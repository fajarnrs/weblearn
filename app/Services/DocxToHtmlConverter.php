<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use Illuminate\Support\Facades\Storage;

class DocxToHtmlConverter
{
    public static function convert($filePath): array
    {
        try {
            // Load DOCX file
            $phpWord = IOFactory::load($filePath);
            
            // Extract images FIRST
            $images = self::extractImagesFromZip($filePath);
            
            // Manual HTML extraction for better control
            $htmlContent = self::extractContentManually($phpWord, count($images));
            
            // Replace image paths in HTML
            foreach ($images as $index => $image) {
                $htmlContent = str_replace(
                    'IMAGE_PLACEHOLDER_' . $index,
                    '<img src="' . asset('storage/post-images/' . $image['saved']) . '" alt="Image ' . ($index + 1) . '" class="doc-image">',
                    $htmlContent
                );
            }
            
            // Log for debugging
            \Log::info('DOCX Conversion', [
                'html_length' => strlen($htmlContent),
                'images_count' => count($images),
                'image_files' => array_column($images, 'saved')
            ]);
            
            return [
                'html' => $htmlContent,
                'images' => $images
            ];
            
        } catch (\Exception $e) {
            \Log::error('DOCX Conversion Error: ' . $e->getMessage());
            throw new \Exception('Gagal mengkonversi DOCX: ' . $e->getMessage());
        }
    }
    
    private static function extractImagesFromZip($docxPath): array
    {
        $images = [];
        
        try {
            $zip = new \ZipArchive();
            if ($zip->open($docxPath) === true) {
                // Look for images in word/media/ folder
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $filename = $zip->getNameIndex($i);
                    
                    if (preg_match('/word\/media\/(image\d+\.(png|jpg|jpeg|gif))/i', $filename, $matches)) {
                        $imageData = $zip->getFromIndex($i);
                        $extension = pathinfo($filename, PATHINFO_EXTENSION);
                        $savedFilename = 'docx-image-' . time() . '-' . count($images) . '.' . $extension;
                        
                        // Save to storage
                        Storage::disk('public')->put('post-images/' . $savedFilename, $imageData);
                        
                        $images[] = [
                            'original' => $filename,
                            'saved' => $savedFilename
                        ];
                        
                        \Log::info('Extracted image from ZIP: ' . $filename . ' -> ' . $savedFilename);
                    }
                }
                $zip->close();
            }
        } catch (\Exception $e) {
            \Log::error('ZIP extraction error: ' . $e->getMessage());
        }
        
        return $images;
    }
    
    private static function extractContentManually($phpWord, $totalImages): string
    {
        $html = '';
        $imageIndex = 0;
        $listLevel = 0;
        $inList = false;
        
        try {
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    try {
                        $elementClass = get_class($element);
                        
                        // Handle Text/Paragraph
                        if ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                            $text = '';
                            $isBold = false;
                            $isNumbered = false;
                            $numbering = '';
                            
                            foreach ($element->getElements() as $textElement) {
                                if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                    $content = $textElement->getText();
                                    
                                    // Ensure content is string
                                    if (!is_string($content)) {
                                        continue;
                                    }
                                    
                                    $font = $textElement->getFontStyle();
                                    
                                    // Check for numbering pattern (1., 1.1., a., etc)
                                    if (preg_match('/^(\d+\.?\d*\.?)\s*(.*)$/', $content, $matches)) {
                                        $numbering = $matches[1];
                                        $content = $matches[2];
                                        $isNumbered = true;
                                    }
                                    
                                    $content = htmlspecialchars($content);
                                    
                                    if ($font) {
                                        if ($font->isBold()) {
                                            $isBold = true;
                                            $content = '<strong>' . $content . '</strong>';
                                        }
                                        if ($font->isItalic()) {
                                            $content = '<em>' . $content . '</em>';
                                        }
                                    }
                                    $text .= $content;
                                } elseif ($textElement instanceof \PhpOffice\PhpWord\Element\Image) {
                                    if ($imageIndex < $totalImages) {
                                        $text .= 'IMAGE_PLACEHOLDER_' . $imageIndex;
                                        $imageIndex++;
                                    }
                                }
                            }
                    
                    if (trim($text)) {
                        // Detect heading based on bold + short text
                        $plainText = strip_tags($text);
                        $isShort = strlen($plainText) < 100;
                        
                        if ($isBold && $isShort && !$isNumbered) {
                            // This is likely a heading
                            $html .= '<h3>' . $text . '</h3>' . "\n";
                        } elseif ($isNumbered) {
                            // This is a numbered item - use proper HTML list
                            if (!$inList) {
                                $html .= '<ol>' . "\n";
                                $inList = true;
                            }
                            
                            // Don't include the numbering manually, let HTML handle it
                            $html .= '<li>' . $text . '</li>' . "\n";
                        } else {
                            // Close list if we were in one
                            if ($inList) {
                                $html .= '</ol>' . "\n";
                                $inList = false;
                            }
                            $html .= '<p>' . $text . '</p>' . "\n";
                        }
                    }
                }
                // Handle Title (Heading)
                elseif ($element instanceof \PhpOffice\PhpWord\Element\Title) {
                    if ($inList) {
                        $html .= '</ol>' . "\n";
                        $inList = false;
                    }
                    
                    $textObj = $element->getText();
                    $text = '';
                    
                    if ($textObj instanceof \PhpOffice\PhpWord\Element\TextRun) {
                        foreach ($textObj->getElements() as $textElement) {
                            if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                $text .= $textElement->getText();
                            }
                        }
                    } elseif (is_string($textObj)) {
                        $text = $textObj;
                    }
                    
                    if (trim($text)) {
                        $depth = $element->getDepth();
                        $level = min($depth + 1, 6);
                        $html .= '<h' . $level . '>' . htmlspecialchars($text) . '</h' . $level . '>' . "\n";
                    }
                }
                // Handle Table
                elseif ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                    if ($inList) {
                        $html .= '</ol>' . "\n";
                        $inList = false;
                    }
                    $html .= self::extractTable($element);
                }
                // Handle Image
                elseif ($element instanceof \PhpOffice\PhpWord\Element\Image) {
                    if ($inList) {
                        $html .= '</ol>' . "\n";
                        $inList = false;
                    }
                    if ($imageIndex < $totalImages) {
                        $html .= '<p>IMAGE_PLACEHOLDER_' . $imageIndex . '</p>' . "\n";
                        $imageIndex++;
                    }
                }
                // Handle ListItem
                elseif ($element instanceof \PhpOffice\PhpWord\Element\ListItem) {
                    if ($inList) {
                        $html .= '</ol>' . "\n";
                        $inList = false;
                    }
                    
                    $textObj = $element->getTextObject();
                    $text = '';
                    
                    if ($textObj instanceof \PhpOffice\PhpWord\Element\TextRun) {
                        // TextRun - extract text from elements
                        foreach ($textObj->getElements() as $textElement) {
                            if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                $text .= htmlspecialchars($textElement->getText());
                            }
                        }
                    } elseif (is_string($textObj)) {
                        // Plain string
                        $text = htmlspecialchars($textObj);
                    } elseif ($textObj && method_exists($textObj, 'getText')) {
                        // Has getText method
                        $text = htmlspecialchars($textObj->getText());
                    }
                    
                    if (trim($text)) {
                        $html .= '<li>' . $text . '</li>' . "\n";
                    }
                }
                    } catch (\Exception $e) {
                        \Log::warning('Error processing element: ' . $e->getMessage());
                        continue;
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error extracting content: ' . $e->getMessage());
        }
        
        // Close any open list
        if ($inList) {
            $html .= '</ol>' . "\n";
        }
        
        // Wrap consecutive regular <li> in <ul>
        $html = preg_replace('/(<li>(?!<strong>).*?<\/li>\s*)+/s', '<ul>$0</ul>', $html);
        
        return $html;
    }
    
    private static function extractTable($table): string
    {
        $html = '<table>' . "\n";
        
        foreach ($table->getRows() as $rowIndex => $row) {
            $html .= '<tr>';
            foreach ($row->getCells() as $cell) {
                $tag = $rowIndex === 0 ? 'th' : 'td';
                $cellText = '';
                
                foreach ($cell->getElements() as $element) {
                    if ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                        foreach ($element->getElements() as $textElement) {
                            if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                $cellText .= htmlspecialchars($textElement->getText());
                            }
                        }
                    }
                }
                
                $html .= '<' . $tag . '>' . $cellText . '</' . $tag . '>';
            }
            $html .= '</tr>' . "\n";
        }
        
        $html .= '</table>' . "\n";
        return $html;
    }
    
    private static function extractImages($phpWord): array
    {
        $images = [];
        $imageIndex = 0;
        
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                // Direct image
                if ($element instanceof \PhpOffice\PhpWord\Element\Image) {
                    $imageData = self::saveImage($element, $imageIndex);
                    if ($imageData) {
                        $imageData['index'] = $imageIndex;
                        $images[] = $imageData;
                        $imageIndex++;
                    }
                }
                // Image in TextRun
                elseif (method_exists($element, 'getElements')) {
                    foreach ($element->getElements() as $childElement) {
                        if ($childElement instanceof \PhpOffice\PhpWord\Element\Image) {
                            $imageData = self::saveImage($childElement, $imageIndex);
                            if ($imageData) {
                                $imageData['index'] = $imageIndex;
                                $images[] = $imageData;
                                $imageIndex++;
                            }
                        }
                    }
                }
            }
        }
        
        return $images;
    }
    
    private static function saveImage($imageElement, $index): ?array
    {
        try {
            $source = $imageElement->getSource();
            
            // Try to get image from different possible locations
            if (!file_exists($source)) {
                // Try with media path
                $source = $imageElement->getMediaIndex();
                if (!$source) {
                    \Log::warning('Image source not found for index: ' . $index);
                    return null;
                }
            }
            
            // Get image data
            $imageData = null;
            if (file_exists($source)) {
                $imageData = file_get_contents($source);
                $extension = pathinfo($source, PATHINFO_EXTENSION);
            } else {
                // Try to get from relation
                try {
                    $imageData = $imageElement->getImageStringData(true);
                    $extension = $imageElement->getImageExtension();
                } catch (\Exception $e) {
                    \Log::warning('Cannot extract image data: ' . $e->getMessage());
                    return null;
                }
            }
            
            if (!$imageData) {
                return null;
            }
            
            if (empty($extension)) {
                $extension = 'png';
            }
            
            $filename = 'docx-image-' . time() . '-' . $index . '.' . $extension;
            
            // Save to storage
            Storage::disk('public')->put('post-images/' . $filename, $imageData);
            
            \Log::info('Image saved: ' . $filename);
            
            return [
                'original' => $source,
                'saved' => $filename
            ];
            
        } catch (\Exception $e) {
            \Log::error('Image save error: ' . $e->getMessage());
            return null;
        }
    }
    
    private static function cleanHtml($html): string
    {
        // Remove HTML document wrapper
        $html = preg_replace('/<\?xml[^>]*>/i', '', $html);
        $html = preg_replace('/<!DOCTYPE[^>]*>/i', '', $html);
        $html = preg_replace('/<html[^>]*>/i', '', $html);
        $html = preg_replace('/<\/html>/i', '', $html);
        $html = preg_replace('/<head>.*?<\/head>/is', '', $html);
        $html = preg_replace('/<meta[^>]*>/i', '', $html);
        
        // Extract body content
        if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $html, $matches)) {
            $html = $matches[1];
        }
        
        // Remove all inline styles
        $html = preg_replace('/\s*style="[^"]*"/i', '', $html);
        
        // Remove all class attributes
        $html = preg_replace('/\s*class="[^"]*"/i', '', $html);
        
        // Remove width, height, align attributes
        $html = preg_replace('/\s*(width|height|align|valign|border|cellpadding|cellspacing)="[^"]*"/i', '', $html);
        
        // Convert all headings to proper semantic HTML
        $html = preg_replace('/<p><strong>(.*?)<\/strong><\/p>/i', '<h3>$1</h3>', $html);
        $html = preg_replace('/<p><b>(.*?)<\/b><\/p>/i', '<h3>$1</h3>', $html);
        
        // Clean up tables - remove extra attributes
        $html = preg_replace('/<table[^>]*>/i', '<table>', $html);
        $html = preg_replace('/<tr[^>]*>/i', '<tr>', $html);
        $html = preg_replace('/<td[^>]*>/i', '<td>', $html);
        $html = preg_replace('/<th[^>]*>/i', '<th>', $html);
        
        // Remove empty paragraphs (including those with just &nbsp;)
        $html = preg_replace('/<p[^>]*>(\s|&nbsp;|<br\s*\/?>)*<\/p>/i', '', $html);
        
        // Remove empty spans and divs
        $html = preg_replace('/<span[^>]*><\/span>/i', '', $html);
        $html = preg_replace('/<div[^>]*><\/div>/i', '', $html);
        
        // Convert &nbsp; to regular space
        $html = str_replace('&nbsp;', ' ', $html);
        
        // Clean up excessive line breaks
        $html = preg_replace('/(<br\s*\/?>\s*){3,}/i', '<br><br>', $html);
        
        // Remove unnecessary nested spans (keep content)
        $html = preg_replace('/<span>(.*?)<\/span>/is', '$1', $html);
        
        // Clean up paragraphs - remove empty ones
        $html = preg_replace('/<p>\s*<\/p>/i', '', $html);
        
        // Fix list formatting
        $html = preg_replace('/<p>•\s*(.*?)<\/p>/i', '<li>$1</li>', $html);
        $html = preg_replace('/(<li>.*?<\/li>\s*)+/s', '<ul>$0</ul>', $html);
        
        // Normalize whitespace
        $html = preg_replace('/\s+/', ' ', $html);
        $html = preg_replace('/>\s+</', '><', $html);
        
        // Add proper spacing between block elements
        $html = str_replace('</p><p>', "</p>\n<p>", $html);
        $html = str_replace('</h1><p>', "</h1>\n<p>", $html);
        $html = str_replace('</h2><p>', "</h2>\n<p>", $html);
        $html = str_replace('</h3><p>', "</h3>\n<p>", $html);
        $html = str_replace('</ul><p>', "</ul>\n<p>", $html);
        $html = str_replace('</table><p>', "</table>\n<p>", $html);
        
        // Trim whitespace
        $html = trim($html);
        
        return $html;
    }
}
