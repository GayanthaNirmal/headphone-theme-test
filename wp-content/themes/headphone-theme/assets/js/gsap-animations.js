/**
 * Aura Audio - GSAP Animations (Ravi Klaassens Inspired)
 * Intro entrance, text splits, scroll reveals, parallax, magnetic buttons
 */
(function () {
    'use strict';

    gsap.registerPlugin(ScrollTrigger);

    // ═══════════════════════════════════════
    // INTRO ENTRANCE ANIMATION
    // ═══════════════════════════════════════
    function initIntro() {
        var intro = document.querySelector('.aura-intro');
        if (!intro) { initPageAnimations(); return; }

        var tl = gsap.timeline({
            onComplete: function () {
                intro.style.pointerEvents = 'none';
                initPageAnimations();
            }
        });

        // Brand name reveal (letters slide up)
        tl.to('.aura-intro__brand span', {
            y: 0, duration: 1, ease: 'power4.out', stagger: 0.04
        }, 0.3);

        // Subtitle fade in
        tl.to('.aura-intro__sub', {
            opacity: 1, y: 0, duration: 0.8, ease: 'power3.out'
        }, 0.9);

        // Counter
        tl.to('.aura-intro__counter', {
            opacity: 1, duration: 0.5
        }, 0.8);

        // Line expand
        tl.to('.aura-intro__line', {
            width: 120, duration: 0.8, ease: 'power2.inOut'
        }, 1.0);

        // Hold for a moment
        tl.to({}, { duration: 0.6 });

        // Fade out brand
        tl.to('.aura-intro__content', {
            opacity: 0, scale: 0.95, duration: 0.6, ease: 'power2.in'
        });

        // Counter counts up
        tl.to('.aura-intro__counter', {
            textContent: 100, duration: 1.5, ease: 'power2.inOut',
            snap: { textContent: 1 },
            onUpdate: function () {
                var c = document.querySelector('.aura-intro__counter');
                if (c) c.textContent = Math.round(parseFloat(c.textContent)) + '%';
            }
        }, 0.8);

        // Curtain split open
        tl.to('.aura-intro__curtain--left', {
            x: '-100%', duration: 1, ease: 'power4.inOut'
        }, '-=0.3');
        tl.to('.aura-intro__curtain--right', {
            x: '100%', duration: 1, ease: 'power4.inOut'
        }, '<');
        tl.to('.aura-intro', {
            opacity: 0, duration: 0.3
        }, '-=0.3');

        // Animate hero elements in after intro
        tl.from('[data-hero-reveal]', {
            y: 40, opacity: 0, duration: 1, ease: 'power3.out',
            stagger: 0.12,
            onStart: function () {
                document.querySelectorAll('[data-hero-reveal]').forEach(function (el) {
                    el.classList.add('revealed');
                });
            }
        }, '-=0.5');
    }

    // ═══════════════════════════════════════
    // PAGE ANIMATIONS (after intro completes)
    // ═══════════════════════════════════════
    function initPageAnimations() {
        initScrollReveals();
        initTextSplits();
        initCounters();
        initHeaderScroll();
        initParallax();
        initImageReveals();
        initCardHovers();
        initDock();
    }

    // ═══════════════════════════════════════
    // SCROLL REVEALS
    // ═══════════════════════════════════════
    function initScrollReveals() {
        document.querySelectorAll('[data-aura-reveal]').forEach(function (el) {
            var delay = el.dataset.delay || 0;
            var direction = el.dataset.auraReveal;

            ScrollTrigger.create({
                trigger: el, start: 'top 88%', once: true,
                onEnter: function () {
                    gsap.to(el, {
                        opacity: 1, x: 0, y: 0, scale: 1,
                        duration: 1.2, delay: parseFloat(delay),
                        ease: 'power3.out',
                        onStart: function () { el.classList.add('revealed'); }
                    });
                }
            });
        });
    }

    // ═══════════════════════════════════════
    // TEXT SPLIT ANIMATIONS
    // ═══════════════════════════════════════
    function initTextSplits() {
        document.querySelectorAll('.aura-split-text').forEach(function (el) {
            // Split into words and chars
            var text = el.textContent;
            var words = text.split(' ');
            el.innerHTML = '';

            words.forEach(function (word, wi) {
                var wordSpan = document.createElement('span');
                wordSpan.className = 'word';

                word.split('').forEach(function (char, ci) {
                    var charSpan = document.createElement('span');
                    charSpan.className = 'char';
                    charSpan.textContent = char;
                    charSpan.style.transitionDelay = ((wi * word.length + ci) * 0.02) + 's';
                    wordSpan.appendChild(charSpan);
                });

                el.appendChild(wordSpan);
                if (wi < words.length - 1) {
                    var space = document.createElement('span');
                    space.innerHTML = '&nbsp;';
                    el.appendChild(space);
                }
            });

            ScrollTrigger.create({
                trigger: el, start: 'top 85%', once: true,
                onEnter: function () { el.classList.add('revealed'); }
            });
        });

        // Line reveals
        document.querySelectorAll('.aura-line-reveal').forEach(function (el) {
            ScrollTrigger.create({
                trigger: el, start: 'top 88%', once: true,
                onEnter: function () { el.classList.add('revealed'); }
            });
        });
    }

    // ═══════════════════════════════════════
    // COUNTERS
    // ═══════════════════════════════════════
    function initCounters() {
        document.querySelectorAll('[data-count]').forEach(function (el) {
            var target = parseInt(el.dataset.count, 10);
            ScrollTrigger.create({
                trigger: el, start: 'top 90%', once: true,
                onEnter: function () {
                    gsap.to({ val: 0 }, {
                        val: target, duration: 2.5, ease: 'power2.out',
                        onUpdate: function () {
                            el.textContent = Math.round(this.targets()[0].val);
                        }
                    });
                }
            });
        });
    }

    // ═══════════════════════════════════════
    // HEADER SCROLL EFFECT
    // ═══════════════════════════════════════
    function initHeaderScroll() {
        var header = document.getElementById('aura-header');
        if (!header) return;

        ScrollTrigger.create({
            start: 'top -100',
            onUpdate: function (self) {
                header.classList.toggle('scrolled', self.scroll() > 100);
            }
        });
    }

    // ═══════════════════════════════════════
    // PARALLAX EFFECTS
    // ═══════════════════════════════════════
    function initParallax() {
        document.querySelectorAll('[data-parallax]').forEach(function (el) {
            var speed = parseFloat(el.dataset.parallax) || 0.2;
            gsap.to(el, {
                y: function () { return -100 * speed; },
                ease: 'none',
                scrollTrigger: {
                    trigger: el, start: 'top bottom', end: 'bottom top',
                    scrub: 1
                }
            });
        });

        // Parallax dots
        document.querySelectorAll('.aura-dot').forEach(function (dot) {
            var speed = (Math.random() * 0.3 + 0.1) * (Math.random() > 0.5 ? 1 : -1);
            gsap.to(dot, {
                y: function () { return speed * 200; },
                ease: 'none',
                scrollTrigger: { trigger: dot.parentElement, start: 'top bottom', end: 'bottom top', scrub: 1 }
            });
        });
    }

    // ═══════════════════════════════════════
    // IMAGE REVEALS (clip-path)
    // ═══════════════════════════════════════
    function initImageReveals() {
        document.querySelectorAll('.aura-img-reveal').forEach(function (el) {
            ScrollTrigger.create({
                trigger: el, start: 'top 85%', once: true,
                onEnter: function () { el.classList.add('revealed'); }
            });
        });
    }

    // ═══════════════════════════════════════
    // CARD HOVER TILTS
    // ═══════════════════════════════════════
    function initCardHovers() {
        document.querySelectorAll('.aura-feature-card, .aura-product-card').forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                var rect = card.getBoundingClientRect();
                var x = (e.clientX - rect.left) / rect.width - 0.5;
                var y = (e.clientY - rect.top) / rect.height - 0.5;
                gsap.to(card, {
                    rotateX: y * -6, rotateY: x * 6,
                    duration: 0.5, ease: 'power2.out',
                    transformPerspective: 1200
                });
            });
            card.addEventListener('mouseleave', function () {
                gsap.to(card, { rotateX: 0, rotateY: 0, duration: 0.8, ease: 'power2.out' });
            });
        });
    }

    // ═══════════════════════════════════════
    // BOTTOM DOCK
    // ═══════════════════════════════════════
    function initDock() {
        var dock = document.querySelector('.aura-dock');
        if (!dock) return;

        ScrollTrigger.create({
            start: 'top -300',
            onUpdate: function (self) {
                dock.classList.toggle('visible', self.scroll() > 300);
            }
        });
    }

    // ═══════════════════════════════════════
    // INIT
    // ═══════════════════════════════════════
    window.addEventListener('load', function () {
        // Small delay then start intro
        setTimeout(initIntro, 100);
    });

})();
