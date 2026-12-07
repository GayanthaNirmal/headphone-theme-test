/**
 * Aura Audio - Three.js Hero Scene
 * Procedural 3D Headphone with lighting, rotation, and floating animation
 */
(function () {
    'use strict';

    const canvas = document.getElementById('aura-hero-canvas');
    if (!canvas) return;

    // Check WebGL support
    try {
        const testCanvas = document.createElement('canvas');
        const gl = testCanvas.getContext('webgl') || testCanvas.getContext('experimental-webgl');
        if (!gl) throw new Error('No WebGL');
    } catch (e) {
        canvas.style.display = 'none';
        return;
    }

    let scene, camera, renderer, headphoneGroup, mouseX = 0, mouseY = 0;
    let animationId, clock;

    function init() {
        clock = new THREE.Clock();
        scene = new THREE.Scene();

        // Camera
        camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 0.1, 100);
        camera.position.set(0, 0, 5);

        // Renderer
        renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setClearColor(0x000000, 0);

        createHeadphone();
        createLights();
        createParticles();

        // Events
        window.addEventListener('resize', onResize);
        document.addEventListener('mousemove', onMouseMove);

        animate();
    }

    function createHeadphone() {
        headphoneGroup = new THREE.Group();

        const darkMetal = new THREE.MeshStandardMaterial({
            color: 0x1a1a1a, metalness: 0.9, roughness: 0.3
        });
        const glossyBlack = new THREE.MeshStandardMaterial({
            color: 0x0a0a0a, metalness: 0.8, roughness: 0.2
        });
        const accentMat = new THREE.MeshStandardMaterial({
            color: 0x00d4ff, metalness: 0.7, roughness: 0.2, emissive: 0x00d4ff, emissiveIntensity: 0.3
        });
        const cushionMat = new THREE.MeshStandardMaterial({
            color: 0x111111, metalness: 0.1, roughness: 0.8
        });

        // Headband - curved torus
        const headbandGeo = new THREE.TorusGeometry(1.2, 0.06, 16, 64, Math.PI);
        const headband = new THREE.Mesh(headbandGeo, darkMetal);
        headband.rotation.z = Math.PI;
        headband.position.y = 0.3;
        headphoneGroup.add(headband);

        // Headband padding
        const padGeo = new THREE.TorusGeometry(1.18, 0.04, 8, 64, Math.PI * 0.6);
        const pad = new THREE.Mesh(padGeo, cushionMat);
        pad.rotation.z = Math.PI;
        pad.position.y = 0.32;
        headphoneGroup.add(pad);

        // Accent ring on headband
        const accentRingGeo = new THREE.TorusGeometry(1.22, 0.015, 8, 64, Math.PI);
        const accentRing = new THREE.Mesh(accentRingGeo, accentMat);
        accentRing.rotation.z = Math.PI;
        accentRing.position.y = 0.3;
        headphoneGroup.add(accentRing);

        // Left ear cup
        createEarCup(-1.15, -0.85, headphoneGroup, darkMetal, glossyBlack, cushionMat, accentMat);
        // Right ear cup
        createEarCup(1.15, -0.85, headphoneGroup, darkMetal, glossyBlack, cushionMat, accentMat);

        // Arms connecting headband to cups
        const armGeo = new THREE.CylinderGeometry(0.04, 0.04, 0.7, 8);
        const leftArm = new THREE.Mesh(armGeo, darkMetal);
        leftArm.position.set(-1.15, -0.45, 0);
        headphoneGroup.add(leftArm);

        const rightArm = new THREE.Mesh(armGeo, darkMetal);
        rightArm.position.set(1.15, -0.45, 0);
        headphoneGroup.add(rightArm);

        headphoneGroup.position.set(1.5, 0, 0);
        headphoneGroup.rotation.y = -0.3;
        scene.add(headphoneGroup);
    }

    function createEarCup(x, y, group, darkMetal, glossyBlack, cushionMat, accentMat) {
        const cupGroup = new THREE.Group();

        // Outer shell
        const shellGeo = new THREE.CylinderGeometry(0.55, 0.55, 0.35, 32);
        const shell = new THREE.Mesh(shellGeo, darkMetal);
        shell.rotation.z = Math.PI / 2;
        cupGroup.add(shell);

        // Face plate
        const faceGeo = new THREE.CircleGeometry(0.54, 32);
        const face = new THREE.Mesh(faceGeo, glossyBlack);
        face.position.x = x > 0 ? 0.18 : -0.18;
        face.rotation.y = x > 0 ? -Math.PI / 2 : Math.PI / 2;
        cupGroup.add(face);

        // Accent ring around cup
        const ringGeo = new THREE.TorusGeometry(0.55, 0.015, 8, 32);
        const ring = new THREE.Mesh(ringGeo, accentMat);
        ring.rotation.y = Math.PI / 2;
        ring.position.x = x > 0 ? 0.17 : -0.17;
        cupGroup.add(ring);

        // Cushion (ear pad)
        const cushionGeo = new THREE.TorusGeometry(0.4, 0.12, 16, 32);
        const cushion = new THREE.Mesh(cushionGeo, cushionMat);
        cushion.rotation.y = Math.PI / 2;
        cushion.position.x = x > 0 ? -0.16 : 0.16;
        cupGroup.add(cushion);

        // Center logo dot
        const dotGeo = new THREE.CircleGeometry(0.08, 16);
        const dot = new THREE.Mesh(dotGeo, accentMat);
        dot.position.x = x > 0 ? 0.185 : -0.185;
        dot.rotation.y = x > 0 ? -Math.PI / 2 : Math.PI / 2;
        cupGroup.add(dot);

        cupGroup.position.set(x, y, 0);
        group.add(cupGroup);
    }

    function createLights() {
        // Ambient
        const ambient = new THREE.AmbientLight(0xffffff, 0.3);
        scene.add(ambient);

        // Key light
        const key = new THREE.DirectionalLight(0xffffff, 0.8);
        key.position.set(5, 5, 5);
        scene.add(key);

        // Fill light (cyan accent)
        const fill = new THREE.PointLight(0x00d4ff, 1.5, 10);
        fill.position.set(-3, 2, 3);
        scene.add(fill);

        // Rim light (purple accent)
        const rim = new THREE.PointLight(0x7b2ff7, 1.2, 10);
        rim.position.set(3, -2, -3);
        scene.add(rim);

        // Top light
        const top = new THREE.PointLight(0xffffff, 0.5, 8);
        top.position.set(0, 5, 0);
        scene.add(top);
    }

    function createParticles() {
        const particleCount = 200;
        const positions = new Float32Array(particleCount * 3);

        for (let i = 0; i < particleCount * 3; i += 3) {
            positions[i] = (Math.random() - 0.5) * 20;
            positions[i + 1] = (Math.random() - 0.5) * 20;
            positions[i + 2] = (Math.random() - 0.5) * 20;
        }

        const geo = new THREE.BufferGeometry();
        geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));

        const mat = new THREE.PointsMaterial({
            size: 0.02, color: 0x00d4ff, transparent: true, opacity: 0.5
        });

        const particles = new THREE.Points(geo, mat);
        scene.add(particles);
    }

    function onResize() {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    }

    function onMouseMove(e) {
        mouseX = (e.clientX / window.innerWidth - 0.5) * 2;
        mouseY = (e.clientY / window.innerHeight - 0.5) * 2;
    }

    function animate() {
        animationId = requestAnimationFrame(animate);
        const t = clock.getElapsedTime();

        if (headphoneGroup) {
            // Slow auto-rotation
            headphoneGroup.rotation.y = -0.3 + Math.sin(t * 0.3) * 0.15;

            // Floating
            headphoneGroup.position.y = Math.sin(t * 0.8) * 0.15;

            // Mouse parallax
            headphoneGroup.rotation.x += (mouseY * 0.1 - headphoneGroup.rotation.x) * 0.05;
            headphoneGroup.rotation.y += (mouseX * 0.15 - headphoneGroup.rotation.y - (-0.3)) * 0.03;
        }

        renderer.render(scene, camera);
    }

    // Initialize when DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Cleanup on page unload
    window.addEventListener('beforeunload', function () {
        cancelAnimationFrame(animationId);
        renderer.dispose();
    });
})();
