document.addEventListener("DOMContentLoaded", () => {
    const guideStage = document.getElementById("guideStage");
    const guideEyebrow = document.getElementById("guideEyebrow");
    const guideTitle = document.getElementById("guideTitle");
    const guideDescription = document.getElementById("guideDescription");
    const sections = Array.from(document.querySelectorAll(".story-section"));
    const navLinks = Array.from(document.querySelectorAll("[data-nav-link]"));
    const revealItems = Array.from(document.querySelectorAll(".reveal"));
    const tiltCards = Array.from(document.querySelectorAll(".tilt-card"));
    const particleCanvas = document.getElementById("sceneParticles");

    let activeSection = sections[0] || null;

    const guidePositions = {
        right: { desktop: 78, tablet: 68, mobile: 54, rotation: -1.5 },
        center: { desktop: 50, tablet: 50, mobile: 50, rotation: 0.5 },
        left: { desktop: 22, tablet: 34, mobile: 46, rotation: 1.6 },
    };

    const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

    const getGuideConfig = (align) => {
        const fallback = guidePositions.center;
        const config = guidePositions[align] || fallback;
        const width = window.innerWidth;

        if (width <= 640) {
            return { x: config.mobile, rotation: config.rotation * 0.4 };
        }

        if (width <= 960) {
            return { x: config.tablet, rotation: config.rotation * 0.7 };
        }

        return { x: config.desktop, rotation: config.rotation };
    };

    const syncNav = (sectionId) => {
        navLinks.forEach((link) => {
            const isActive = link.dataset.navLink === sectionId;
            link.classList.toggle("active", isActive);
        });
    };

    const getFocusedSection = () => {
        const focusLine = window.innerHeight * 0.34;
        let fallbackSection = sections[0] || null;
        let closestDistance = Number.POSITIVE_INFINITY;

        sections.forEach((section) => {
            const rect = section.getBoundingClientRect();
            const containsFocusLine = rect.top <= focusLine && rect.bottom >= focusLine;

            if (containsFocusLine) {
                fallbackSection = section;
                closestDistance = 0;
                return;
            }

            const distanceToFocus = Math.min(
                Math.abs(rect.top - focusLine),
                Math.abs(rect.bottom - focusLine)
            );

            if (distanceToFocus < closestDistance) {
                closestDistance = distanceToFocus;
                fallbackSection = section;
            }
        });

        return fallbackSection;
    };

    const updateGuideContent = (section) => {
        if (!section) {
            return;
        }

        const align = section.dataset.guideAlign || "center";
        const config = getGuideConfig(align);

        guideStage.dataset.align = align;
        guideStage.style.setProperty("--guide-x", `${config.x}%`);
        guideStage.style.setProperty("--guide-rotate", `${config.rotation}deg`);
        guideEyebrow.textContent = section.dataset.guideEyebrow || "Portfolio";
        guideTitle.textContent = section.dataset.guideTitle || "Showcase";
        guideDescription.textContent = section.dataset.guideDescription || "";

        syncNav(section.id);
    };

    const updateGuideMotion = () => {
        if (!activeSection) {
            return;
        }

        const rect = activeSection.getBoundingClientRect();
        const progress = clamp((window.innerHeight - rect.top) / (window.innerHeight + rect.height), 0, 1);
        const drift = (progress - 0.5) * 64;
        const scale = window.innerWidth <= 640 ? 0.72 : window.innerWidth <= 960 ? 0.86 : 1;

        guideStage.style.setProperty("--guide-y", `${drift}px`);
        guideStage.style.setProperty("--guide-scale", `${scale}`);
    };

    const syncActiveSection = () => {
        const focusedSection = getFocusedSection();

        if (!focusedSection || focusedSection === activeSection) {
            return;
        }

        activeSection = focusedSection;
        updateGuideContent(activeSection);
        updateGuideMotion();
    };

    // Reveal interface blocks once they enter the viewport for a staged storytelling feel.
    const revealObserver = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.16,
            rootMargin: "0px 0px -8% 0px",
        }
    );

    revealItems.forEach((item) => revealObserver.observe(item));

    navLinks.forEach((link) => {
        link.addEventListener("click", (event) => {
            const targetId = link.getAttribute("href");
            const target = targetId ? document.querySelector(targetId) : null;

            if (!target) {
                return;
            }

            event.preventDefault();
            target.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    });

    tiltCards.forEach((card) => {
        card.addEventListener("mousemove", (event) => {
            if (window.innerWidth <= 960) {
                return;
            }

            const rect = card.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width;
            const y = (event.clientY - rect.top) / rect.height;
            const rotateY = (x - 0.5) * 9;
            const rotateX = (0.5 - y) * 9;

            card.style.transform = `perspective(1200px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
        });

        card.addEventListener("mouseleave", () => {
            card.style.transform = "";
        });
    });

    const setCanvasSize = () => {
        if (!particleCanvas) {
            return;
        }

        particleCanvas.width = window.innerWidth * window.devicePixelRatio;
        particleCanvas.height = window.innerHeight * window.devicePixelRatio;
        particleCanvas.style.width = `${window.innerWidth}px`;
        particleCanvas.style.height = `${window.innerHeight}px`;
    };

    // Lightweight particle field for depth without pulling in a heavy scene library.
    const initParticles = () => {
        if (!particleCanvas) {
            return;
        }

        const context = particleCanvas.getContext("2d");
        const particleCount = Math.min(60, Math.round(window.innerWidth / 28));
        const particles = Array.from({ length: particleCount }, () => ({
            x: Math.random() * window.innerWidth,
            y: Math.random() * window.innerHeight,
            radius: Math.random() * 1.8 + 0.7,
            speedY: Math.random() * 0.24 + 0.06,
            speedX: (Math.random() - 0.5) * 0.18,
            alpha: Math.random() * 0.45 + 0.14,
        }));

        const render = () => {
            context.clearRect(0, 0, particleCanvas.width, particleCanvas.height);
            context.save();
            context.scale(window.devicePixelRatio, window.devicePixelRatio);

            particles.forEach((particle) => {
                particle.x += particle.speedX;
                particle.y += particle.speedY;

                if (particle.y > window.innerHeight + 20) {
                    particle.y = -20;
                    particle.x = Math.random() * window.innerWidth;
                }

                if (particle.x < -20) {
                    particle.x = window.innerWidth + 20;
                }

                if (particle.x > window.innerWidth + 20) {
                    particle.x = -20;
                }

                context.beginPath();
                context.fillStyle = `rgba(115, 243, 255, ${particle.alpha})`;
                context.shadowColor = "rgba(115, 243, 255, 0.55)";
                context.shadowBlur = 14;
                context.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
                context.fill();
            });

            context.restore();
            requestAnimationFrame(render);
        };

        render();
    };

    const handleResize = () => {
        setCanvasSize();
        syncActiveSection();
        updateGuideContent(activeSection);
        updateGuideMotion();
    };

    window.addEventListener(
        "scroll",
        () => {
            syncActiveSection();
            updateGuideMotion();
        },
        { passive: true }
    );
    window.addEventListener("resize", handleResize);
    window.addEventListener("orientationchange", handleResize);

    activeSection = getFocusedSection() || activeSection;
    updateGuideContent(activeSection);
    updateGuideMotion();
    setCanvasSize();
    initParticles();
});
