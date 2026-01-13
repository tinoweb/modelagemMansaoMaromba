<?php
/**
 * Configurações do Site - Bebida Mansão Maromba
 * Este arquivo contém as configurações globais do site
 */

// Detectar ambiente (local ou produção)
$isLocal = in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1']) || 
           strpos($_SERVER['SERVER_NAME'], '.local') !== false;

// Configurações de ambiente
define('IS_PRODUCTION', !$isLocal);
define('SITE_NAME', 'Bebida Mansão Maromba');
define('SITE_URL', IS_PRODUCTION ? 'https://seudominio.com.br' : 'http://localhost:8000');

// Caminhos
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);
define('DATA_PATH', ROOT_PATH . '/data');
define('IMAGES_PATH', DATA_PATH . '/images');

// Configurações de exibição de erros
if (IS_PRODUCTION) {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Charset
header('Content-Type: text/html; charset=UTF-8');

// Funções auxiliares
function asset($path) {
    return 'assets/' . ltrim($path, '/');
}

function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

function formatPrice($value) {
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function getInstallmentGlobal($priceValue, $parcelas = 12) {
    if ($priceValue > 0) {
        $valorParcela = $priceValue / $parcelas;
        return "ou até {$parcelas}x de R$ " . number_format($valorParcela, 2, ',', '.');
    }
    return '';
}

// Carregar dados do JSON
function loadSiteData() {
    $dataFile = DATA_PATH . '/site_data.json';
    if (file_exists($dataFile)) {
        $jsonContent = file_get_contents($dataFile);
        return json_decode($jsonContent, true);
    }
    return [];
}

// Buscar produto por slug
function getProductBySlug($slug, $products) {
    foreach ($products as $product) {
        if ($product['slug'] === $slug) {
            return $product;
        }
    }
    return null;
}

// Buscar coleção por slug
function getCollectionBySlug($slug, $collections) {
    foreach ($collections as $collection) {
        if ($collection['slug'] === $slug) {
            return $collection;
        }
    }
    return null;
}

// Buscar produtos por coleção
function getProductsByCollection($collectionSlug, $products) {
    $result = [];
    foreach ($products as $product) {
        if (($product['collection'] ?? '') === $collectionSlug) {
            $result[] = $product;
        }
    }
    return $result;
}
