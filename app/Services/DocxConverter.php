<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use Illuminate\Support\Facades\Storage;

class DocxConverter
{
    public function convertToHtml($filePath): string
    {
        try {
            // Load the DOCX file
            $phpWord = IOFactory::load($filePath);
            
            // Convert to HTML
            $htmlWriter = IOFactory::createWriter($phpWord, 'HTML');
            
            // Create temporary HTML file
            $tempHtmlPath = storage_path('app/temp/' . uniqid() . '.html');
            
            // Ensure temp directory exists
            if (!file_exists(dirname($tempHtmlPath))) {
                mkdir(dirname($tempHtmlPath), 0755, true);
            }
            
            // Save as HTML
            $htmlWriter->save($tempHtmlPath);
            
            // Read the HTML content
            $htmlContent = file_get_contents($tempHtmlPath);
            
            // Clean up temp file
            @unlink($tempHtmlPath);
            
            // Extract body content (remove html/head tags)
            if (preg_match('/<body[^>]*>(.*?)<\/body>/is', $htmlContent, $matches)) {
                $htmlContent = $matches[1];
            }
            
            // Clean up inline styles and make it more readable
            $htmlContent = $this->cleanHtml($htmlContent);
            
            return $htmlContent;
            
        } catch (\Exception $e) {
            throw new \Exception("Gagal mengkonversi DOCX: " . $e->getMessage());
        }
    }
    
    private function cleanHtml($html): string
    {
        // Remove excessive inline styles
        $html = preg_replace('/style="[^"]*"/', '', $html);
        
        // Remove empty paragraphs
        $html = preg_replace('/<p[^>]*>\s*<\/p>/', '', $html);
        
        // Clean up whitespace
        $html = preg_replace('/\s+/', ' ', $html);
        $html = str_replace('> <', '><', $html);
        
        // Add proper spacing between elements
        $html = str_replace('><', ">\n<", $html);
        
        return trim($html);
    }
    
    public function extractImages($filePath, $saveDirectory = 'post-images'): array
    {
        $images = [];
        
        try {
            // DOCX is actually a ZIP file
            $zip = new \ZipArchive();
            
            if ($zip->open($filePath) === true) {
                $imageFolder = 'word/media/';
                
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $filename = $zip->getNameIndex($i);
                    
                    // Check if it's an image in the media folder
                    if (strpos($filename, $imageFolder) === 0 && 
                        preg_match('/\.(jpg|jpeg|png|gif)$/i', $filename)) {
                        
                        $imageData = $zip->getFromIndex($i);
                        $imageName = basename($filename);
                        $newName = time() . '_' . $imageName;
                        
                        // Save to storage
                        Storage::disk('public')->put($saveDirectory . '/' . $newName, $imageData);
                        
                        $images[] = [
                            'original' => $imageName,
                            'saved' => $newName,
                            'url' => Storage::url($saveDirectory . '/' . $newName)
                        ];
                    }
                }
                
                $zip->close();
            }
            
        } catch (\Exception $e) {
            // Images extraction is optional, don't throw error
        }
        
        return $images;
    }
}
