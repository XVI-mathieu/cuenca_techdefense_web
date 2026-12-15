<!-- Viewer 3D Aston Martin F1 — à placer dans v_entete_inc.php APRÈS le <body> -->
<!-- ou dans une vue permanente incluse juste après l'entête -->

<div id="viewer3d-container">
    <canvas id="viewer3d"></canvas>
    <div id="viewer3d-label">AMR23 · Aston Martin F1</div>
    <div id="viewer3d-loading">Chargement du modèle...</div>
</div>

<style>
#viewer3d-container {
    position: fixed;
    left: 0;
    top: 90px;      /* juste sous le header */
    bottom: 0;
    width: calc((100vw - 1050px) / 2);  /* largeur de la zone vide à gauche */
    min-width: 80px;
    z-index: 10;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}

#viewer3d {
    width: 100%;
    height: 100%;
    display: block;
    pointer-events: auto;
}

#viewer3d-label {
    position: absolute;
    bottom: 12px;
    left: 0;
    right: 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: rgba(225, 6, 0, 0.7);
    text-align: center;
    pointer-events: none;
}

#viewer3d-loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 0.7rem;
    color: rgba(192,192,192,0.5);
    text-transform: uppercase;
    letter-spacing: 1px;
    pointer-events: none;
    white-space: nowrap;
}
</style>

<!-- Three.js r128 depuis CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

<script>
(function() {

    const canvas  = document.getElementById('viewer3d');
    const loading = document.getElementById('viewer3d-loading');

    const container = document.getElementById('viewer3d-container');

    // ── Renderer ──────────────────────────────────────────
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.outputEncoding = THREE.sRGBEncoding;
    renderer.shadowMap.enabled = true;

    function getSize() {
        return {
            w: container.offsetWidth  || 200,
            h: container.offsetHeight || 400
        };
    }

    function resize() {
        const { w, h } = getSize();
        renderer.setSize(w, h);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }

    // ── Scène ─────────────────────────────────────────────
    const scene = new THREE.Scene();

    // ── Caméra — vue du dessus légèrement inclinée (roulis) ─
    const { w, h } = getSize();
    const camera = new THREE.PerspectiveCamera(45, w / h, 0.01, 100);
    camera.position.set(0, 3.5, 0.8);
    camera.lookAt(0, 0, 0);

    resize();
    window.addEventListener('resize', resize);

    // ── Lumières ──────────────────────────────────────────
    const ambient = new THREE.AmbientLight(0xffffff, 0.6);
    scene.add(ambient);

    const dirLight = new THREE.DirectionalLight(0xffffff, 1.2);
    dirLight.position.set(5, 10, 5);
    dirLight.castShadow = true;
    scene.add(dirLight);


    // ── Chargement GLB ────────────────────────────────────
    // Charge le GLTFLoader depuis un module ES via import dynamique
    // On utilise une version compatible r128 depuis jsDelivr
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js';
    script.onload = function() {

        const loader = new THREE.GLTFLoader();

        // ⚠️ Adapte ce chemin si besoin
        loader.load(
            'public/models/rafale.glb',

            function(gltf) {
                loading.style.display = 'none';

                const model = gltf.scene;

                // Centrer le modèle
                const box = new THREE.Box3().setFromObject(model);
                const center = box.getCenter(new THREE.Vector3());
                const size   = box.getSize(new THREE.Vector3());
                model.position.sub(center);

                // Ajuster la caméra à la taille du modèle
                const maxDim = Math.max(size.x, size.y, size.z);
                camera.position.set(0, maxDim * 1.8, maxDim * 0.4);
                camera.lookAt(0, 0, 0);

                scene.add(model);
            },

            function(xhr) {
                const pct = Math.round(xhr.loaded / xhr.total * 100);
                loading.textContent = 'Chargement ' + pct + '%';
            },

            function(err) {
                loading.textContent = 'Modèle introuvable';
                console.warn('GLB non trouvé :', err);
                // Fallback : afficher une voiture placeholder
                afficherPlaceholder();
            }
        );
    };
    document.head.appendChild(script);

    // ── Placeholder si pas de GLB ─────────────────────────
    function afficherPlaceholder() {
        // Carrosserie principale
        const bodyGeo  = new THREE.BoxGeometry(2, 0.25, 0.8);
        const bodyMat  = new THREE.MeshStandardMaterial({ color: 0x006341, roughness: 0.3, metalness: 0.7 });
        const body     = new THREE.Mesh(bodyGeo, bodyMat);
        scene.add(body);

        // Cockpit
        const cockpitGeo = new THREE.BoxGeometry(0.5, 0.2, 0.45);
        const cockpitMat = new THREE.MeshStandardMaterial({ color: 0x111111, roughness: 0.5 });
        const cockpit    = new THREE.Mesh(cockpitGeo, cockpitMat);
        cockpit.position.set(-0.1, 0.2, 0);
        scene.add(cockpit);

        // Aileron avant
        const frontWingGeo = new THREE.BoxGeometry(0.1, 0.04, 1.4);
        const wingMat      = new THREE.MeshStandardMaterial({ color: 0x006341, roughness: 0.4, metalness: 0.6 });
        const frontWing    = new THREE.Mesh(frontWingGeo, wingMat);
        frontWing.position.set(1.1, -0.05, 0);
        scene.add(frontWing);

        // Aileron arrière
        const rearWingGeo = new THREE.BoxGeometry(0.05, 0.35, 1.1);
        const rearWing    = new THREE.Mesh(rearWingGeo, wingMat);
        rearWing.position.set(-1.05, 0.15, 0);
        scene.add(rearWing);

        // Roues (4)
        const wheelGeo = new THREE.CylinderGeometry(0.18, 0.18, 0.15, 16);
        const wheelMat = new THREE.MeshStandardMaterial({ color: 0x222222, roughness: 0.9 });
        const wheelPositions = [
            [ 0.75, -0.15,  0.5],
            [ 0.75, -0.15, -0.5],
            [-0.65, -0.15,  0.5],
            [-0.65, -0.15, -0.5],
        ];
        wheelPositions.forEach(pos => {
            const w = new THREE.Mesh(wheelGeo, wheelMat);
            w.rotation.x = Math.PI / 2;
            w.position.set(...pos);
            scene.add(w);
        });

        loading.style.display = 'none';
    }

    // ── Animation : rotation roulis (axe Z) ───────────────
    let time = 0;
    function animate() {
        requestAnimationFrame(animate);
        time += 0.008; // vitesse de rotation
        const maxAngle = Math.PI / 2;
        const angle = Math.sin(time) * maxAngle;
        scene.rotation.z = angle; // roulis = rotation autour de l'axe Z
        renderer.render(scene, camera);
    }
    animate();

})();
</script>
