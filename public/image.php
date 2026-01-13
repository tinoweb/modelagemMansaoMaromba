<?php
/**
 * Endpoint para servir imagens dos produtos
 */

$file = $_GET['file'] ?? '';

// Validar nome do arquivo (apenas caracteres seguros)
if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $file)) {
    http_response_code(400);
    exit('Invalid file name');
}

// Verificar se é banner, logo ou produto
$type = $_GET['type'] ?? 'product';
if ($type === 'banner') {
    $imagePath = __DIR__ . '/../data/images/banners/' . $file;
} elseif ($type === 'logo') {
    $imagePath = __DIR__ . '/../data/images/products/' . $file;
} else {
    $imagePath = __DIR__ . '/../data/images/products/' . $file;
}

// Verificar se o arquivo existe
if (!file_exists($imagePath) || !is_file($imagePath)) {
    http_response_code(404);
    exit('Image not found');
}

// Determinar o tipo MIME
$ext = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
$mimeTypes = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'svg' => 'image/svg+xml',
];

$mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';

// Enviar headers
header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($imagePath));
header('Cache-Control: public, max-age=31536000');

// Enviar arquivo
readfile($imagePath);
