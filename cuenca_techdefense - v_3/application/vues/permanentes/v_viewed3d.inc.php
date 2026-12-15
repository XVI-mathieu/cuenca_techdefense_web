<!-- Viewer 3D — Rafale (gauche) + Haas F1 (droite) -->

<!-- ═══ VIEWER GAUCHE : Mirage ═══ -->
<div id="viewer3d-container">
    <canvas id="viewer3d"></canvas>
    <div id="viewer3d-loading">Chargement du modèle...</div>
</div>

<!-- ═══ VIEWER DROITE : rafale ═══ -->
<div id="viewer3d-container-right">
    <canvas id="viewer3d-right"></canvas>
    <div id="viewer3d-loading-right">Chargement du modèle...</div>
</div>

<style>
/* ── Viewer GAUCHE ───────────────────────────────────── */
#viewer3d-container {
    position: fixed;
    left: 0;
    top: 90px;
    bottom: 0;
    width: calc((100vw - 1050px) / 2);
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

/* ── Viewer DROITE ───────────────────────────────────── */
#viewer3d-container-right {
    position: fixed;
    right: 0;
    top: 90px;
    bottom: 0;
    width: calc((100vw - 1050px) / 2);
    min-width: 80px;
    z-index: 10;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}

#viewer3d-right {
    width: 100%;
    height: 100%;
    display: block;
    pointer-events: auto;
}

#viewer3d-label-right {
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

#viewer3d-loading-right {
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
// ════════════════════════════════════════════════════════
//  Fonction générique : crée un viewer 3D dans un container
// ════════════════════════════════════════════════════════
function creerViewer(opts) {
    // opts = { canvasId, loadingId, containerId, modelPath, rotDir, camSide }
    // rotDir  : +1 gauche→droite, -1 droite→gauche
    // camSide : 'left' | 'right'

    const canvas    = document.getElementById(opts.canvasId);
    const loading   = document.getElementById(opts.loadingId);
    const container = document.getElementById(opts.containerId);

    // ── Renderer ─────────────────────────────────────────
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.outputEncoding = THREE.sRGBEncoding;
    renderer.shadowMap.enabled = false;

    function getSize() {
        return {
            w: container.offsetWidth  || 200,
            h: container.offsetHeight || 400
        };
    }

    // ── Scène ────────────────────────────────────────────
    const scene  = new THREE.Scene();
    const { w, h } = getSize();
    const camera = new THREE.PerspectiveCamera(45, w / h, 0.01, 100);

    // Position caméra selon côté
    if (opts.camSide === 'right') {
        camera.position.set(-1.5, 2.5, 2.0); // vue 3/4 diagonale miroir
    } else {
        camera.position.set(1.5, 2.5, 2.0);
    }
    camera.lookAt(0, 0, 0);

    function resize() {
        const { w, h } = getSize();
        renderer.setSize(w, h);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }
    resize();
    window.addEventListener('resize', resize);

    // ── Lumières ─────────────────────────────────────────
    scene.add(new THREE.AmbientLight(0xffffff, 0.6));
    const dirLight = new THREE.DirectionalLight(0xffffff, 1.2);
    dirLight.position.set(5, 10, 5);
    scene.add(dirLight);

    // ── Chargement GLB ───────────────────────────────────
    const loader = new THREE.GLTFLoader();
    loader.load(
        opts.modelPath,

        function(gltf) {
            loading.style.display = 'none';
            const model = gltf.scene;

            // Forcer animations à t=0 (verrière fermée, etc.)
            if (gltf.animations && gltf.animations.length > 0) {
                const mixer = new THREE.AnimationMixer(model);
                gltf.animations.forEach(clip => {
                    const action = mixer.clipAction(clip);
                    action.play();
                    mixer.setTime(0);
                    action.stop();
                });
            }

            // Désactiver les ombres sur les meshes
            model.traverse(child => {
                if (child.isMesh) {
                    child.castShadow    = false;
                    child.receiveShadow = false;
                }
            });

            // Centrer le modèle
            const box    = new THREE.Box3().setFromObject(model);
            const center = box.getCenter(new THREE.Vector3());
            const size   = box.getSize(new THREE.Vector3());
            model.position.sub(center);

            // Ajuster la caméra — distance = maxDim * factor
            const maxDim = Math.max(size.x, size.y, size.z);
            const factor = opts.camFactor !== undefined ? opts.camFactor : 1.5;
            const dist   = maxDim * factor;
            if (opts.camSide === 'right') {
                camera.position.set(-dist, dist * 0.8, dist);
            } else {
                camera.position.set(dist, dist * 0.8, dist);
            }
            // FOV personnalisable : plus grand = modèle plus gros à l'écran
            camera.fov = opts.fov || 45;
            camera.updateProjectionMatrix();
            camera.lookAt(0, 0, 0);

            scene.add(model);
        },

        function(xhr) {
            const pct = Math.round(xhr.loaded / xhr.total * 100);
            loading.textContent = 'Chargement ' + pct + '%';
        },

        function(err) {
            loading.textContent = 'Modèle introuvable';
            console.warn('GLB non trouvé :', opts.modelPath, err);
        }
    );

    // ── Animation ────────────────────────────────────────
    let time = 0;
    const dir = opts.rotDir || 1;
    function animate() {
        requestAnimationFrame(animate);
        time += 0.008;
        scene.rotation.y = dir * time * 0.6;
        scene.rotation.z = Math.sin(time * 0.7) * (Math.PI / 6);
        scene.rotation.x = Math.sin(time * 0.4) * (Math.PI / 12);
        renderer.render(scene, camera);
    }
    animate();
}

// ── Attendre que GLTFLoader soit dispo ───────────────────
const gltfScript = document.createElement('script');
gltfScript.src = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js';
gltfScript.onload = function() {

    // Viewer GAUCHE — Mirage
    creerViewer({
        canvasId    : 'viewer3d',
        loadingId   : 'viewer3d-loading',
        containerId : 'viewer3d-container',
        modelPath   : 'public/models/mirage.glb',
        rotDir      : 1,
        camSide     : 'left',
        camFactor   : 0.75,   // caméra très proche
        fov         : 80      // grand angle = modèle qui remplit l'écran
    });

    // Viewer DROITE — rafale
    creerViewer({
        canvasId    : 'viewer3d-right',
        loadingId   : 'viewer3d-loading-right',
        containerId : 'viewer3d-container-right',
        modelPath   : 'public/models/rafale.glb',
        rotDir      : -1,
        camSide     : 'right',
        camFactor   : 1.5,
        fov         : 45
    });

};
document.head.appendChild(gltfScript);
</script>
