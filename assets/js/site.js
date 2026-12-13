(function () {
    'use strict';

    var header = document.querySelector('[data-site-header]');
    var menuToggle = document.querySelector('[data-menu-toggle]');
    var nav = document.getElementById('menu-principal');
    var navLinks = nav ? Array.prototype.slice.call(nav.querySelectorAll('.site-nav__link')) : [];
    var sections = navLinks.map(function (link) {
        var hash = link.getAttribute('href') || '';
        return hash.charAt(0) === '#' ? document.querySelector(hash) : null;
    }).filter(Boolean);

    /* Header e link ativo -------------------------------------------------- */

    var ticking = false;

    function setActiveSection(section) {
        if (!section) {
            return;
        }

        navLinks.forEach(function (link) {
            var isActive = link.getAttribute('href') === '#' + section.id;
            link.classList.toggle('is-active', isActive);

            if (isActive) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    }

    function updateOnScroll() {
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 24);
        }

        if (sections.length) {
            var reference = window.innerHeight * 0.35;
            var current = sections[0];

            sections.forEach(function (section) {
                if (section.getBoundingClientRect().top <= reference) {
                    current = section;
                }
            });

            setActiveSection(current);
        }

        ticking = false;
    }

    function requestScrollUpdate() {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(updateOnScroll);
        }
    }

    updateOnScroll();
    window.addEventListener('scroll', requestScrollUpdate, { passive: true });
    window.addEventListener('resize', requestScrollUpdate);

    /* Menu mobile ---------------------------------------------------------- */

    function setMenu(open) {
        if (!menuToggle || !nav) {
            return;
        }

        nav.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        menuToggle.setAttribute('aria-label', open ? 'Fechar menu de navegação' : 'Abrir menu de navegação');
        document.body.classList.toggle('menu-open', open);
    }

    if (menuToggle && nav) {
        menuToggle.addEventListener('click', function () {
            setMenu(!nav.classList.contains('is-open'));
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setMenu(false);
            });
        });

        document.addEventListener('click', function (event) {
            if (!nav.classList.contains('is-open')) {
                return;
            }

            if (!header.contains(event.target)) {
                setMenu(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && nav.classList.contains('is-open')) {
                setMenu(false);
                menuToggle.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 960 && nav.classList.contains('is-open')) {
                setMenu(false);
            }
        });
    }

    /* Animações de entrada ------------------------------------------------- */

    var revealItems = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window && revealItems.length) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        revealItems.forEach(function (item) {
            revealObserver.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    }

    /* Vídeos: apenas um em reprodução -------------------------------------- */

    var videos = Array.prototype.slice.call(document.querySelectorAll('video'));

    videos.forEach(function (video) {
        video.addEventListener('play', function () {
            videos.forEach(function (other) {
                if (other !== video && !other.paused) {
                    other.pause();
                }
            });
        });
    });

    /* Lightbox da galeria -------------------------------------------------- */

    var lightbox = document.getElementById('lightbox');
    var triggers = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));

    if (lightbox && triggers.length && typeof lightbox.showModal === 'function') {
        var lightboxImage = lightbox.querySelector('[data-lightbox-image]');
        var lightboxCaption = lightbox.querySelector('[data-lightbox-caption]');
        var lightboxCounter = lightbox.querySelector('[data-lightbox-counter]');
        var lightboxClose = lightbox.querySelector('[data-lightbox-close]');
        var lightboxPrev = lightbox.querySelector('[data-lightbox-prev]');
        var lightboxNext = lightbox.querySelector('[data-lightbox-next]');
        var currentIndex = 0;
        var lastTrigger = null;

        var renderLightbox = function (index) {
            currentIndex = (index + triggers.length) % triggers.length;

            var trigger = triggers[currentIndex];
            var fullSrc = trigger.getAttribute('data-full') || trigger.getAttribute('href');
            var alt = trigger.getAttribute('data-alt') || '';
            var caption = trigger.getAttribute('data-caption') || '';

            lightboxImage.src = fullSrc;
            lightboxImage.alt = alt;
            lightboxCaption.textContent = caption;
            lightboxCounter.textContent = (currentIndex + 1) + ' / ' + triggers.length;

            var hasMultiple = triggers.length > 1;
            if (lightboxPrev) {
                lightboxPrev.hidden = !hasMultiple;
            }
            if (lightboxNext) {
                lightboxNext.hidden = !hasMultiple;
            }

            [-1, 1].forEach(function (offset) {
                var neighbor = triggers[(currentIndex + offset + triggers.length) % triggers.length];
                var neighborSrc = neighbor.getAttribute('data-full');

                if (neighborSrc) {
                    var preload = new Image();
                    preload.src = neighborSrc;
                }
            });
        };

        var openLightbox = function (index, trigger) {
            lastTrigger = trigger;
            renderLightbox(index);

            if (!lightbox.open) {
                lightbox.showModal();
                document.body.classList.add('lightbox-open');
            }
        };

        triggers.forEach(function (trigger, index) {
            trigger.addEventListener('click', function (event) {
                event.preventDefault();
                openLightbox(index, trigger);
            });
        });

        if (lightboxClose) {
            lightboxClose.addEventListener('click', function () {
                lightbox.close();
            });
        }

        if (lightboxPrev) {
            lightboxPrev.addEventListener('click', function () {
                renderLightbox(currentIndex - 1);
            });
        }

        if (lightboxNext) {
            lightboxNext.addEventListener('click', function () {
                renderLightbox(currentIndex + 1);
            });
        }

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                lightbox.close();
            }
        });

        lightbox.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                renderLightbox(currentIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                renderLightbox(currentIndex + 1);
            }
        });

        lightbox.addEventListener('close', function () {
            document.body.classList.remove('lightbox-open');

            if (lastTrigger) {
                lastTrigger.focus();
            }
        });
    }
})();
