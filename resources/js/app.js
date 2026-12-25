import "./bootstrap";
import "./recall";

document.querySelectorAll("[data-password-toggle]").forEach((passwordToggle) => {
    const passwordField = document.getElementById(
        passwordToggle.getAttribute("aria-controls"),
    );

    if (!passwordField) return;

    const showIcon = passwordToggle.querySelector(
        '[data-password-icon="show"]',
    );
    const hideIcon = passwordToggle.querySelector(
        '[data-password-icon="hide"]',
    );

    passwordToggle.addEventListener("click", () => {
        const isVisible = passwordField.type === "text";
        passwordField.type = isVisible ? "password" : "text";
        passwordToggle.setAttribute("aria-pressed", String(!isVisible));
        passwordToggle.setAttribute(
            "aria-label",
            isVisible ? "Show password" : "Hide password",
        );
        showIcon?.classList.toggle("hidden", !isVisible);
        hideIcon?.classList.toggle("hidden", isVisible);
    });
});

const backToTop = document.querySelector("[data-back-to-top]");

if (backToTop) {
    let visibilityFrame = null;

    const updateVisibility = () => {
        visibilityFrame = null;
        const visible = window.scrollY > 320;

        backToTop.classList.toggle("pointer-events-none", !visible);
        backToTop.classList.toggle("pointer-events-auto", visible);
        backToTop.classList.toggle("invisible", !visible);
        backToTop.classList.toggle("visible", visible);
        backToTop.classList.toggle("translate-y-2", !visible);
        backToTop.classList.toggle("translate-y-0", visible);
        backToTop.classList.toggle("opacity-0", !visible);
        backToTop.classList.toggle("opacity-100", visible);
        backToTop.setAttribute("aria-hidden", String(!visible));
        backToTop.tabIndex = visible ? 0 : -1;
    };

    const scheduleVisibilityUpdate = () => {
        if (visibilityFrame !== null) return;
        visibilityFrame = window.requestAnimationFrame(updateVisibility);
    };

    window.addEventListener("scroll", scheduleVisibilityUpdate, {
        passive: true,
    });
    window.addEventListener("resize", scheduleVisibilityUpdate);
    updateVisibility();
}

const landingHero = document.querySelector(".landing-hero");
const landingGrid = landingHero?.querySelector(".landing-grid");

if (landingHero && landingGrid) {
    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    );

    landingHero.addEventListener("pointermove", (event) => {
        if (reducedMotion.matches || event.pointerType === "touch") return;

        const bounds = landingHero.getBoundingClientRect();
        landingGrid.style.setProperty(
            "--landing-glow-x",
            `${event.clientX - bounds.left}px`,
        );
        landingGrid.style.setProperty(
            "--landing-glow-y",
            `${event.clientY - bounds.top}px`,
        );
        landingHero.classList.add("is-grid-glowing");
    });

    landingHero.addEventListener("pointerleave", () => {
        landingHero.classList.remove("is-grid-glowing");
    });
}

const brandMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

document
    .querySelectorAll(".recall-landing [data-brand-kind=image]")
    .forEach((brand) => {
        brand.addEventListener("pointermove", (event) => {
            if (brandMotion.matches || event.pointerType === "touch") return;

            const bounds = brand.getBoundingClientRect();
            brand.style.setProperty(
                "--brand-glow-x",
                `${event.clientX - bounds.left}px`,
            );
            brand.style.setProperty(
                "--brand-glow-y",
                `${event.clientY - bounds.top}px`,
            );
            brand.classList.add("is-glowing");
        });

        brand.addEventListener("pointerleave", () => {
            brand.classList.remove("is-glowing");
        });
    });

const featureIntro = document.querySelector("[data-feature-intro]");
const introMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

if (
    featureIntro &&
    !introMotion.matches &&
    "IntersectionObserver" in window
) {
    let introObserver = null;
    const revealIntro = () => {
        featureIntro.classList.remove("feature-intro-pending");
        featureIntro.classList.add("feature-intro-visible");
        introObserver?.disconnect();
    };

    featureIntro.classList.add("feature-intro-pending");
    introObserver = new IntersectionObserver(
        (entries) => {
            if (entries.some((entry) => entry.isIntersecting)) revealIntro();
        },
        { threshold: 0.2 },
    );
    introObserver.observe(featureIntro);
    introMotion.addEventListener("change", (event) => {
        if (event.matches) revealIntro();
    });
}

const themeToggle = document.querySelector("[data-theme-toggle]");

if (themeToggle) {
    const root = document.documentElement;
    const moonIcon = themeToggle.querySelector('[data-theme-icon="moon"]');
    const sunIcon = themeToggle.querySelector('[data-theme-icon="sun"]');
    const themeColor = document.querySelector('meta[name="theme-color"]');

    const setIcon = (icon, isVisible) => {
        if (!icon) return;
        icon.classList.toggle("scale-0", !isVisible);
        icon.classList.toggle("rotate-90", !isVisible);
        icon.classList.toggle("opacity-0", !isVisible);
    };

    const setTheme = (isDark) => {
        root.dataset.theme = isDark ? "dark" : "light";
        themeToggle.setAttribute("aria-pressed", String(isDark));
        themeToggle.setAttribute(
            "aria-label",
            isDark ? "Switch to light mode" : "Switch to dark mode",
        );
        setIcon(moonIcon, !isDark);
        setIcon(sunIcon, isDark);
        if (themeColor)
            themeColor.setAttribute("content", isDark ? "#0f172a" : "#FFFFFF");
    };

    setTheme(root.dataset.theme === "dark");
    themeToggle.addEventListener("click", () => {
        const next = root.dataset.theme !== "dark";
        setTheme(next);
        try {
            localStorage.setItem("recall-theme", next ? "dark" : "light");
        } catch (error) {
            // ignore storage failures
        }
    });
}

const featureLoop = document.querySelector("[data-feature-loop]");

if (featureLoop) {
    const cards = [...featureLoop.querySelectorAll("[data-feature-card]")];
    const explanation = document.querySelector("[data-feature-explanation]");
    const startButton = featureLoop.querySelector("[data-loop-start]");
    const toggleButton = document.querySelector("[data-loop-toggle]");
    const loopIcon = featureLoop.querySelector("[data-loop-icon]");
    const loopHint = document.querySelector("[data-loop-hint]");
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    const desktop = window.matchMedia("(min-width: 900px)");
    const sequence = [1, 2, 4, 3];
    let activeStep = null;
    let running = false;
    let loopTimer = null;
    let iconAnimation = null;
    let activeDashAnimation = null;

    const motionAllowed = () => !reducedMotion.matches;

    const render = () => {
        cards.forEach((card) => {
            card.setAttribute(
                "aria-pressed",
                String(Number(card.dataset.step) === activeStep),
            );
        });

        featureLoop.querySelectorAll("[data-loop-arrow]").forEach((arrow) => {
            const active = Number(arrow.dataset.loopArrow) === activeStep;
            arrow.setAttribute("stroke", active ? "#2563EB" : "#BFDBFE");
            arrow.setAttribute("stroke-dasharray", active ? "none" : "6 6");
        });
        featureLoop
            .querySelectorAll("[data-loop-marker] path")
            .forEach((marker) => {
                const active =
                    Number(marker.parentElement.dataset.loopMarker) ===
                    activeStep;
                marker.setAttribute("stroke", active ? "#2563EB" : "#BFDBFE");
            });

        featureLoop.querySelectorAll("[data-loop-dash]").forEach((dash) => {
            dash.classList.toggle(
                "hidden",
                !motionAllowed() ||
                    !desktop.matches ||
                    Number(dash.dataset.loopDash) !== activeStep,
            );
        });

        const card = cards.find(
            (item) => Number(item.dataset.step) === activeStep,
        );
        explanation.textContent = card
            ? `Step ${activeStep}: ${card.dataset.title} — ${card.dataset.detail}`
            : "";

        activeDashAnimation?.cancel();
        activeDashAnimation = null;
        if (activeStep !== null && motionAllowed() && desktop.matches) {
            const dash = featureLoop.querySelector(
                `[data-loop-dash="${activeStep}"]`,
            );
            if (dash) {
                activeDashAnimation = dash.animate(
                    [{ strokeDashoffset: 0 }, { strokeDashoffset: -12 }],
                    { duration: 1000, easing: "linear", iterations: Infinity },
                );
            }
        }
    };

    const setActiveStep = (step) => {
        activeStep = step;
        render();
    };

    cards.forEach((card) => {
        const activate = () => setActiveStep(Number(card.dataset.step));
        card.addEventListener("mouseenter", activate);
        card.addEventListener("focus", activate);
        card.addEventListener("click", activate);
    });

    const updateControls = () => {
        [startButton, toggleButton].forEach((button) => {
            button.disabled = reducedMotion.matches;
            button.setAttribute("aria-pressed", String(running));
        });
        startButton.setAttribute(
            "aria-label",
            running ? "Pause the study loop" : "Play the study loop",
        );
        toggleButton.textContent = running ? "Pause loop" : "Play loop";
        loopHint.textContent = reducedMotion.matches
            ? "Loop animation is off because reduced motion is enabled."
            : "Select a feature or play the loop to follow the flow.";
    };

    const stopLoop = () => {
        window.clearInterval(loopTimer);
        loopTimer = null;
        running = false;
        iconAnimation?.cancel();
        iconAnimation = null;
        updateControls();
        setActiveStep(null);
    };

    const toggleLoop = () => {
        if (!motionAllowed()) return;
        if (running) {
            stopLoop();
            return;
        }

        running = true;
        updateControls();
        iconAnimation = loopIcon.animate(
            [{ transform: "rotate(0deg)" }, { transform: "rotate(360deg)" }],
            { duration: 2000, easing: "linear", iterations: Infinity },
        );
        setActiveStep(sequence[0]);

        loopTimer = window.setInterval(() => {
            const index = sequence.indexOf(activeStep);
            setActiveStep(sequence[(index + 1) % sequence.length]);
        }, 2000);
    };

    startButton.addEventListener("click", toggleLoop);
    toggleButton.addEventListener("click", toggleLoop);

    const updateMotion = () => {
        if (reducedMotion.matches && running) stopLoop();
        updateControls();
        render();
    };

    reducedMotion.addEventListener("change", updateMotion);
    desktop.addEventListener("change", render);
    updateControls();
    render();
}

const studyTimeline = document.querySelector("[data-study-timeline]");

if (studyTimeline) {
    const steps = [...studyTimeline.querySelectorAll("[data-timeline-step]")];
    const track = studyTimeline.querySelector("[data-timeline-track]");
    const progress = studyTimeline.querySelector("[data-timeline-progress]");
    const detail = studyTimeline.querySelector("[data-timeline-detail]");
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    const desktop = window.matchMedia("(min-width: 64rem)");
    let revealObserver = null;
    let progressFrame = null;
    let selectedProgress = 0;

    const revealStep = (step) => {
        step.classList.remove("opacity-0", "translate-y-4");
        step.classList.add("opacity-100", "translate-y-0");
    };

    const selectStep = (step) => {
        steps.forEach((item) => {
            const selected = item === step;
            item.setAttribute("aria-pressed", String(selected));
        });
        selectedProgress = (steps.indexOf(step) + 1) / steps.length;
        detail.textContent = step.dataset.detail;
        scheduleProgressUpdate();
    };

    steps.forEach((step) => {
        step.addEventListener("mouseenter", () => selectStep(step));
        step.addEventListener("focus", () => selectStep(step));
        step.addEventListener("click", () => selectStep(step));
    });

    if (!reducedMotion.matches && "IntersectionObserver" in window) {
        steps.forEach((step) => {
            step.classList.remove("opacity-100", "translate-y-0");
            step.classList.add("opacity-0", "translate-y-4");
        });

        revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    revealStep(entry.target);
                    revealObserver.unobserve(entry.target);
                });
            },
            { threshold: 0.15 },
        );
        steps.forEach((step) => revealObserver.observe(step));
    }

    reducedMotion.addEventListener("change", (event) => {
        if (!event.matches) return;
        revealObserver?.disconnect();
        steps.forEach(revealStep);
    });

    const updateProgress = () => {
        progressFrame = null;
        const bounds = track.getBoundingClientRect();
        const scrollAmount = Math.min(
            1,
            Math.max(
                0,
                (window.innerHeight - bounds.top) /
                    (window.innerHeight + bounds.height),
            ),
        );
        const amount = Math.max(scrollAmount, selectedProgress);
        progress.style.transform = desktop.matches
            ? `scaleX(${amount})`
            : `scaleY(${amount})`;
    };

    const scheduleProgressUpdate = () => {
        if (progressFrame !== null) return;
        progressFrame = window.requestAnimationFrame(updateProgress);
    };

    window.addEventListener("scroll", scheduleProgressUpdate, {
        passive: true,
    });
    window.addEventListener("resize", scheduleProgressUpdate);
    desktop.addEventListener("change", scheduleProgressUpdate);
    scheduleProgressUpdate();
}
