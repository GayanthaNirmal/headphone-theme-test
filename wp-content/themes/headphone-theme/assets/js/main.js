/**
 * Aura Audio - Main JS (Ravi Klaassens Inspired)
 * Custom cursor, magnetic buttons, navigation, AJAX
 */
(function ($) {
    'use strict';

    // ═══════════════════════════════════════
    // CUSTOM CURSOR
    // ═══════════════════════════════════════
    var cursorDot, cursorRing, mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;

    function initCursor() {
        cursorDot = document.querySelector('.aura-cursor__dot');
        cursorRing = document.querySelector('.aura-cursor__ring');
        if (!cursorDot || !cursorRing) return;

        // Only on desktop
        if (window.innerWidth < 992 || 'ontouchstart' in window) {
            document.querySelector('.aura-cursor').style.display = 'none';
            cursorRing.style.display = 'none';
            document.body.style.cursor = 'auto';
            document.querySelectorAll('a, button').forEach(function (el) { el.style.cursor = 'pointer'; });
            return;
        }

        document.addEventListener('mousemove', function (e) {
            mouseX = e.clientX; mouseY = e.clientY;
            gsap.to(cursorDot, { x: mouseX, y: mouseY, duration: 0.1, ease: 'power2.out' });
        });

        // Smooth ring follow
        function updateRing() {
            ringX += (mouseX - ringX) * 0.12;
            ringY += (mouseY - ringY) * 0.12;
            cursorRing.style.left = ringX + 'px';
            cursorRing.style.top = ringY + 'px';
            requestAnimationFrame(updateRing);
        }
        updateRing();

        // Hover effects
        document.querySelectorAll('a, button, .aura-product-card, .aura-feature-card, input, textarea').forEach(function (el) {
            el.addEventListener('mouseenter', function () {
                document.querySelector('.aura-cursor').classList.add('aura-cursor--hover');
            });
            el.addEventListener('mouseleave', function () {
                document.querySelector('.aura-cursor').classList.remove('aura-cursor--hover');
                document.querySelector('.aura-cursor').classList.remove('aura-cursor--text');
            });
        });

        // Text cursor on headings
        document.querySelectorAll('h1, h2, h3, .aura-statement').forEach(function (el) {
            el.addEventListener('mouseenter', function () {
                document.querySelector('.aura-cursor').classList.add('aura-cursor--text');
            });
            el.addEventListener('mouseleave', function () {
                document.querySelector('.aura-cursor').classList.remove('aura-cursor--text');
            });
        });

        // Hide cursor when leaving window
        document.addEventListener('mouseleave', function () {
            gsap.to([cursorDot, cursorRing], { opacity: 0, duration: 0.3 });
        });
        document.addEventListener('mouseenter', function () {
            gsap.to([cursorDot, cursorRing], { opacity: 1, duration: 0.3 });
        });
    }

    // ═══════════════════════════════════════
    // MAGNETIC BUTTONS
    // ═══════════════════════════════════════
    function initMagneticButtons() {
        document.querySelectorAll('.aura-magnetic').forEach(function (btn) {
            btn.addEventListener('mousemove', function (e) {
                var rect = btn.getBoundingClientRect();
                var x = e.clientX - rect.left - rect.width / 2;
                var y = e.clientY - rect.top - rect.height / 2;
                gsap.to(btn, {
                    x: x * 0.3, y: y * 0.3,
                    duration: 0.4, ease: 'power2.out'
                });
                // Move inner content slightly more
                var inner = btn.querySelector('.aura-btn') || btn.firstElementChild;
                if (inner) {
                    gsap.to(inner, { x: x * 0.15, y: y * 0.15, duration: 0.4, ease: 'power2.out' });
                }
            });
            btn.addEventListener('mouseleave', function () {
                gsap.to(btn, { x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.5)' });
                var inner = btn.querySelector('.aura-btn') || btn.firstElementChild;
                if (inner) {
                    gsap.to(inner, { x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1, 0.5)' });
                }
            });
        });
    }

    // ═══════════════════════════════════════
    // MOBILE NAV
    // ═══════════════════════════════════════
    var menuToggle = document.getElementById('aura-menu-toggle');
    var mobileNav = document.getElementById('aura-mobile-nav');
    var mobileClose = document.getElementById('aura-mobile-close');
    var overlay = document.getElementById('aura-overlay');

    function openMobileNav() {
        mobileNav.classList.add('active');
        if (overlay) overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        if (menuToggle) menuToggle.setAttribute('aria-expanded', 'true');

        // Animate list items
        gsap.from('.aura-mobile-list li', {
            x: -40, opacity: 0, duration: 0.6, ease: 'power3.out',
            stagger: 0.06, delay: 0.3
        });
    }
    function closeMobileNav() {
        if (mobileNav) mobileNav.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
        if (menuToggle) menuToggle.setAttribute('aria-expanded', 'false');
    }

    if (menuToggle) menuToggle.addEventListener('click', openMobileNav);
    if (mobileClose) mobileClose.addEventListener('click', closeMobileNav);
    if (overlay) overlay.addEventListener('click', closeMobileNav);

    // ═══════════════════════════════════════
    // SEARCH OVERLAY
    // ═══════════════════════════════════════
    var searchToggle = document.getElementById('aura-search-toggle');
    var searchOverlay = document.getElementById('aura-search-overlay');
    var searchClose = document.getElementById('aura-search-close');

    if (searchToggle) {
        searchToggle.addEventListener('click', function () {
            searchOverlay.classList.add('active');
            setTimeout(function () { searchOverlay.querySelector('input').focus(); }, 300);
        });
    }
    if (searchClose) searchClose.addEventListener('click', function () { searchOverlay.classList.remove('active'); });

    // ═══════════════════════════════════════
    // BACK TO TOP
    // ═══════════════════════════════════════
    var backToTop = document.getElementById('aura-back-to-top');
    if (backToTop) {
        window.addEventListener('scroll', function () {
            backToTop.classList.toggle('visible', window.scrollY > 600);
        });
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ═══════════════════════════════════════
    // SMOOTH SCROLL
    // ═══════════════════════════════════════
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                gsap.to(window, {
                    scrollTo: { y: target, offsetY: 80 },
                    duration: 1.2, ease: 'power3.inOut'
                });
                closeMobileNav();
            }
        });
    });

    // ═══════════════════════════════════════
    // NEWSLETTER AJAX
    // ═══════════════════════════════════════
    var nlForm = document.getElementById('aura-newsletter-form');
    if (nlForm) {
        nlForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var email = nlForm.querySelector('input[name="email"]').value;
            var status = nlForm.querySelector('.aura-newsletter__status');

            $.ajax({
                url: auraAjax.ajaxUrl, type: 'POST',
                data: { action: 'aura_newsletter', nonce: auraAjax.nonce, email: email },
                success: function (res) {
                    status.textContent = res.data.message;
                    status.style.color = res.success ? 'var(--accent)' : '#ff4444';
                    if (res.success) nlForm.reset();
                }
            });
        });
    }

    // ═══════════════════════════════════════
    // QUICK VIEW
    // ═══════════════════════════════════════
    $(document).on('click', '.aura-quick-view-btn', function () {
        var productId = $(this).data('product-id');
        var modal = $('#aura-quick-view');
        var body = modal.find('.aura-modal__body');

        modal.addClass('active').attr('aria-hidden', 'false');
        body.html('<div class="aura-modal__loading">Loading...</div>');
        document.body.style.overflow = 'hidden';

        $.ajax({
            url: auraAjax.ajaxUrl, type: 'POST',
            data: { action: 'aura_quick_view', nonce: auraAjax.nonce, product_id: productId },
            success: function (res) {
                if (res.success) {
                    var d = res.data;
                    var html = '<div class="aura-qv">';
                    if (d.image) html += '<div class="aura-img-reveal"><img src="' + d.image + '" alt="' + d.name + '"></div>';
                    html += '<h3 style="font-family:var(--font-display);font-size:24px;margin:20px 0 8px;">' + d.name + '</h3>';
                    html += '<div style="font-family:var(--font-display);font-size:20px;color:var(--accent);margin-bottom:16px;">' + d.price_html + '</div>';
                    if (d.description) html += '<p style="color:var(--text-secondary);font-size:14px;line-height:1.7;margin-bottom:24px;">' + d.description + '</p>';
                    html += '<a href="' + d.permalink + '" class="aura-btn aura-btn--primary">View Details →</a>';
                    html += '</div>';
                    body.html(html);
                }
            }
        });
    });

    $(document).on('click', '.aura-modal__close, .aura-modal__backdrop', function () {
        $('.aura-modal').removeClass('active').attr('aria-hidden', 'true');
        document.body.style.overflow = '';
    });

    // ═══════════════════════════════════════
    // WISHLIST TOGGLE
    // ═══════════════════════════════════════
    $(document).on('click', '.aura-wishlist-btn', function () {
        var btn = $(this);
        $.ajax({
            url: auraAjax.ajaxUrl, type: 'POST',
            data: { action: 'aura_wishlist', nonce: auraAjax.nonce, product_id: btn.data('product-id') },
            success: function (res) {
                if (res.success) {
                    btn.toggleClass('active');
                    $('.aura-wishlist-count').text(res.data.count || '');
                }
            }
        });
    });

    // ═══════════════════════════════════════
    // AJAX ADD TO CART
    // ═══════════════════════════════════════
    $(document).on('click', '.aura-add-to-cart', function (e) {
        e.preventDefault();
        var btn = $(this);
        btn.text('Adding...').prop('disabled', true);

        $.ajax({
            url: auraAjax.ajaxUrl, type: 'POST',
            data: { action: 'aura_add_to_cart', nonce: auraAjax.nonce, product_id: btn.data('product-id'), quantity: 1 },
            success: function (res) {
                if (res.success) {
                    btn.text('Added ✓');
                    $('.aura-cart-count').text(res.data.count);
                    setTimeout(function () { btn.text('Add to Cart').prop('disabled', false); }, 2000);
                } else {
                    btn.text('Error');
                    setTimeout(function () { btn.text('Add to Cart').prop('disabled', false); }, 1500);
                }
            }
        });
    });

    // ═══════════════════════════════════════
    // ESCAPE KEY
    // ═══════════════════════════════════════
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMobileNav();
            if (searchOverlay) searchOverlay.classList.remove('active');
            $('.aura-modal').removeClass('active');
            document.body.style.overflow = '';
        }
    });

    // ═══════════════════════════════════════
    // DOCK SECTION TRACKING
    // ═══════════════════════════════════════
    function initDockTracking() {
        var dockItems = document.querySelectorAll('.aura-dock__item[data-section]');
        if (!dockItems.length) return;

        dockItems.forEach(function (item) {
            item.addEventListener('click', function (e) {
                e.preventDefault();
                var target = document.querySelector(item.dataset.section);
                if (target) {
                    gsap.to(window, { scrollTo: { y: target, offsetY: 60 }, duration: 1.2, ease: 'power3.inOut' });
                }
            });
        });

        // Update active state
        var sections = [];
        dockItems.forEach(function (item) {
            var sec = document.querySelector(item.dataset.section);
            if (sec) sections.push({ el: sec, item: item });
        });

        window.addEventListener('scroll', function () {
            var scrollY = window.scrollY + window.innerHeight / 2;
            sections.forEach(function (s) {
                var top = s.el.offsetTop;
                var bottom = top + s.el.offsetHeight;
                s.item.classList.toggle('active', scrollY >= top && scrollY < bottom);
            });
        });
    }

    // ═══════════════════════════════════════
    // INIT ON LOAD
    // ═══════════════════════════════════════
    document.addEventListener('DOMContentLoaded', function () {
        initCursor();
        initMagneticButtons();
        initDockTracking();
    });

})(jQuery);
