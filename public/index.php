<?php
/**
 * Página Inicial - Bebida Mansão Maromba
 */

// Carregar dados do JSON
$dataFile = __DIR__ . '/../data/site_data.json';
$data = [];
$products = [];
$collections = [];

if (file_exists($dataFile)) {
    $jsonContent = file_get_contents($dataFile);
    $data = json_decode($jsonContent, true);
    $products = $data['products'] ?? [];
    $collections = $data['collections'] ?? [];
}

// Agrupar produtos por coleção
$productsByCollection = [];
foreach ($products as $product) {
    $collectionSlug = $product['collection'] ?? 'outros';
    if (!isset($productsByCollection[$collectionSlug])) {
        $productsByCollection[$collectionSlug] = [];
    }
    $productsByCollection[$collectionSlug][] = $product;
}

// Função para calcular parcelas
function getInstallment($priceValue, $parcelas = 12) {
    if ($priceValue > 0) {
        $valorParcela = $priceValue / $parcelas;
        return "ou até {$parcelas}x de R$ " . number_format($valorParcela, 2, ',', '.');
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bebida Mansão Maromba - Bebidas Premium</title>
    <meta name="description" content="Bebidas premium com sabores únicos. Whisky, Gin, Vodka e muito mais.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .slider { overflow: hidden; }
        .slider-track { display: flex; transition: transform 0.5s ease-in-out; }
        .slide { min-width: 100%; }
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
                        <span class="bg-green-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center" id="cartCount">0</span>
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
                            <a href="collection.php?slug=<?= urlencode($collection['slug']) ?>" class="block px-4 py-2 text-sm text-gray-700 hover:text-black hover:bg-gray-100">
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

    <!-- Banner Slider -->
    <section class="bg-white py-4">
        <div class="container mx-auto px-4">
            <div class="slider relative rounded-xl overflow-hidden">
                <div class="slider-track" id="sliderTrack">
                    <div class="slide">
                        <img src="image.php?file=slide1.png&type=banner" alt="Banner 1" class="w-full rounded-xl">
                    </div>
                    <div class="slide">
                        <img src="image.php?file=slide2.png&type=banner" alt="Banner 2" class="w-full rounded-xl">
                    </div>
                    <div class="slide">
                        <img src="image.php?file=slide3.png&type=banner" alt="Banner 3" class="w-full rounded-xl">
                    </div>
                    <div class="slide">
                        <img src="image.php?file=slide4.png&type=banner" alt="Banner 4" class="w-full rounded-xl">
                    </div>
                    <div class="slide">
                        <img src="image.php?file=slide5.png&type=banner" alt="Banner 5" class="w-full rounded-xl">
                    </div>
                </div>
                <!-- Controles -->
                <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-2 shadow-lg z-10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-2 shadow-lg z-10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
            <!-- Indicadores -->
            <div class="flex justify-center mt-4 space-x-2">
                <button onclick="goToSlide(0)" class="dot w-3 h-3 rounded-full bg-gray-800"></button>
                <button onclick="goToSlide(1)" class="dot w-3 h-3 rounded-full bg-gray-300"></button>
                <button onclick="goToSlide(2)" class="dot w-3 h-3 rounded-full bg-gray-300"></button>
                <button onclick="goToSlide(3)" class="dot w-3 h-3 rounded-full bg-gray-300"></button>
                <button onclick="goToSlide(4)" class="dot w-3 h-3 rounded-full bg-gray-300"></button>
            </div>
        </div>
    </section>

    <!-- Produtos em Destaque -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-center mb-8 text-gray-900">Nossos Produtos</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
                <?php 
                $featuredProducts = array_slice($products, 0, 12);
                foreach ($featuredProducts as $product): 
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
        </div>
    </section>

    <!-- Seções por Coleção -->
    <?php foreach ($collections as $collection): 
        $collectionProducts = $productsByCollection[$collection['slug']] ?? [];
        if (empty($collectionProducts)) continue;
        $collectionProducts = array_slice($collectionProducts, 0, 6);
    ?>
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($collection['name']) ?></h2>
                <a href="collection.php?slug=<?= urlencode($collection['slug']) ?>" class="text-green-600 hover:text-green-700 font-medium flex items-center">
                    Ver todos
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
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
        </div>
    </section>
    <?php endforeach; ?>

    <!-- Footer -->
    <footer class="bg-black text-white py-12">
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
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/>
                            </svg>
                        </a>
                    </div>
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
                <p class="text-gray-400 text-sm mb-4">
                    Mansão Maromba - 2026. Todos os direitos reservados.
                </p>
                <div class="flex items-center justify-center space-x-2">
                    <span class="text-gray-500 text-sm">Nós aceitamos:</span>
                    <div class="flex space-x-2">
                        <span class="bg-gray-800 px-2 py-1 rounded text-xs">PIX</span>
                        <span class="bg-gray-800 px-2 py-1 rounded text-xs">VISA</span>
                        <span class="bg-gray-800 px-2 py-1 rounded text-xs">MASTERCARD</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Script do Slider -->
    <script>
        let currentSlide = 0;
        const totalSlides = 5;
        const track = document.getElementById('sliderTrack');
        const dots = document.querySelectorAll('.dot');

        function updateSlider() {
            track.style.transform = `translateX(-${currentSlide * 100}%)`;
            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-gray-800', i === currentSlide);
                dot.classList.toggle('bg-gray-300', i !== currentSlide);
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlider();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlider();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateSlider();
        }

        setInterval(nextSlide, 5000);
    </script>
    <script src="js/geolocation.js"></script>
</body>
</html>
