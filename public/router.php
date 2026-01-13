<?php
/**
 * Router para o servidor PHP built-in
 * Permite servir arquivos estáticos do diretório data/
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Se for uma requisição para arquivos de dados (imagens)
if (strpos($uri, '/../data/') === 0 || strpos($uri, '/data/') === 0) {
    $filePath = __DIR__ . '/..' . str_replace('/../', '/', $uri);
    
    if (file_exists($filePath) && is_file($filePath)) {
        // Determinar o tipo MIME
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
        ];
        
        $mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}

// Para outros arquivos, deixar o servidor built-in lidar
return false;
