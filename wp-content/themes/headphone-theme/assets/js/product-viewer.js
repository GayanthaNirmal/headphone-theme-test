/**
 * Aura Audio - Product Viewer
 * 360° product viewer for single product page with drag rotation
 */
(function () {
    'use strict';

    var container = document.getElementById('aura-product-viewer');
    if (!container) return;

    var scene, camera, renderer, model, controls;
    var isMouseDown = false, prevX = 0, rotY = 0;

    function init() {
        scene = new THREE.Scene();
        camera = new THREE.PerspectiveCamera(40, container.offsetWidth / container.offsetHeight, 0.1, 50);
        camera.position.set(0, 0, 4);

        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
        renderer.setSize(container.offsetWidth, container.offsetHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setClearColor(0x000000, 0);
        container.appendChild(renderer.domElement);

        // Lights
        scene.add(new THREE.AmbientLight(0xffffff, 0.4));
        var key = new THREE.DirectionalLight(0xffffff, 0.8);
        key.position.set(3, 3, 3);
        scene.add(key);
        var accent = new THREE.PointLight(0x00d4ff, 1, 10);
        accent.position.set(-2, 1, 2);
        scene.add(accent);
        var rim = new THREE.PointLight(0x7b2ff7, 0.8, 10);
        rim.position.set(2, -1, -2);
        scene.add(rim);

        createProductModel();

        // Drag controls
        renderer.domElement.addEventListener('mousedown', function (e) { isMouseDown = true; prevX = e.clientX; });
        renderer.domElement.addEventListener('mousemove', function (e) {
            if (!isMouseDown) return;
            var dx = e.clientX - prevX;
            rotY += dx * 0.01;
            prevX = e.clientX;
        });
        renderer.domElement.addEventListener('mouseup', function () { isMouseDown = false; });

        // Touch
        renderer.domElement.addEventListener('touchstart', function (e) { prevX = e.touches[0].clientX; });
        renderer.domElement.addEventListener('touchmove', function (e) {
            var dx = e.touches[0].clientX - prevX;
            rotY += dx * 0.01;
            prevX = e.touches[0].clientX;
        });

        window.addEventListener('resize', function () {
            camera.aspect = container.offsetWidth / container.offsetHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.offsetWidth, container.offsetHeight);
        });

        animate();
    }

    function createProductModel() {
        model = new THREE.Group();
        var mat = new THREE.MeshStandardMaterial({ color: 0x1a1a1a, metalness: 0.9, roughness: 0.3 });
        var accentMat = new THREE.MeshStandardMaterial({ color: 0x00d4ff, metalness: 0.7, roughness: 0.2, emissive: 0x00d4ff, emissiveIntensity: 0.2 });
        var cushion = new THREE.MeshStandardMaterial({ color: 0x111111, metalness: 0.1, roughness: 0.8 });

        // Headband
        var hb = new THREE.Mesh(new THREE.TorusGeometry(1, 0.05, 16, 64, Math.PI), mat);
        hb.rotation.z = Math.PI; hb.position.y = 0.2;
        model.add(hb);

        // Cups
        [-1, 1].forEach(function (side) {
            var cup = new THREE.Mesh(new THREE.CylinderGeometry(0.45, 0.45, 0.3, 32), mat);
            cup.rotation.z = Math.PI / 2;
            cup.position.set(side * 0.95, -0.7, 0);
            model.add(cup);

            var ring = new THREE.Mesh(new THREE.TorusGeometry(0.45, 0.012, 8, 32), accentMat);
            ring.rotation.y = Math.PI / 2;
            ring.position.set(side * (0.95 + side * 0.15), -0.7, 0);
            model.add(ring);

            var pad = new THREE.Mesh(new THREE.TorusGeometry(0.33, 0.1, 16, 32), cushion);
            pad.rotation.y = Math.PI / 2;
            pad.position.set(side * (0.95 - side * 0.14), -0.7, 0);
            model.add(pad);

            var arm = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 0.55, 8), mat);
            arm.position.set(side * 0.95, -0.38, 0);
            model.add(arm);
        });

        scene.add(model);
    }

    function animate() {
        requestAnimationFrame(animate);
        if (model) {
            if (!isMouseDown) rotY += 0.003;
            model.rotation.y = rotY;
        }
        renderer.render(scene, camera);
    }

    // Color switching
    document.querySelectorAll('[data-product-color]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var color = new THREE.Color(btn.dataset.productColor);
            model.traverse(function (child) {
                if (child.isMesh && child.material.metalness > 0.5 && !child.material.emissive) {
                    child.material.color.copy(color);
                }
            });
        });
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
