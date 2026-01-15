<?php
/**
 * Página de Coleção/Categoria - Bebida Mansão Maromba
 */

// Carregar dados do JSON
$dataFile = __DIR__ . '/../data/site_data.json';
$data = [];
$products = [];
$collections = [];
$currentCollection = null;

if (file_exists($dataFile)) {
    $jsonContent = file_get_contents($dataFile);
    $data = json_decode($jsonContent, true);
    $products = $data['products'] ?? [];
    $collections = $data['collections'] ?? [];
}

// Buscar coleção pelo slug
$slug = $_GET['slug'] ?? '';
foreach ($collections as $col) {
    if ($col['slug'] === $slug) {
        $currentCollection = $col;
        break;
    }
}

// Filtrar produtos da coleção
$collectionProducts = [];
foreach ($products as $product) {
    if (($product['collection'] ?? '') === $slug) {
        $collectionProducts[] = $product;
    }
}

// Função para calcular parcelas
function getInstallment($priceValue, $parcelas = 12) {
    if ($priceValue > 0) {
        $valorParcela = $priceValue / $parcelas;
        return "ou até {$parcelas}x de R$ " . number_format($valorParcela, 2, ',', '.');
    }
    return '';
}

$pageTitle = $currentCollection ? $currentCollection['name'] : 'Produtos';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Bebida Mansão Maromba</title>
    <meta name="description" content="<?= htmlspecialchars($pageTitle) ?> - Bebidas premium com sabores únicos.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-900">
    <!-- Barra de Frete Grátis -->
    <div class="bg-green-600 text-white text-center py-2 text-sm">
        <span>📍 Frete grátis para <span id="frete-cidade"><strong>sua região</strong></span> e Região</span>
    </div>

    <!-- Header Principal -->
    <header class="bg-black sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="index.php" class="flex items-center">
                    <img src="image.php?file=gin-mansao-maromba-750ml-6-unidades_1.jpg" alt="Mansão Maromba" class="h-10">
                </a>

                <!-- Busca -->
                <div class="hidden md:flex items-center flex-1 max-w-md mx-8">
                    <div class="relative w-full">
                        <input type="text" placeholder="Pesquisar..." class="w-full bg-gray-800 border border-gray-700 rounded-lg py-2 px-4 text-sm text-white placeholder-gray-400 focus:outline-none focus:border-green-500">
                        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Ações -->
                <div class="flex items-center space-x-6">
                    <!-- Conta -->
                    <a href="#" class="text-gray-300 hover:text-white flex items-center text-sm">
                        <span class="hidden md:block text-right mr-2">
                            <span class="block text-xs text-gray-400">Entrar / Criar conta</span>
                            <span class="block font-medium">Minha conta</span>
                        </span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                    <!-- Carrinho -->
                    <a href="carrinho.php" class="bg-yellow-500 hover:bg-yellow-400 text-black font-medium py-2 px-4 rounded-lg flex items-center space-x-2">
                        <span>Carrinho</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="bg-green-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Menu de Navegação -->
    <nav class="bg-white border-b border-gray-200">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-center h-12 space-x-8">
                <a href="index.php" class="text-gray-800 hover:text-black font-medium">Início</a>
                <div class="relative group">
                    <button class="text-gray-800 hover:text-black font-medium flex items-center">
                        Produtos
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-64 bg-white border border-gray-200 rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="py-2">
                            <?php foreach ($collections as $collection): ?>
                            <a href="collection.php?slug=<?= urlencode($collection['slug']) ?>" class="block px-4 py-2 text-sm <?= $collection['slug'] === $slug ? 'text-green-600 font-medium' : 'text-gray-700' ?> hover:text-black hover:bg-gray-100">
                                <?= htmlspecialchars($collection['name']) ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <a href="contato.php" class="text-gray-800 hover:text-black font-medium">Contato</a>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <nav class="bg-gray-50 border-b border-gray-200">
        <div class="container mx-auto px-4 py-3">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="index.php" class="hover:text-gray-900 transition">Início</a></li>
                <li><span class="mx-2">›</span></li>
                <li class="text-gray-900 font-medium"><?= htmlspecialchars($pageTitle) ?></li>
            </ol>
        </div>
    </nav>

    <!-- Conteúdo -->
    <main class="py-12">
        <div class="container mx-auto px-4">
            <!-- Título da Coleção -->
            <div class="mb-10">
                <h1 class="text-3xl font-bold text-gray-900"><?= htmlspecialchars($pageTitle) ?></h1>
                <p class="text-gray-500 mt-2"><?= count($collectionProducts) ?> produtos encontrados</p>
            </div>

            <!-- Grid de Produtos -->
            <?php if (!empty($collectionProducts)): ?>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
                <?php foreach ($collectionProducts as $product): 
                    $imageSrc = 'image.php?file=' . $product['slug'] . '_2.jpg';
                ?>
                <a href="produto.php?slug=<?= urlencode($product['slug']) ?>" class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-lg hover:border-gray-300 transition group">
                    <div class="aspect-square bg-gray-50 p-4 flex items-center justify-center">
                        <img src="<?= htmlspecialchars($imageSrc) ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-sm text-gray-900 mb-2 line-clamp-2 min-h-[40px]"><?= htmlspecialchars($product['title']) ?></h3>
                        <div class="text-lg font-bold text-green-600"><?= htmlspecialchars($product['price'] ?? 'R$ 0,00') ?></div>
                        <div class="text-xs text-gray-500 mt-1"><?= getInstallment($product['price_value'] ?? 0) ?></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-20">
                <div class="text-6xl mb-4">🍹</div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Nenhum produto encontrado</h2>
                <p class="text-gray-500 mb-6">Esta coleção ainda não possui produtos.</p>
                <a href="index.php" class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-8 rounded-lg transition">
                    Voltar para a página inicial
                </a>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-black text-white py-12 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Logo e Descrição -->
                <div class="md:col-span-2">
                    <div class="flex items-center mb-4">
                        <img src="image.php?file=gin-mansao-maromba-750ml-6-unidades_1.jpg" alt="Mansão Maromba" class="h-12">
                    </div>
                    <p class="text-gray-400 mb-4">
                        Bebidas premium com sabores únicos para momentos especiais.
                    </p>
                </div>

                <!-- Central de Atendimento -->
                <div>
                    <h4 class="font-semibold mb-4">CENTRAL DE ATENDIMENTO</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li>SAC (Serviço de Atendimento ao Consumidor)</li>
                        <li>E-mail: bebidas@mansaomaromba.com.br</li>
                    </ul>
                </div>

                <!-- Menu de Rodapé -->
                <div>
                    <h4 class="font-semibold mb-4">MENU DE RODAPÉ</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Pesquisar</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Perguntas Frequentes</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Política de Privacidade</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Termos e Condições</a></li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400 text-sm">
                    Mansão Maromba - 2026. Todos os direitos reservados.
                </p>
            </div>
        </div>
    </footer>
    <script src="js/geolocation.js"></script>
</body>
</html>
