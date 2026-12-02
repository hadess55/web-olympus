import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const isFinePointer = window.matchMedia("(pointer: fine)").matches;

    // 1. Top Scroll Progress Indicator
    const progressBar = document.getElementById("scroll-progress");
    if (progressBar) {
        let scrollTicking = false;
        const updateScrollProgress = () => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = docHeight > 0 ? Math.min(Math.max(window.scrollY / docHeight, 0), 1) : 0;
            progressBar.style.transform = `scaleX(${ratio})`;
            scrollTicking = false;
        };
        updateScrollProgress();
        window.addEventListener("scroll", () => {
            if (!scrollTicking) {
                window.requestAnimationFrame(updateScrollProgress);
                scrollTicking = true;
            }
        }, { passive: true });
    }

    if (prefersReducedMotion) {
        document.querySelectorAll("[data-reveal]").forEach((el) => el.classList.add("is-revealed"));
        return;
    }

    // 2. Staggered Scroll-Reveal Choreography
    document.querySelectorAll("[data-stagger]").forEach((group) => {
        const step = Number.parseInt(group.dataset.stagger || "85", 10);
        group.querySelectorAll(":scope > [data-reveal], [data-stagger-item]").forEach((item, index) => {
            if (!item.style.getPropertyValue("--reveal-delay")) {
                item.style.setProperty("--reveal-delay", `${Math.min(index * step, 480)}ms`);
            }
        });
    });

    const revealElements = document.querySelectorAll("[data-reveal]");
    if ("IntersectionObserver" in window && revealElements.length > 0) {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-revealed");
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: "0px 0px -40px 0px" }
        );

        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add("is-revealed"));
    }

    // 3. Animated Number Counters ([data-counter])
    const counterElements = document.querySelectorAll("[data-counter]");
    if ("IntersectionObserver" in window && counterElements.length > 0) {
        const animateCounter = (el) => {
            const target = Number.parseFloat(el.dataset.counter || "0");
            const decimals = Number.parseInt(el.dataset.decimals || "0", 10);
            const duration = Number.parseInt(el.dataset.duration || "1400", 10);
            const startTime = performance.now();

            const tick = (now) => {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 4);
                const current = target * eased;
                el.textContent = current.toFixed(decimals);

                if (progress < 1) {
                    window.requestAnimationFrame(tick);
                } else {
                    el.textContent = target.toFixed(decimals);
                }
            };

            window.requestAnimationFrame(tick);
        };

        const counterObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.4 }
        );

        counterElements.forEach((el) => counterObserver.observe(el));
    }

    if (!isFinePointer) {
        return;
    }

    // 4. Proximity Cursor Border Spotlight & Ambient Cursor Aurora
    const bentoCards = Array.from(document.querySelectorAll(".bento-card"));
    const ambientGlow = document.getElementById("ambient-cursor-glow");
    let pointerX = -999;
    let pointerY = -999;
    let pointerFrame = false;

    const updatePointerEffects = () => {
        if (ambientGlow) {
            ambientGlow.style.transform = `translate3d(${pointerX}px, ${pointerY}px, 0)`;
        }

        bentoCards.forEach((card) => {
            const rect = card.getBoundingClientRect();
            if (rect.bottom < -120 || rect.top > window.innerHeight + 120) {
                return;
            }

            const localX = pointerX - rect.left;
            const localY = pointerY - rect.top;
            const nearX = pointerX >= rect.left - 180 && pointerX <= rect.right + 180;
            const nearY = pointerY >= rect.top - 180 && pointerY <= rect.bottom + 180;
            const inside = localX >= 0 && localX <= rect.width && localY >= 0 && localY <= rect.height;

            if (nearX && nearY) {
                card.style.setProperty("--mx", `${localX}px`);
                card.style.setProperty("--my", `${localY}px`);
                card.style.setProperty("--border-glow-opacity", "1");
                card.style.setProperty("--spotlight-opacity", inside ? "1" : "0.35");
            } else {
                card.style.setProperty("--border-glow-opacity", "0");
                card.style.setProperty("--spotlight-opacity", "0");
            }
        });

        pointerFrame = false;
    };

    document.addEventListener("pointermove", (event) => {
        pointerX = event.clientX;
        pointerY = event.clientY;
        if (!pointerFrame) {
            window.requestAnimationFrame(updatePointerEffects);
            pointerFrame = true;
        }
    }, { passive: true });

    // 5. 3D Perspective Tilt ([data-tilt])
    document.querySelectorAll("[data-tilt]").forEach((el) => {
        const maxTilt = Number.parseFloat(el.dataset.tilt || "5");

        el.addEventListener("pointerenter", () => {
            el.classList.add("is-tilting");
        });

        el.addEventListener("pointermove", (event) => {
            const rect = el.getBoundingClientRect();
            const normX = (event.clientX - rect.left) / rect.width - 0.5;
            const normY = (event.clientY - rect.top) / rect.height - 0.5;
            el.style.setProperty("--rx", `${(-normY * maxTilt * 2).toFixed(2)}deg`);
            el.style.setProperty("--ry", `${(normX * maxTilt * 2).toFixed(2)}deg`);
        });

        el.addEventListener("pointerleave", () => {
            el.classList.remove("is-tilting");
            el.style.setProperty("--rx", "0deg");
            el.style.setProperty("--ry", "0deg");
        });
    });

    // 6. Magnetic Pull Buttons ([data-magnetic])
    document.querySelectorAll("[data-magnetic]").forEach((btn) => {
        const strength = Number.parseFloat(btn.dataset.magnetic || "0.22");

        btn.addEventListener("pointermove", (event) => {
            const rect = btn.getBoundingClientRect();
            const deltaX = (event.clientX - (rect.left + rect.width / 2)) * strength;
            const deltaY = (event.clientY - (rect.top + rect.height / 2)) * strength;
            btn.style.transform = `translate3d(${deltaX.toFixed(1)}px, ${deltaY.toFixed(1)}px, 0)`;
        });

        btn.addEventListener("pointerleave", () => {
            btn.style.transform = "";
        });
    });
});
