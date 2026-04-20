<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstroForge 2.0</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <style>
        #space-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <canvas id="space-bg"></canvas>
    
    <script>
        // Three.js Space Background
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ canvas: document.querySelector('#space-bg'), alpha: true, antialias: true });
        
        renderer.setPixelRatio(window.devicePixelRatio);
        renderer.setSize(window.innerWidth, window.innerHeight);
        camera.position.z = 30;

        // Add stars
        const geometry = new THREE.BufferGeometry();
        const particles = 2000;
        const posArray = new Float32Array(particles * 3);

        for(let i = 0; i < particles * 3; i++) {
            posArray[i] = (Math.random() - 0.5) * 100;
        }

        geometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
        const material = new THREE.PointsMaterial({
            size: 0.05,
            color: 0xffffff,
            transparent: true,
            opacity: 0.8
        });

        const starMesh = new THREE.Points(geometry, material);
        scene.add(starMesh);

        // Add lights for real asteroid shading
        const ambientLight = new THREE.AmbientLight(0x202020); 
        scene.add(ambientLight);
        
        const directionalLight = new THREE.DirectionalLight(0xffffff, 1.5);
        directionalLight.position.set(5, 3, 5);
        scene.add(directionalLight);

        // Add "real" 3D asteroids (low poly dodecahedrons)
        const astCount = 50;
        const astGeo = new THREE.DodecahedronGeometry(0.3, 0); 
        
        // Realistic rocky material instead of purple wireframe
        const astMat = new THREE.MeshStandardMaterial({ 
            color: 0x6e6a62, // stony brownish-gray
            roughness: 0.9,  // rough, non-shiny surface
            metalness: 0.2   // slightly metallic for some minerals
        });
        
        const asteroids = new THREE.InstancedMesh(astGeo, astMat, astCount);

        const dummy = new THREE.Object3D();
        for(let i=0; i < astCount; i++) {
            dummy.position.set((Math.random() - 0.5) * 80, (Math.random() - 0.5) * 80, (Math.random() - 0.5) * 80);
            dummy.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, Math.random() * Math.PI);
            
            // Random scaling to make them jagged and irregular
            const s = Math.random() * 0.5 + 0.5;
            dummy.scale.set(s, s * (Math.random()*0.4 + 0.8), s * (Math.random()*0.4 + 0.8));
            
            dummy.updateMatrix();
            asteroids.setMatrixAt(i, dummy.matrix);
        }
        scene.add(asteroids);

        let mouseX = 0;
        let mouseY = 0;
        
        document.addEventListener('mousemove', (event) => {
            mouseX = (event.clientX / window.innerWidth) - 0.5;
            mouseY = (event.clientY / window.innerHeight) - 0.5;
        });

        function animate() {
            requestAnimationFrame(animate);
            starMesh.rotation.y += 0.001;
            starMesh.rotation.x += 0.0005;
            asteroids.rotation.y += 0.002;
            asteroids.rotation.x -= 0.001;

            camera.position.x += (mouseX * 5 - camera.position.x) * 0.05;
            camera.position.y += (-mouseY * 5 - camera.position.y) * 0.05;
            camera.lookAt(scene.position);

            renderer.render(scene, camera);
        }
        animate();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    </script>
    
    <nav class="navbar glass">
        <div class="logo">
            <i class="fa-solid fa-meteor"></i> AstroForge 2.0
        </div>
        <ul class="nav-links">
            <li><a href="index.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li><a href="catalog.php"><i class="fa-solid fa-table"></i> Catalog</a></li>
            <li><a href="feasibility.php"><i class="fa-solid fa-ranking-star"></i> ROI Rankings</a></li>
            <li><a href="resource_map.php"><i class="fa-solid fa-gem"></i> Resource Map</a></li>
        </ul>
    </nav>
    <div class="container">
