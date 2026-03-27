<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Serve uploaded files from writable/uploads (e.g. user photos).
 */
class Files extends BaseController
{
    /**
     * Serve a photo file from writable/uploads by name.
     */
    public function photo(string $name): ResponseInterface
    {
        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $name;
        if (! is_file($path) || ! preg_match('/^[a-zA-Z0-9_.-]+$/', $name)) {
            return $this->response->setStatusCode(404);
        }
        $mimes = [
            'jpg' => 'image/jpeg',
            'jpeg'=> 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp'=> 'image/webp',
        ];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $mime = $mimes[$ext] ?? 'application/octet-stream';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setBody(file_get_contents($path));
    }
}
