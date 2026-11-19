<!DOCTYPE html>
<html lang="fr">
<head>
    <title>TechDefense — Votre boutique en ligne</title>
    <meta http-equiv="Content-Language" content="fr">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="<?php echo Chemins::STYLES . 'style.css'; ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo Chemins::STYLES . 'styleform.css'; ?>" rel="stylesheet" type="text/css">
    <!-- JavaScript : contrôles de saisie des formulaires et Ajax (autocomplétion, vérification d'e-mail) -->
    <script src="<?php echo Chemins::JS . 'validation.js'; ?>" defer></script>
    <script src="<?php echo Chemins::JS . 'ajax.js'; ?>" defer></script>
</head>
<body>

<!-- ══ Viewer 3D Rafale ══════════════════════════════════════════ -->
<div id="viewer3d-container">
    <canvas id="viewer3d"></canvas>
</div>

<style>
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
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
(function() {
    const canvas    = document.getElementById('viewer3d');
    const loading   = document.getElementById('viewer3d-loading');
    const container = document.getElementById('viewer3d-container');

    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.outputEncoding = THREE.sRGBEncoding;
    renderer.shadowMap.enabled = true;

    function getSize() {
        return { w: container.offsetWidth || 200, h: container.offsetHeight || 400 };
    }

    const { w, h } = getSize();
    const camera = new THREE.PerspectiveCamera(45, w / h, 0.01, 100);
    camera.position.set(0, 3.5, 0.8);
    camera.lookAt(0, 0, 0);

    function resize() {
        const { w, h } = getSize();
        renderer.setSize(w, h);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }
    resize();
    window.addEventListener('resize', resize);

    const scene = new THREE.Scene();
    scene.add(new THREE.AmbientLight(0xffffff, 0.6));
    const dirLight = new THREE.DirectionalLight(0xffffff, 1.2);
    dirLight.position.set(5, 10, 5);
    dirLight.castShadow = true;
    scene.add(dirLight);

    const loaderScript = document.createElement('script');
    loaderScript.src = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js';
    loaderScript.onload = function () {
        const loader = new THREE.GLTFLoader();
        loader.load(
            'public/models/radar.glb',
            function (gltf) {
                loading.style.display = 'none';
                const model = gltf.scene;
                const box    = new THREE.Box3().setFromObject(model);
                const center = box.getCenter(new THREE.Vector3());
                const size   = box.getSize(new THREE.Vector3());
                model.position.sub(center);
                const maxDim = Math.max(size.x, size.y, size.z);
                // Caméra très proche + FOV large pour que le radar soit aussi visible que le Rafale
                camera.fov = 75;
                camera.updateProjectionMatrix();
                camera.position.set(maxDim * 0.6, maxDim * 0.6, maxDim * 0.6);
                camera.lookAt(0, 0, 0);
                scene.add(model);
            },
            function (xhr) {
                if (xhr.total) {
                    loading.textContent = 'Chargement ' + Math.round(xhr.loaded / xhr.total * 100) + '%';
                }
            },
            function (err) {
                loading.textContent = 'Modèle introuvable';
                console.warn('GLB non trouvé :', err);
                afficherPlaceholder();
            }
        );
    };
    document.head.appendChild(loaderScript);

    function afficherPlaceholder() {
        const matBleu = new THREE.MeshStandardMaterial({ color: 0x4a7bb5, roughness: 0.3, metalness: 0.7 });
        const matDark = new THREE.MeshStandardMaterial({ color: 0x111111, roughness: 0.5 });

        const fuselage = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.12, 2.2, 12), matBleu);
        fuselage.rotation.z = Math.PI / 2;
        scene.add(fuselage);

        const nose = new THREE.Mesh(new THREE.ConeGeometry(0.07, 0.5, 8), matBleu);
        nose.rotation.z = -Math.PI / 2;
        nose.position.set(1.35, 0, 0);
        scene.add(nose);

        const wingShape = new THREE.Shape();
        wingShape.moveTo(0, 0); wingShape.lineTo(-0.7, -0.6);
        wingShape.lineTo(-1.0, -0.6); wingShape.lineTo(-0.3, 0);
        wingShape.closePath();
        const wingGeo = new THREE.ShapeGeometry(wingShape);

        const wingL = new THREE.Mesh(wingGeo, matBleu);
        wingL.rotation.x = -Math.PI / 2; wingL.position.set(0.1, 0, 0);
        scene.add(wingL);

        const wingR = new THREE.Mesh(wingGeo, matBleu);
        wingR.rotation.x = Math.PI / 2; wingR.position.set(0.1, 0, 0);
        scene.add(wingR);

        const fin = new THREE.Mesh(new THREE.BoxGeometry(0.5, 0.35, 0.04), matBleu);
        fin.position.set(-0.7, 0.15, 0);
        scene.add(fin);

        [0.25, -0.25].forEach(z => {
            const c = new THREE.Mesh(new THREE.BoxGeometry(0.3, 0.04, 0.22), matBleu);
            c.position.set(0.6, 0, z);
            scene.add(c);
        });

        const cockpit = new THREE.Mesh(new THREE.SphereGeometry(0.1, 8, 6, 0, Math.PI * 2, 0, Math.PI / 2), matDark);
        cockpit.position.set(0.55, 0.1, 0);
        scene.add(cockpit);

        loading.style.display = 'none';
    }

    /* roulis (Z) + lacet (Y) décalé → diagonale naturelle */
    let time = 0;
    function animate() {
        requestAnimationFrame(animate);
        time += 0.006;
        scene.rotation.y = time * 0.4;
        scene.rotation.x = Math.sin(time * 0.3) * (Math.PI / 16);
        renderer.render(scene, camera);
    }
    animate();
})();
</script>
<!-- ══ fin Viewer 3D ═════════════════════════════════════════════ -->

    <header>
        <div class="header-inner">
            <a href="index.php">
                <img src="<?php echo Chemins::IMAGES . 'logo.png'; ?>" alt="TechDefense"
                     title="Accueil" onerror="this.style.display='none'"/>
            </a>
            <h1>
                🛡️ TechDefense
                <span>Boutique en ligne · France</span>
            </h1>
            <button class="burger-btn" id="burgerBtn" aria-label="Menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <nav id="menu_haut">
                <ul>
                    <li><a href="index.php">🏠 Accueil</a></li>
                    <li><a href="index.php?controleur=Panier&action=afficher">🛒 Panier
                        <?php if (VariablesGlobales::$nbArticlesPanier > 0) : ?>
                            <span class="pastille-panier"><?php echo VariablesGlobales::$nbArticlesPanier; ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li><a href="index.php?controleur=Contact&action=afficherContact">✉️ Contact</a></li>
                    <li><a href="index.php?controleur=Admin&action=afficherIndexAdmin"><?php echo VariablesGlobales::$loginAdmin === '' ? '🔑 Se connecter' : '⚙️ Administration'; ?></a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="contenu-principal">

<script>
(function() {
    var btn = document.getElementById('burgerBtn');
    var nav = document.getElementById('menu_haut');
    if (!btn || !nav) return;
    btn.addEventListener('click', function() {
        var ouvert = nav.classList.toggle('ouvert');
        btn.classList.toggle('ouvert', ouvert);
        btn.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
    });
    // Fermer en cliquant ailleurs
    document.addEventListener('click', function(e) {
        if (!btn.contains(e.target) && !nav.contains(e.target)) {
            nav.classList.remove('ouvert');
            btn.classList.remove('ouvert');
            btn.setAttribute('aria-expanded', 'false');
        }
    });
    // Fermer après clic sur un lien
    nav.querySelectorAll('a').forEach(function(a) {
        a.addEventListener('click', function() {
            nav.classList.remove('ouvert');
            btn.classList.remove('ouvert');
            btn.setAttribute('aria-expanded', 'false');
        });
    });
})();
</script>
