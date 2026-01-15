/**
 * Geolocalização por IP - Bebida Mansão Maromba
 * Usa a API pública ip-api.com para detectar a cidade do visitante
 */

(function() {
    'use strict';

    const CACHE_KEY = 'user_location';
    const CACHE_DURATION = 60 * 60 * 1000; // 1 hora em milissegundos (para detectar mudanças de IP mais rápido)
    const DEFAULT_CITY = 'sua cidade';
    const DEFAULT_STATE = '';

    /**
     * Busca a localização do cache local
     */
    function getFromCache() {
        try {
            const cached = localStorage.getItem(CACHE_KEY);
            if (cached) {
                const data = JSON.parse(cached);
                if (Date.now() - data.timestamp < CACHE_DURATION) {
                    return data;
                }
            }
        } catch (e) {
            console.warn('Erro ao ler cache de localização:', e);
        }
        return null;
    }

    /**
     * Salva a localização no cache local
     */
    function saveToCache(city, state) {
        try {
            localStorage.setItem(CACHE_KEY, JSON.stringify({
                city: city,
                state: state,
                timestamp: Date.now()
            }));
        } catch (e) {
            console.warn('Erro ao salvar cache de localização:', e);
        }
    }

    /**
     * Atualiza o texto do banner de frete
     */
    function updateFreteMessage(city, state) {
        const freteElement = document.getElementById('frete-cidade');
        if (freteElement) {
            let locationText = city;
            if (state) {
                locationText += ', ' + state;
            }
            freteElement.innerHTML = '<strong>' + locationText + '</strong>';
        }
    }

    /**
     * Busca a localização via API pública
     */
    function fetchLocation() {
        // Primeiro verifica o cache
        const cached = getFromCache();
        if (cached) {
            updateFreteMessage(cached.city, cached.state);
            return;
        }

        // API gratuita ip-api.com (limite: 45 req/min)
        fetch('http://ip-api.com/json/?fields=status,city,regionName&lang=pt-BR')
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.status === 'success' && data.city) {
                    const city = data.city;
                    const state = data.regionName || '';
                    saveToCache(city, state);
                    updateFreteMessage(city, state);
                } else {
                    // Fallback para outra API se a primeira falhar
                    fetchLocationFallback();
                }
            })
            .catch(function(error) {
                console.warn('Erro ao buscar localização (ip-api):', error);
                fetchLocationFallback();
            });
    }

    /**
     * API de fallback caso a primeira falhe
     */
    function fetchLocationFallback() {
        // ipapi.co como fallback (limite: 1000 req/dia)
        fetch('https://ipapi.co/json/')
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.city) {
                    const city = data.city;
                    const state = data.region || '';
                    saveToCache(city, state);
                    updateFreteMessage(city, state);
                } else {
                    updateFreteMessage(DEFAULT_CITY, DEFAULT_STATE);
                }
            })
            .catch(function(error) {
                console.warn('Erro ao buscar localização (fallback):', error);
                updateFreteMessage(DEFAULT_CITY, DEFAULT_STATE);
            });
    }

    /**
     * Limpa o cache de localização (útil para forçar atualização)
     */
    function clearLocationCache() {
        try {
            localStorage.removeItem(CACHE_KEY);
        } catch (e) {
            console.warn('Erro ao limpar cache:', e);
        }
    }

    // Expor função para limpar cache manualmente (debug)
    window.clearLocationCache = clearLocationCache;

    // Executa quando o DOM estiver pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fetchLocation);
    } else {
        fetchLocation();
    }
})();
