<?php
namespace Core;

/**
 * File Upload Handler
 */
class Upload
{
    private $uploadPath;
    private $allowedExtensions;
    private $maxFileSize;
    private $errors = [];

    public function __construct()
    {
        $config = include APP_PATH . '/config/app.php';
        $this->uploadPath = $config['upload_path'];
        $this->allowedExtensions = $config['allowed_extensions'];
        $this->maxFileSize = $config['max_upload_size'];

        // Create upload directory if it doesn't exist
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    /**
     * Upload a file
     */
    public function upload($file, $subfolder = '')
    {
        // Validate file
        if (!$this->validate($file)) {
            return false;
        }

        // Create subfolder if specified
        $targetPath = $this->uploadPath;
        if ($subfolder) {
            $targetPath .= '/' . trim($subfolder, '/');
            if (!is_dir($targetPath)) {
                mkdir($targetPath, 0755, true);
            }
        }

        // Generate unique filename
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $targetFile = $targetPath . '/' . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            // Return relative path from public directory
            $relativePath = str_replace(PUBLIC_PATH, '', $targetFile);
            return str_replace('\\', '/', $relativePath);
        }

        $this->errors[] = 'Failed to move uploaded file';
        return false;
    }

    /**
     * Validate uploaded file
     */
    private function validate($file)
    {
        // Check if file was uploaded
        if (!isset($file['error']) || is_array($file['error'])) {
            $this->errors[] = 'Invalid file upload';
            return false;
        }

        // Check upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = $this->getUploadError($file['error']);
            return false;
        }

        // Check file size
        if ($file['size'] > $this->maxFileSize) {
            $this->errors[] = 'File size exceeds maximum allowed size (' . $this->formatBytes($this->maxFileSize) . ')';
            return false;
        }

        // Check file extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $this->allowedExtensions)) {
            $this->errors[] = 'File type not allowed. Allowed types: ' . implode(', ', $this->allowedExtensions);
            return false;
        }

        // Check if it's an actual image
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'image/webp'
        ];

        if (!in_array($mimeType, $allowedMimes)) {
            $this->errors[] = 'Invalid image file';
            return false;
        }

        return true;
    }

    /**
     * Delete a file
     */
    public function delete($filePath)
    {
        $fullPath = PUBLIC_PATH . $filePath;
        
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        
        return false;
    }

    /**
     * Get upload errors
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Get upload error message
     */
    private function getUploadError($code)
    {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
        ];

        return $errors[$code] ?? 'Unknown upload error';
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
