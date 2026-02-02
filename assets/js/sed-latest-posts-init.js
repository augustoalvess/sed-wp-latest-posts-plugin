/**
 * Inicializacao dos Sliders usando Swiper
 *
 * @package SED_Latest_Posts
 */

(function () {
    'use strict';

    // Breakpoint para mobile (deve coincidir com CSS)
    const MOBILE_BREAKPOINT = 768;

    // Armazenar instancias do Swiper para Latest Posts (para gerenciar resize)
    let latestPostsSwiperInstances = [];

    document.addEventListener('DOMContentLoaded', function () {
        initLatestPostsSliders();
        handleFirstItemMobileClass();

        // Gerenciar resize para Latest Posts slider e classe mobile
        window.addEventListener('resize', debounce(function () {
            handleLatestPostsResize();
            handleFirstItemMobileClass();
        }, 250));
    });

    /**
     * Inicializar sliders de Latest Posts (apenas no mobile)
     */
    function initLatestPostsSliders() {
        const sliders = document.querySelectorAll('.wte-latest-posts-swiper');

        sliders.forEach(function (slider) {
            // Verificar se estamos no mobile
            if (window.innerWidth <= MOBILE_BREAKPOINT) {
                initSingleLatestPostsSlider(slider);
            }
        });
    }

    /**
     * Inicializar um unico slider de Latest Posts
     */
    function initSingleLatestPostsSlider(slider) {
        // Evitar dupla inicializacao
        if (slider.classList.contains('swiper-initialized')) {
            return null;
        }

        // Ler configuracoes dos atributos data
        const autoplay = slider.dataset.autoplay === 'true';
        const speed = parseInt(slider.dataset.speed) || 5000;

        // Configuracao do Swiper para Latest Posts
        const swiperConfig = {
            loop: true,
            speed: 800,
            spaceBetween: 20,
            autoHeight: true,
            observer: true,
            observeParents: true,

            // Navegacao (Setas)
            navigation: {
                nextEl: slider.closest('.wte-latest-posts-wrapper') ? slider.closest('.wte-latest-posts-wrapper').querySelector('.swiper-button-next') : null,
                prevEl: slider.closest('.wte-latest-posts-wrapper') ? slider.closest('.wte-latest-posts-wrapper').querySelector('.swiper-button-prev') : null,
            },
        };

        // Adicionar Autoplay se configurado
        if (autoplay) {
            swiperConfig.autoplay = {
                delay: speed,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            };
        }

        // Inicializar e armazenar instancia
        const swiperInstance = new Swiper(slider, swiperConfig);

        // Armazenar referencia para gerenciar no resize
        latestPostsSwiperInstances.push({
            element: slider,
            instance: swiperInstance
        });

        return swiperInstance;
    }

    /**
     * Gerenciar resize para Latest Posts sliders
     * Inicializa no mobile, destroi no desktop
     */
    function handleLatestPostsResize() {
        const isMobile = window.innerWidth <= MOBILE_BREAKPOINT;
        const sliders = document.querySelectorAll('.wte-latest-posts-swiper');

        sliders.forEach(function (slider) {
            const existingInstance = latestPostsSwiperInstances.find(item => item.element === slider);

            if (isMobile) {
                // Mobile: Inicializar se nao existir
                if (!existingInstance && !slider.classList.contains('swiper-initialized')) {
                    initSingleLatestPostsSlider(slider);
                }
            } else {
                // Desktop: Destruir se existir
                if (existingInstance && existingInstance.instance) {
                    existingInstance.instance.destroy(true, true);
                    // Remover da lista
                    latestPostsSwiperInstances = latestPostsSwiperInstances.filter(item => item.element !== slider);
                }
            }
        });
    }

    /**
     * Gerenciar classe do primeiro item no mobile
     * Adiciona/remove classe wte-mobile-card-style baseado no viewport
     */
    function handleFirstItemMobileClass() {
        const wrappers = document.querySelectorAll('.wte-latest-posts-wrapper');
        const isMobile = window.innerWidth <= MOBILE_BREAKPOINT;

        wrappers.forEach(function (wrapper) {
            const firstSlide = wrapper.querySelector('.wte-latest-posts-slide-large');
            if (!firstSlide) return;

            if (isMobile) {
                firstSlide.classList.add('wte-mobile-card-style');
            } else {
                firstSlide.classList.remove('wte-mobile-card-style');
            }
        });
    }

    /**
     * Funcao debounce para otimizar eventos de resize
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

})();
