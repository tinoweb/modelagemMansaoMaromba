"""
Script de extração de dados do site Bebida Mansão Maromba
Extrai produtos, imagens, descrições e salva em JSON
"""

import requests
from bs4 import BeautifulSoup
import json
import os
import re
import time
from urllib.parse import urljoin, urlparse
import hashlib

class BebidaMarombaScraper:
    def __init__(self):
        self.base_url = "https://bebidamansaomaromba.com"
        self.session = requests.Session()
        self.session.headers.update({
            'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Accept': 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
            'Accept-Language': 'pt-BR,pt;q=0.9,en-US;q=0.8,en;q=0.7',
        })
        self.data_dir = os.path.join(os.path.dirname(__file__), '..', 'data')
        self.images_dir = os.path.join(self.data_dir, 'images')
        self.products_dir = os.path.join(self.images_dir, 'products')
        self.categories_dir = os.path.join(self.images_dir, 'categories')
        self.banners_dir = os.path.join(self.images_dir, 'banners')
        
        # Criar diretórios
        for dir_path in [self.data_dir, self.images_dir, self.products_dir, self.categories_dir, self.banners_dir]:
            os.makedirs(dir_path, exist_ok=True)
    
    def get_page(self, url):
        """Faz requisição e retorna BeautifulSoup"""
        try:
            response = self.session.get(url, timeout=30)
            response.raise_for_status()
            return BeautifulSoup(response.content, 'html.parser')
        except Exception as e:
            print(f"Erro ao acessar {url}: {e}")
            return None
    
    def download_image(self, img_url, save_dir, filename=None):
        """Baixa imagem e salva localmente"""
        try:
            if not img_url:
                return None
            
            # Limpar URL
            if img_url.startswith('//'):
                img_url = 'https:' + img_url
            elif not img_url.startswith('http'):
                img_url = urljoin(self.base_url, img_url)
            
            # Gerar nome do arquivo
            if not filename:
                parsed = urlparse(img_url)
                filename = os.path.basename(parsed.path)
                if not filename or '.' not in filename:
                    ext = '.jpg'
                    filename = hashlib.md5(img_url.encode()).hexdigest()[:12] + ext
            
            filepath = os.path.join(save_dir, filename)
            
            # Verificar se já existe
            if os.path.exists(filepath):
                return filename
            
            response = self.session.get(img_url, timeout=30)
            response.raise_for_status()
            
            with open(filepath, 'wb') as f:
                f.write(response.content)
            
            print(f"  ✓ Imagem baixada: {filename}")
            return filename
            
        except Exception as e:
            print(f"  ✗ Erro ao baixar imagem {img_url}: {e}")
            return None
    
    def extract_collections(self):
        """Extrai todas as coleções/categorias"""
        print("\n📂 Extraindo coleções...")
        collections = []
        
        soup = self.get_page(self.base_url)
        if not soup:
            return collections
        
        # Buscar links de coleções no menu
        collection_links = soup.select('a[href*="/collections/"]')
        seen_urls = set()
        
        for link in collection_links:
            href = link.get('href', '')
            if '/collections/' in href and href not in seen_urls:
                full_url = urljoin(self.base_url, href)
                name = link.get_text(strip=True)
                if name and '/products/' not in href:
                    seen_urls.add(href)
                    collections.append({
                        'name': name,
                        'url': full_url,
                        'slug': href.split('/collections/')[-1].split('?')[0].split('/')[0]
                    })
        
        # Adicionar coleções conhecidas
        known_collections = [
            {'name': 'Alcoólicos - Combo 6 unidades', 'slug': 'alcoolicos-combo-6-unidades'},
            {'name': 'Alcoólicos - Unidade', 'slug': 'alcoolicos-unidade'},
            {'name': 'Não Alcoólicos - Combo 6 unidades', 'slug': 'nao-alcoolicos-combo-6-unidades'},
            {'name': 'Não Alcoólicos - Unidade', 'slug': 'nao-alcoolicos-unidade'},
        ]
        
        for col in known_collections:
            if col['slug'] not in [c['slug'] for c in collections]:
                collections.append({
                    'name': col['name'],
                    'url': f"{self.base_url}/collections/{col['slug']}",
                    'slug': col['slug']
                })
        
        print(f"  Encontradas {len(collections)} coleções")
        return collections
    
    def extract_products_from_collection(self, collection_url):
        """Extrai produtos de uma coleção"""
        products = []
        page = 1
        
        while True:
            url = f"{collection_url}?page={page}"
            soup = self.get_page(url)
            
            if not soup:
                break
            
            product_cards = soup.select('.product-card, .grid-product, [class*="product"]')
            
            if not product_cards:
                # Tentar outro seletor
                product_cards = soup.select('a[href*="/products/"]')
            
            found_products = False
            
            for card in product_cards:
                # Extrair link do produto
                if card.name == 'a':
                    link = card
                else:
                    link = card.select_one('a[href*="/products/"]')
                
                if not link:
                    continue
                
                href = link.get('href', '')
                if '/products/' not in href:
                    continue
                
                product_url = urljoin(self.base_url, href.split('?')[0])
                
                # Evitar duplicatas
                if any(p['url'] == product_url for p in products):
                    continue
                
                products.append({'url': product_url})
                found_products = True
            
            if not found_products or page > 10:
                break
            
            page += 1
            time.sleep(0.5)
        
        return products
    
    def extract_product_details(self, product_url):
        """Extrai detalhes completos de um produto"""
        soup = self.get_page(product_url)
        if not soup:
            return None
        
        product = {
            'url': product_url,
            'slug': product_url.split('/products/')[-1].split('?')[0],
            'images': [],
            'images_local': [],
        }
        
        # Título
        title_elem = soup.select_one('h1, .product-title, .product__title, [class*="product-name"]')
        product['title'] = title_elem.get_text(strip=True) if title_elem else 'Produto'
        
        # Preço
        price_elem = soup.select_one('.price, .product-price, [class*="price"]')
        if price_elem:
            price_text = price_elem.get_text(strip=True)
            # Extrair valor numérico
            price_match = re.search(r'R\$\s*([\d.,]+)', price_text)
            if price_match:
                product['price'] = price_match.group(0)
                product['price_value'] = float(price_match.group(1).replace('.', '').replace(',', '.'))
            else:
                product['price'] = price_text
                product['price_value'] = 0
        else:
            product['price'] = 'R$ 0,00'
            product['price_value'] = 0
        
        # Preço parcelado
        installment_elem = soup.select_one('[class*="installment"], [class*="parcel"]')
        if installment_elem:
            product['installment'] = installment_elem.get_text(strip=True)
        
        # Descrição
        desc_elem = soup.select_one('.product-description, .description, [class*="description"], .rte')
        if desc_elem:
            product['description'] = desc_elem.get_text(strip=True)
            product['description_html'] = str(desc_elem)
        else:
            product['description'] = ''
            product['description_html'] = ''
        
        # Imagens
        img_elems = soup.select('.product-image img, .product-gallery img, [class*="product"] img, .product__media img')
        for img in img_elems:
            src = img.get('src') or img.get('data-src') or img.get('data-lazy')
            if src:
                # Limpar URL da imagem
                if src.startswith('//'):
                    src = 'https:' + src
                # Remover parâmetros de tamanho para pegar imagem maior
                src = re.sub(r'_\d+x\d*\.', '_1024x.', src)
                src = re.sub(r'\?.*$', '', src)
                if src not in product['images']:
                    product['images'].append(src)
        
        # Baixar imagens
        for i, img_url in enumerate(product['images']):
            filename = f"{product['slug']}_{i+1}.jpg"
            local_file = self.download_image(img_url, self.products_dir, filename)
            if local_file:
                product['images_local'].append(local_file)
        
        # Teor alcoólico
        alcohol_match = re.search(r'Teor\s*alco[oó]lico[:\s]*([\d,]+%?)', product['description'], re.IGNORECASE)
        if alcohol_match:
            product['alcohol_content'] = alcohol_match.group(1)
        
        # Produtos relacionados
        related = []
        related_section = soup.select_one('[class*="related"], [class*="recommend"], .product-recommendations')
        if related_section:
            related_links = related_section.select('a[href*="/products/"]')
            for link in related_links[:6]:
                href = link.get('href', '')
                if '/products/' in href:
                    related_url = urljoin(self.base_url, href.split('?')[0])
                    if related_url != product_url and related_url not in related:
                        related.append(related_url)
        product['related_products'] = related
        
        return product
    
    def extract_homepage(self):
        """Extrai dados da página inicial"""
        print("\n🏠 Extraindo página inicial...")
        
        soup = self.get_page(self.base_url)
        if not soup:
            return {}
        
        homepage = {
            'banners': [],
            'featured_products': [],
            'sections': []
        }
        
        # Banners/Slides
        slides = soup.select('.slideshow img, .banner img, .hero img, [class*="slide"] img')
        for i, img in enumerate(slides):
            src = img.get('src') or img.get('data-src')
            if src:
                if src.startswith('//'):
                    src = 'https:' + src
                filename = f"banner_{i+1}.jpg"
                local_file = self.download_image(src, self.banners_dir, filename)
                homepage['banners'].append({
                    'url': src,
                    'local': local_file,
                    'alt': img.get('alt', '')
                })
        
        # Logo
        logo = soup.select_one('.header-logo img, .logo img, [class*="logo"] img')
        if logo:
            logo_src = logo.get('src') or logo.get('data-src')
            if logo_src:
                if logo_src.startswith('//'):
                    logo_src = 'https:' + logo_src
                local_file = self.download_image(logo_src, self.images_dir, 'logo.png')
                homepage['logo'] = {
                    'url': logo_src,
                    'local': local_file
                }
        
        # Informações de contato
        contact_info = {}
        email_match = soup.find(string=re.compile(r'[\w\.-]+@[\w\.-]+'))
        if email_match:
            contact_info['email'] = email_match.strip()
        
        homepage['contact'] = contact_info
        
        # Redes sociais
        social_links = []
        social_elems = soup.select('a[href*="facebook"], a[href*="instagram"], a[href*="twitter"], a[href*="youtube"]')
        for elem in social_elems:
            href = elem.get('href', '')
            if 'facebook' in href:
                social_links.append({'platform': 'facebook', 'url': href})
            elif 'instagram' in href:
                social_links.append({'platform': 'instagram', 'url': href})
            elif 'twitter' in href:
                social_links.append({'platform': 'twitter', 'url': href})
            elif 'youtube' in href:
                social_links.append({'platform': 'youtube', 'url': href})
        
        homepage['social_links'] = social_links
        
        # Texto do header (frete grátis, etc)
        announcement = soup.select_one('.announcement-bar, [class*="announcement"], .header-top')
        if announcement:
            homepage['announcement'] = announcement.get_text(strip=True)
        
        return homepage
    
    def run(self):
        """Executa extração completa"""
        print("=" * 60)
        print("🍹 EXTRATOR - BEBIDA MANSÃO MAROMBA")
        print("=" * 60)
        
        all_data = {
            'site_info': {
                'name': 'Bebida Mansão Maromba',
                'url': self.base_url,
                'extracted_at': time.strftime('%Y-%m-%d %H:%M:%S')
            },
            'homepage': {},
            'collections': [],
            'products': []
        }
        
        # 1. Extrair página inicial
        all_data['homepage'] = self.extract_homepage()
        
        # 2. Extrair coleções
        collections = self.extract_collections()
        all_data['collections'] = collections
        
        # 3. Extrair produtos de cada coleção
        all_products = []
        seen_urls = set()
        
        for collection in collections:
            print(f"\n📦 Extraindo produtos de: {collection['name']}")
            products = self.extract_products_from_collection(collection['url'])
            
            for prod in products:
                if prod['url'] not in seen_urls:
                    seen_urls.add(prod['url'])
                    all_products.append(prod)
            
            print(f"  Encontrados {len(products)} produtos")
            time.sleep(1)
        
        # 4. Extrair detalhes de cada produto
        print(f"\n📝 Extraindo detalhes de {len(all_products)} produtos...")
        
        for i, prod in enumerate(all_products):
            print(f"\n[{i+1}/{len(all_products)}] {prod['url']}")
            details = self.extract_product_details(prod['url'])
            if details:
                # Associar à coleção
                for collection in collections:
                    if collection['slug'] in prod['url']:
                        details['collection'] = collection['slug']
                        details['collection_name'] = collection['name']
                        break
                
                all_data['products'].append(details)
            
            time.sleep(0.5)
        
        # 5. Salvar dados
        output_file = os.path.join(self.data_dir, 'site_data.json')
        with open(output_file, 'w', encoding='utf-8') as f:
            json.dump(all_data, f, ensure_ascii=False, indent=2)
        
        print("\n" + "=" * 60)
        print(f"✅ EXTRAÇÃO CONCLUÍDA!")
        print(f"   Coleções: {len(all_data['collections'])}")
        print(f"   Produtos: {len(all_data['products'])}")
        print(f"   Dados salvos em: {output_file}")
        print("=" * 60)
        
        return all_data


if __name__ == '__main__':
    scraper = BebidaMarombaScraper()
    scraper.run()
