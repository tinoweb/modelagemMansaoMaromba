<?php
/**
 * Página do Carrinho - Bebida Mansão Maromba
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho - Bebida Mansão Maromba</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-dark': '#1a1a1a',
                        'brand-darker': '#0d0d0d',
                        'brand-gold': '#c9a962',
                        'brand-green': '#22c55e',
                    },
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-darker text-white font-sans">
    <!-- Barra de Anúncio -->
    <div class="bg-brand-green text-white text-center py-2 text-sm font-medium">
        <span>🚚 Frete grátis para <span id="frete-cidade"><strong>sua região</strong></span> e Região</span>
    </div>

    <!-- Header -->
    <header class="bg-brand-dark border-b border-gray-800 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <a href="index.php" class="flex items-center">
                    <span class="text-xl font-bold text-white">MANSÃO<span class="text-brand-gold">MAROMBA</span></span>
                </a>
                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="text-white hover:text-brand-gold transition">Início</a>
                    <a href="index.php#produtos" class="text-white hover:text-brand-gold transition">Produtos</a>
                    <a href="contato.php" class="text-white hover:text-brand-gold transition">Contato</a>
                </nav>
                <div class="flex items-center space-x-4">
                    <a href="carrinho.php" class="text-brand-gold flex items-center">
                        <span class="relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span id="cart-badge" class="absolute -top-2 -right-2 bg-brand-green text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">0</span>
                        </span>
                        <span class="hidden md:inline ml-2 text-sm">Carrinho</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Conteúdo do Carrinho -->
    <main class="py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold mb-8">Seu Carrinho</h1>

            <!-- Carrinho Vazio -->
            <div id="empty-cart" class="text-center py-20 hidden">
                <div class="text-6xl mb-4">🛒</div>
                <h2 class="text-2xl font-bold mb-2">Seu carrinho está vazio</h2>
                <p class="text-gray-400 mb-6">Adicione produtos para continuar comprando.</p>
                <a href="index.php" class="inline-block bg-brand-green hover:bg-green-600 text-white font-semibold py-3 px-8 rounded-lg transition">
                    Continuar Comprando
                </a>
            </div>

            <!-- Carrinho com Itens -->
            <div id="cart-content" class="hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Lista de Itens -->
                    <div class="lg:col-span-2">
                        <div class="bg-brand-dark rounded-xl border border-gray-800 overflow-hidden">
                            <div class="p-4 border-b border-gray-800">
                                <div class="grid grid-cols-12 gap-4 text-sm text-gray-400 font-medium">
                                    <div class="col-span-6">Produto</div>
                                    <div class="col-span-2 text-center">Qtd</div>
                                    <div class="col-span-2 text-right">Preço</div>
                                    <div class="col-span-2 text-right">Total</div>
                                </div>
                            </div>
                            <div id="cart-items">
                                <!-- Items serão inseridos via JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Resumo do Pedido -->
                    <div class="lg:col-span-1">
                        <div class="bg-brand-dark rounded-xl border border-gray-800 p-6 sticky top-24">
                            <h2 class="text-xl font-bold mb-6">Resumo do Pedido</h2>
                            
                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between text-gray-400">
                                    <span>Subtotal</span>
                                    <span id="subtotal">R$ 0,00</span>
                                </div>
                                <div class="flex justify-between text-gray-400">
                                    <span>Frete</span>
                                    <span class="text-brand-green">Grátis</span>
                                </div>
                                <div class="border-t border-gray-800 pt-4 flex justify-between text-lg font-bold">
                                    <span>Total</span>
                                    <span id="total" class="text-brand-green">R$ 0,00</span>
                                </div>
                            </div>

                            <button class="w-full bg-brand-green hover:bg-green-600 text-white font-semibold py-4 rounded-lg transition mb-4">
                                Finalizar Compra
                            </button>

                            <a href="index.php" class="block text-center text-gray-400 hover:text-white transition text-sm">
                                Continuar Comprando
                            </a>

                            <div class="mt-6 pt-6 border-t border-gray-800">
                                <p class="text-xs text-gray-500 mb-3">Formas de pagamento:</p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="bg-gray-700 px-2 py-1 rounded text-xs">PIX</span>
                                    <span class="bg-gray-700 px-2 py-1 rounded text-xs">VISA</span>
                                    <span class="bg-gray-700 px-2 py-1 rounded text-xs">MASTERCARD</span>
                                    <span class="bg-gray-700 px-2 py-1 rounded text-xs">ELO</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-brand-dark border-t border-gray-800 py-12 mt-16">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-400 text-sm">
                Mansão Maromba - 83912566000109 - 2026. Todos os direitos reservados.
            </p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            renderCart();
        });

        function getCart() {
            const cart = localStorage.getItem('cart');
            return cart ? JSON.parse(cart) : [];
        }

        function saveCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        function formatPrice(value) {
            return 'R$ ' + value.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function renderCart() {
            const cart = getCart();
            const emptyCart = document.getElementById('empty-cart');
            const cartContent = document.getElementById('cart-content');
            const cartItems = document.getElementById('cart-items');
            const cartBadge = document.getElementById('cart-badge');

            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartBadge.textContent = totalItems;

            if (cart.length === 0) {
                emptyCart.classList.remove('hidden');
                cartContent.classList.add('hidden');
                return;
            }

            emptyCart.classList.add('hidden');
            cartContent.classList.remove('hidden');

            let html = '';
            let subtotal = 0;

            cart.forEach((item, index) => {
                const itemTotal = item.price_value * item.quantity;
                subtotal += itemTotal;

                html += `
                    <div class="p-4 border-b border-gray-800 last:border-b-0">
                        <div class="grid grid-cols-12 gap-4 items-center">
                            <div class="col-span-6 flex items-center space-x-4">
                                <img src="${item.image || 'assets/images/placeholder.jpg'}" alt="${item.title}" class="w-16 h-16 object-contain bg-white rounded-lg p-1">
                                <div>
                                    <h3 class="font-medium text-sm">${item.title}</h3>
                                    <button onclick="removeItem(${index})" class="text-red-500 text-xs hover:text-red-400 mt-1">Remover</button>
                                </div>
                            </div>
                            <div class="col-span-2 flex items-center justify-center">
                                <div class="flex items-center border border-gray-700 rounded">
                                    <button onclick="updateQty(${index}, -1)" class="px-2 py-1 text-gray-400 hover:text-white">-</button>
                                    <span class="px-2">${item.quantity}</span>
                                    <button onclick="updateQty(${index}, 1)" class="px-2 py-1 text-gray-400 hover:text-white">+</button>
                                </div>
                            </div>
                            <div class="col-span-2 text-right text-gray-400">${formatPrice(item.price_value)}</div>
                            <div class="col-span-2 text-right font-bold text-brand-green">${formatPrice(itemTotal)}</div>
                        </div>
                    </div>
                `;
            });

            cartItems.innerHTML = html;
            document.getElementById('subtotal').textContent = formatPrice(subtotal);
            document.getElementById('total').textContent = formatPrice(subtotal);
        }

        function updateQty(index, delta) {
            const cart = getCart();
            cart[index].quantity += delta;
            if (cart[index].quantity < 1) {
                cart.splice(index, 1);
            }
            saveCart(cart);
        }

        function removeItem(index) {
            const cart = getCart();
            cart.splice(index, 1);
            saveCart(cart);
        }
    </script>
    <script src="js/geolocation.js"></script>
</body>
</html>
