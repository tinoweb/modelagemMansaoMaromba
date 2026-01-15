<?php
/**
 * Página de Checkout - Pagamento via PIX
 * Bebida Mansão Maromba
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

$isDirect = isset($_GET['direct']) && $_GET['direct'] == '1';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Bebida Mansão Maromba</title>
    <meta name="description" content="Finalize sua compra com pagamento via PIX.">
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

                <!-- Título -->
                <div class="text-white font-medium">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Checkout Seguro
                    </span>
                </div>

                <!-- Voltar -->
                <a href="javascript:history.back()" class="text-gray-300 hover:text-white flex items-center text-sm">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Voltar
                </a>
            </div>
        </div>
    </header>

    <!-- Conteúdo -->
    <main class="py-8">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-2xl font-bold text-gray-900 mb-8">Finalizar Compra</h1>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Formulário de Dados -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Dados do Cliente</h2>
                            <form id="checkoutForm" class="space-y-4">
                                <div>
                                    <label for="nome" class="block text-sm font-medium text-gray-700 mb-1">Nome Completo *</label>
                                    <input type="text" id="nome" name="nome" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                </div>
                                <div>
                                    <label for="cpf" class="block text-sm font-medium text-gray-700 mb-1">CPF *</label>
                                    <input type="text" id="cpf" name="cpf" required placeholder="000.000.000-00" class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail *</label>
                                    <input type="email" id="email" name="email" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                </div>
                                <div>
                                    <label for="telefone" class="block text-sm font-medium text-gray-700 mb-1">Telefone/WhatsApp *</label>
                                    <input type="tel" id="telefone" name="telefone" required placeholder="(00) 00000-0000" class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                </div>
                            </form>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Endereço de Entrega</h2>
                            <div class="space-y-4">
                                <div class="grid grid-cols-3 gap-4">
                                    <div class="col-span-2">
                                        <label for="cep" class="block text-sm font-medium text-gray-700 mb-1">CEP *</label>
                                        <input type="text" id="cep" name="cep" required placeholder="00000-000" class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                    </div>
                                    <div class="flex items-end">
                                        <button type="button" onclick="buscarCep()" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition">
                                            Buscar
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <label for="endereco" class="block text-sm font-medium text-gray-700 mb-1">Endereço *</label>
                                    <input type="text" id="endereco" name="endereco" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                </div>
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label for="numero" class="block text-sm font-medium text-gray-700 mb-1">Número *</label>
                                        <input type="text" id="numero" name="numero" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                    </div>
                                    <div class="col-span-2">
                                        <label for="complemento" class="block text-sm font-medium text-gray-700 mb-1">Complemento</label>
                                        <input type="text" id="complemento" name="complemento" class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                    </div>
                                </div>
                                <div>
                                    <label for="bairro" class="block text-sm font-medium text-gray-700 mb-1">Bairro *</label>
                                    <input type="text" id="bairro" name="bairro" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="cidade" class="block text-sm font-medium text-gray-700 mb-1">Cidade *</label>
                                        <input type="text" id="cidade" name="cidade" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                    </div>
                                    <div>
                                        <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">Estado *</label>
                                        <select id="estado" name="estado" required class="w-full border border-gray-300 rounded-lg py-2 px-4 text-gray-900 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                                            <option value="">Selecione...</option>
                                            <option value="AC">Acre</option>
                                            <option value="AL">Alagoas</option>
                                            <option value="AP">Amapá</option>
                                            <option value="AM">Amazonas</option>
                                            <option value="BA">Bahia</option>
                                            <option value="CE">Ceará</option>
                                            <option value="DF">Distrito Federal</option>
                                            <option value="ES">Espírito Santo</option>
                                            <option value="GO">Goiás</option>
                                            <option value="MA">Maranhão</option>
                                            <option value="MT">Mato Grosso</option>
                                            <option value="MS">Mato Grosso do Sul</option>
                                            <option value="MG">Minas Gerais</option>
                                            <option value="PA">Pará</option>
                                            <option value="PB">Paraíba</option>
                                            <option value="PR">Paraná</option>
                                            <option value="PE">Pernambuco</option>
                                            <option value="PI">Piauí</option>
                                            <option value="RJ">Rio de Janeiro</option>
                                            <option value="RN">Rio Grande do Norte</option>
                                            <option value="RS">Rio Grande do Sul</option>
                                            <option value="RO">Rondônia</option>
                                            <option value="RR">Roraima</option>
                                            <option value="SC">Santa Catarina</option>
                                            <option value="SP" selected>São Paulo</option>
                                            <option value="SE">Sergipe</option>
                                            <option value="TO">Tocantins</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resumo do Pedido -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h2 class="text-lg font-bold text-gray-900 mb-4">Resumo do Pedido</h2>
                            <div id="orderItems" class="space-y-4 mb-6">
                                <!-- Items serão inseridos via JS -->
                            </div>
                            <div class="border-t border-gray-200 pt-4 space-y-2">
                                <div class="flex justify-between text-gray-600">
                                    <span>Subtotal</span>
                                    <span id="subtotal">R$ 0,00</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Frete</span>
                                    <span class="text-green-600 font-medium">Grátis</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Desconto PIX (10%)</span>
                                    <span id="desconto" class="text-green-600 font-medium">- R$ 0,00</span>
                                </div>
                                <div class="flex justify-between text-xl font-bold text-gray-900 pt-2 border-t border-gray-200">
                                    <span>Total</span>
                                    <span id="total">R$ 0,00</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pagamento PIX -->
                        <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.5 2.1c-.3-.3-.8-.3-1.1 0L8.1 5.4c-.3.3-.3.8 0 1.1l3.3 3.3c.3.3.8.3 1.1 0l3.3-3.3c.3-.3.3-.8 0-1.1L12.5 2.1zM5.4 8.1c-.3-.3-.8-.3-1.1 0L1 11.4c-.3.3-.3.8 0 1.1l3.3 3.3c.3.3.8.3 1.1 0l3.3-3.3c.3-.3.3-.8 0-1.1L5.4 8.1zM19.6 8.1c-.3-.3-.8-.3-1.1 0l-3.3 3.3c-.3.3-.3.8 0 1.1l3.3 3.3c.3.3.8.3 1.1 0l3.3-3.3c.3-.3.3-.8 0-1.1l-3.3-3.3zM12.5 14.1c-.3-.3-.8-.3-1.1 0l-3.3 3.3c-.3.3-.3.8 0 1.1l3.3 3.3c.3.3.8.3 1.1 0l3.3-3.3c.3-.3.3-.8 0-1.1l-3.3-3.3z"/>
                                </svg>
                                Pagamento via PIX
                            </h2>
                            <p class="text-gray-600 text-sm mb-4">
                                Ao clicar em "Gerar PIX", você receberá um QR Code e código copia e cola para efetuar o pagamento.
                            </p>
                            <ul class="text-sm text-gray-600 space-y-2 mb-4">
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Pagamento instantâneo
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    10% de desconto automático
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Confirmação em segundos
                                </li>
                            </ul>
                            <button onclick="gerarPix()" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-4 px-8 rounded-xl transition flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                </svg>
                                <span>Gerar PIX</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal QR Code PIX -->
    <div id="pixModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.5 2.1c-.3-.3-.8-.3-1.1 0L8.1 5.4c-.3.3-.3.8 0 1.1l3.3 3.3c.3.3.8.3 1.1 0l3.3-3.3c.3-.3.3-.8 0-1.1L12.5 2.1zM5.4 8.1c-.3-.3-.8-.3-1.1 0L1 11.4c-.3.3-.3.8 0 1.1l3.3 3.3c.3.3.8.3 1.1 0l3.3-3.3c.3-.3.3-.8 0-1.1L5.4 8.1zM19.6 8.1c-.3-.3-.8-.3-1.1 0l-3.3 3.3c-.3.3-.3.8 0 1.1l3.3 3.3c.3.3.8.3 1.1 0l3.3-3.3c.3-.3.3-.8 0-1.1l-3.3-3.3zM12.5 14.1c-.3-.3-.8-.3-1.1 0l-3.3 3.3c-.3.3-.3.8 0 1.1l3.3 3.3c.3.3.8.3 1.1 0l3.3-3.3c.3-.3.3-.8 0-1.1l-3.3-3.3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Pagamento PIX</h3>
                <p class="text-gray-600 text-sm mb-4">Escaneie o QR Code ou copie o código abaixo</p>
                
                <!-- QR Code Placeholder -->
                <div class="bg-gray-100 rounded-xl p-4 mb-4">
                    <div id="qrCodeContainer" class="w-48 h-48 mx-auto bg-white rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
                        <span class="text-gray-400 text-sm">QR Code será gerado aqui</span>
                    </div>
                </div>

                <!-- Valor -->
                <div class="bg-green-50 rounded-lg p-3 mb-4">
                    <p class="text-sm text-gray-600">Valor a pagar:</p>
                    <p id="pixValue" class="text-2xl font-bold text-green-600">R$ 0,00</p>
                </div>

                <!-- Código Copia e Cola -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Código PIX (Copia e Cola)</label>
                    <div class="flex">
                        <input type="text" id="pixCode" readonly value="00020126580014br.gov.bcb.pix..." class="flex-1 border border-gray-300 rounded-l-lg py-2 px-3 text-sm text-gray-600 bg-gray-50">
                        <button onclick="copyPixCode()" class="bg-green-600 hover:bg-green-700 text-white px-4 rounded-r-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <p class="text-xs text-gray-500 mb-4">
                    O pagamento será confirmado automaticamente em alguns segundos após a transferência.
                </p>

                <button onclick="closePixModal()" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-6 rounded-lg transition">
                    Fechar
                </button>
            </div>
        </div>
    </div>

    <!-- Footer Simples -->
    <footer class="bg-black text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-400 text-sm">
                Mansão Maromba - 2026. Todos os direitos reservados.
            </p>
            <p class="text-gray-500 text-xs mt-2">
                Ambiente seguro para pagamentos
            </p>
        </div>
    </footer>

    <script>
        const isDirect = <?= $isDirect ? 'true' : 'false' ?>;
        let cartItems = [];
        let totalValue = 0;

        document.addEventListener('DOMContentLoaded', function() {
            loadCartItems();
        });

        function loadCartItems() {
            if (isDirect) {
                const directItems = localStorage.getItem('checkout_direct');
                cartItems = directItems ? JSON.parse(directItems) : [];
            } else {
                const cart = localStorage.getItem('cart');
                cartItems = cart ? JSON.parse(cart) : [];
            }

            if (cartItems.length === 0) {
                window.location.href = 'index.php';
                return;
            }

            renderOrderItems();
            calculateTotal();
        }

        function renderOrderItems() {
            const container = document.getElementById('orderItems');
            container.innerHTML = '';

            cartItems.forEach(item => {
                const itemTotal = (item.price_value || 0) * (item.quantity || 1);
                container.innerHTML += `
                    <div class="flex items-center space-x-4 pb-4 border-b border-gray-200">
                        <img src="${item.image}" alt="${item.title}" class="w-16 h-16 object-contain bg-white rounded-lg border border-gray-200">
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900 text-sm">${item.title}</h4>
                            <p class="text-gray-500 text-sm">Qtd: ${item.quantity || 1}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">R$ ${itemTotal.toFixed(2).replace('.', ',')}</p>
                        </div>
                    </div>
                `;
            });
        }

        function calculateTotal() {
            let subtotal = 0;
            cartItems.forEach(item => {
                subtotal += (item.price_value || 0) * (item.quantity || 1);
            });

            const desconto = subtotal * 0.10;
            totalValue = subtotal - desconto;

            document.getElementById('subtotal').textContent = 'R$ ' + subtotal.toFixed(2).replace('.', ',');
            document.getElementById('desconto').textContent = '- R$ ' + desconto.toFixed(2).replace('.', ',');
            document.getElementById('total').textContent = 'R$ ' + totalValue.toFixed(2).replace('.', ',');
        }

        function buscarCep() {
            const cep = document.getElementById('cep').value.replace(/\D/g, '');
            if (cep.length !== 8) {
                alert('CEP inválido');
                return;
            }

            fetch(`https://viacep.com.br/ws/${cep}/json/`)
                .then(response => response.json())
                .then(data => {
                    if (data.erro) {
                        alert('CEP não encontrado');
                        return;
                    }
                    document.getElementById('endereco').value = data.logradouro || '';
                    document.getElementById('bairro').value = data.bairro || '';
                    document.getElementById('cidade').value = data.localidade || '';
                    document.getElementById('estado').value = data.uf || '';
                })
                .catch(() => alert('Erro ao buscar CEP'));
        }

        function gerarPix() {
            // Validar formulário
            const nome = document.getElementById('nome').value;
            const cpf = document.getElementById('cpf').value;
            const email = document.getElementById('email').value;
            const telefone = document.getElementById('telefone').value;
            const cep = document.getElementById('cep').value;
            const endereco = document.getElementById('endereco').value;
            const numero = document.getElementById('numero').value;
            const bairro = document.getElementById('bairro').value;
            const cidade = document.getElementById('cidade').value;
            const estado = document.getElementById('estado').value;

            if (!nome || !cpf || !email || !telefone || !cep || !endereco || !numero || !bairro || !cidade || !estado) {
                alert('Por favor, preencha todos os campos obrigatórios.');
                return;
            }

            // Atualizar valor no modal
            document.getElementById('pixValue').textContent = 'R$ ' + totalValue.toFixed(2).replace('.', ',');
            
            // Gerar código PIX simulado (em produção, isso viria do gateway de pagamento)
            const pixCode = '00020126580014br.gov.bcb.pix0136' + generateRandomString(36) + '5204000053039865802BR5925MANSAO MAROMBA BEBIDAS6009SAO PAULO62070503***6304' + generateRandomString(4);
            document.getElementById('pixCode').value = pixCode;

            // Mostrar modal
            document.getElementById('pixModal').classList.remove('hidden');
        }

        function generateRandomString(length) {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let result = '';
            for (let i = 0; i < length; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return result;
        }

        function copyPixCode() {
            const pixCode = document.getElementById('pixCode');
            pixCode.select();
            document.execCommand('copy');
            
            // Feedback
            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
            setTimeout(() => btn.innerHTML = originalHTML, 2000);
        }

        function closePixModal() {
            document.getElementById('pixModal').classList.add('hidden');
        }

        // Máscaras de input
        document.getElementById('cpf').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            e.target.value = value;
        });

        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            if (value.length > 2) value = '(' + value.slice(0, 2) + ') ' + value.slice(2);
            if (value.length > 10) value = value.slice(0, 10) + '-' + value.slice(10);
            e.target.value = value;
        });

        document.getElementById('cep').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 8) value = value.slice(0, 8);
            if (value.length > 5) value = value.slice(0, 5) + '-' + value.slice(5);
            e.target.value = value;
        });
    </script>
    <script src="js/geolocation.js"></script>
</body>
</html>
