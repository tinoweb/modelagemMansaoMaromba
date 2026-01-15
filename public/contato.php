<?php
/**
 * Página de Contato - Bebida Mansão Maromba
 */

// Carregar dados do JSON
$dataFile = __DIR__ . '/../data/site_data.json';
$data = [];
$collections = [];

if (file_exists($dataFile)) {
    $jsonContent = file_get_contents($dataFile);
    $data = json_decode($jsonContent, true);
    $collections = $data['collections'] ?? [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - Bebida Mansão Maromba</title>
    <meta name="description" content="Entre em contato conosco. Bebidas premium com sabores únicos.">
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
                            <a href="collection.php?slug=<?= urlencode($collection['slug']) ?>" class="block px-4 py-2 text-sm text-gray-700 hover:text-black hover:bg-gray-100">
                                <?= htmlspecialchars($collection['name']) ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <a href="contato.php" class="text-green-600 font-medium">Contato</a>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <nav class="bg-gray-50 border-b border-gray-200">
        <div class="container mx-auto px-4 py-3">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="index.php" class="hover:text-gray-900 transition">Início</a></li>
                <li><span class="mx-2">›</span></li>
                <li class="text-gray-900 font-medium">Contato</li>
            </ol>
        </div>
    </nav>

    <!-- Conteúdo -->
    <main class="py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-3xl font-bold text-gray-900 mb-8 text-center">Entre em Contato</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <!-- Informações de Contato -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Informações</h2>
                            <div class="space-y-4">
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-900">E-mail</h3>
                                        <p class="text-gray-600">contato@tecnosolutions.com.br</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-900">WhatsApp</h3>
                                        <p class="text-gray-600">(11) 98764-3210</p>
                                    </div>
                                </div>
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-900">Localização</h3>
                                        <p class="text-gray-600">São Paulo – SP</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Horário de Atendimento</h2>
                            <div class="space-y-2 text-gray-600">
                                <p><strong>Segunda a Sexta:</strong> 9h às 18h</p>
                                <p><strong>Sábado:</strong> 9h às 13h</p>
                                <p><strong>Domingo:</strong> Fechado</p>
                            </div>
                        </div>
                    </div>

                    <!-- Formulário de Contato -->
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Envie uma Mensagem</h2>
                        <form class="space-y-4" id="contactForm">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
                                <input type="text" id="name" name="name" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                                <input type="email" id="email" name="email" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                                <input type="tel" id="phone" name="phone" class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">Assunto</label>
                                <select id="subject" name="subject" class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                    <option value="">Selecione...</option>
                                    <option value="duvida">Dúvida sobre produto</option>
                                    <option value="pedido">Informações sobre pedido</option>
                                    <option value="parceria">Parceria comercial</option>
                                    <option value="outro">Outro assunto</option>
                                </select>
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Mensagem</label>
                                <textarea id="message" name="message" rows="4" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 resize-none"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                                Enviar Mensagem
                            </button>
                        </form>
                    </div>
                </div>
            </div>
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
                        <li>E-mail: contato@tecnosolutions.com.br</li>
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

    <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Mensagem enviada com sucesso! Entraremos em contato em breve.');
            this.reset();
        });
    </script>
    <script src="js/geolocation.js"></script>
</body>
</html>
