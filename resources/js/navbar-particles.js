
document.addEventListener('DOMContentLoaded', () => {

    const canvas = document.querySelector('.navbar-particles');

    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const navbar = canvas.closest('.custom-header');

    if (!ctx || !navbar) return;

    // =================================
    // SETTINGS
    // =================================

    const PARTICLE_COUNT = 55;

    // Distance for particle-to-particle lines
    const PARTICLE_DISTANCE = 125;

    // Distance for mouse-to-particle lines
    const MOUSE_DISTANCE = 150;

    let width = 0;
    let height = 0;

    let particles = [];

    const mouse = {
        x: null,
        y: null,
        active: false
    };

    // =================================
    // CREATE PARTICLES
    // =================================

    function createParticles() {

        particles = [];

        for (let i = 0; i < PARTICLE_COUNT; i++) {

            particles.push({

                x: Math.random() * width,
                y: Math.random() * height,

                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,

                radius: Math.random() * 1.5 + 1

            });

        }
    }

    // =================================
    // RESIZE CANVAS
    // =================================

    function resizeCanvas() {

        const rect = navbar.getBoundingClientRect();

        const dpr = Math.min(
            window.devicePixelRatio || 1,
            2
        );

        width = rect.width;
        height = rect.height;

        canvas.width = width * dpr;
        canvas.height = height * dpr;

        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        createParticles();
    }

    // =================================
    // MOUSE TRACKING
    // =================================

    navbar.addEventListener('pointermove', (event) => {

        const rect = canvas.getBoundingClientRect();

        mouse.x = event.clientX - rect.left;
        mouse.y = event.clientY - rect.top;

        mouse.active = true;

    });

    navbar.addEventListener('pointerleave', () => {

        mouse.x = null;
        mouse.y = null;

        mouse.active = false;

    });

    // =================================
    // MOVE PARTICLES
    // =================================

    function moveParticles() {

        particles.forEach(particle => {

            // Move naturally
            particle.x += particle.vx;
            particle.y += particle.vy;

            // Bounce horizontally
            if (particle.x <= 0 || particle.x >= width) {

                particle.vx *= -1;

            }

            // Bounce vertically
            if (particle.y <= 0 || particle.y >= height) {

                particle.vy *= -1;

            }

        });

    }

    // =================================
    // DRAW PARTICLE CIRCLES
    // =================================

    function drawParticles() {

        particles.forEach(particle => {

            ctx.beginPath();

            ctx.arc(
                particle.x,
                particle.y,
                particle.radius,
                0,
                Math.PI * 2
            );

            ctx.fillStyle = '#ffffff';

            ctx.shadowBlur = 5;
            ctx.shadowColor = '#8fdfff';

            ctx.fill();

            ctx.shadowBlur = 0;

        });

    }

    // =================================
    // CONNECT PARTICLES TO EACH OTHER
    // =================================

    function connectParticles() {

        for (let i = 0; i < particles.length; i++) {

            for (let j = i + 1; j < particles.length; j++) {

                const p1 = particles[i];
                const p2 = particles[j];

                const dx = p1.x - p2.x;
                const dy = p1.y - p2.y;

                const distance = Math.sqrt(
                    dx * dx + dy * dy
                );

                if (distance < PARTICLE_DISTANCE) {

                    const opacity =
                        (1 - distance / PARTICLE_DISTANCE) * 0.45;

                    ctx.beginPath();

                    ctx.moveTo(p1.x, p1.y);
                    ctx.lineTo(p2.x, p2.y);

                    ctx.strokeStyle =
                        `rgba(190, 225, 255, ${opacity})`;

                    ctx.lineWidth = 0.7;

                    ctx.stroke();

                }

            }

        }

    }

    // =================================
    // CONNECT MOUSE TO NEARBY PARTICLES
    // =================================

    function connectMouse() {

        if (!mouse.active) return;

        particles.forEach(particle => {

            const dx = mouse.x - particle.x;
            const dy = mouse.y - particle.y;

            const distance = Math.sqrt(
                dx * dx + dy * dy
            );

            if (distance < MOUSE_DISTANCE) {

                const opacity =
                    (1 - distance / MOUSE_DISTANCE) * 0.8;

                ctx.beginPath();

                ctx.moveTo(mouse.x, mouse.y);

                ctx.lineTo(
                    particle.x,
                    particle.y
                );

                ctx.strokeStyle =
                    `rgba(255, 255, 255, ${opacity})`;

                ctx.lineWidth = 1;

                ctx.stroke();

            }

        });

    }

    // =================================
    // ANIMATION
    // =================================

    function animate() {

        ctx.clearRect(0, 0, width, height);

        moveParticles();

        // Normal network
        connectParticles();

        // Interactive mouse network
        connectMouse();

        // Draw circles above lines
        drawParticles();

        requestAnimationFrame(animate);

    }

    // =================================
    // START
    // =================================

    resizeCanvas();

    const observer = new ResizeObserver(() => {
        resizeCanvas();
    });

    observer.observe(navbar);

    animate();

});
