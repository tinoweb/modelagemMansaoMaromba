# Bebida Mansão Maromba - Site PHP

Site de e-commerce desenvolvido em PHP com TailwindCSS.

## 🚀 Deploy na Hostinger

### Opção 1: Upload via FTP/Gerenciador de Arquivos
1. Acesse o painel da Hostinger
2. Vá em **Gerenciador de Arquivos** ou use FTP
3. Faça upload de **TODOS** os arquivos para a pasta `public_html/`
4. A estrutura deve ficar assim:
   ```
   public_html/
   ├── index.php (redirecionador)
   ├── .htaccess
   ├── public/
   │   ├── index.php
   │   ├── produto.php
   │   ├── collection.php
   │   ├── checkout.php
   │   ├── carrinho.php
   │   ├── contato.php
   │   ├── image.php
   │   ├── config.php
   │   ├── .htaccess
   │   └── assets/
   ├── data/
   │   ├── site_data.json
   │   ├── .htaccess
   │   └── images/
   │       ├── products/
   │       └── banners/
   └── scraper/ (opcional, pode remover)
   ```

### Opção 2: Apontar Document Root para /public
Se preferir, configure o Document Root da Hostinger para apontar diretamente para a pasta `/public`:
1. Acesse **Sites** > **Gerenciar** > **Configurações Avançadas**
2. Altere o Document Root para `/public_html/public`
3. Neste caso, não precisa do `index.php` e `.htaccess` na raiz

### Configurações Importantes
- **PHP**: Versão 7.4 ou superior
- **mod_rewrite**: Deve estar habilitado (geralmente já vem)
- **Permissões**: Pasta `data/` deve ter permissão 755

### Após o Deploy
1. Acesse seu domínio para testar
2. Verifique se as imagens estão carregando
3. Teste o fluxo de compra (carrinho → checkout)

---

## Estrutura do Projeto

```
BEBIDA MANSAO MAROMBA/
├── index.php                  # Redirecionador para public/
├── .htaccess                  # Configuração Apache (raiz)
├── data/                      # Dados extraídos do site
│   ├── images/               
│   │   ├── products/         # Imagens dos produtos
│   │   └── banners/          # Banners do slider
│   ├── site_data.json        # Dados dos produtos em JSON
│   └── .htaccess             # Proteção da pasta
├── public/                    # Arquivos públicos
│   ├── index.php             # Página inicial
│   ├── produto.php           # Detalhes do produto
│   ├── collection.php        # Página de coleção
│   ├── checkout.php          # Checkout com PIX
│   ├── carrinho.php          # Carrinho de compras
│   ├── contato.php           # Página de contato
│   ├── image.php             # Endpoint para servir imagens
│   ├── config.php            # Configurações globais
│   ├── .htaccess             # Configuração Apache
│   └── assets/               # CSS e JS
└── scraper/                   # Scripts de extração (opcional)
    ├── extractor.py          
    └── requirements.txt      
```

## Desenvolvimento Local

### Iniciar servidor PHP
```bash
cd public
php -S localhost:8000
```

Acesse: http://localhost:8000

## Funcionalidades

- **Página Inicial**: Slider de banners, produtos em destaque por categoria
- **Página de Produto**: Detalhes, seletor de quantidade, botão comprar via PIX
- **Página de Coleção**: Lista produtos por categoria
- **Checkout**: Formulário de dados, endereço com busca de CEP, pagamento PIX
- **Carrinho**: Sistema com localStorage
- **Contato**: Formulário de contato

## Tecnologias

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, TailwindCSS, JavaScript
- **Dados**: JSON
- **Pagamento**: PIX (preparado para integração com gateway)

## Layout

- Fundo branco
- Cabeçalho preto com logo, busca e carrinho
- Barra verde de frete grátis
- Rodapé preto
- Cores: Verde (#22c55e), Amarelo (#eab308), Preto (#000)
- Tipografia: Inter (Google Fonts)

---

Desenvolvido em 2026
