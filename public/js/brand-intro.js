(function () {
    "use strict";

    const root = document.documentElement;
    const overlay = document.querySelector(".brand-intro");
    const mark = overlay?.querySelector(".brand-intro-mark");

    const finish = () => {
        window.clearTimeout(window.__ivmIntroFallback);
        window.__ivmIntroFallback = null;
        overlay?.remove();
        root.classList.remove("ivm-intro-active");
        document.querySelectorAll(".app, .auth").forEach((page) => {
            page.removeAttribute("inert");
            page.style.visibility = "";
        });
        document.body.style.overflow = "";
    };

    if (!root.classList.contains("ivm-intro-active") || !overlay || !mark || !Element.prototype.animate) {
        finish();
        return;
    }

    const getVisibleBrand = () => {
        return Array.from(document.querySelectorAll("[data-brand-target]")).find((target) => {
            const rect = target.getBoundingClientRect();
            return rect.width > 0
                && rect.height > 0
                && rect.right > 0
                && rect.bottom > 0
                && rect.left < window.innerWidth
                && rect.top < window.innerHeight;
        });
    };

    const animateIntro = async () => {
        const target = getVisibleBrand();
        const page = document.querySelector(".app, .auth");
        if (!target || !page) {
            finish();
            return;
        }

        const autoFocusTarget = page.querySelector("[autofocus]");
        page.setAttribute("inert", "");

        const pop = mark.animate([
            { opacity: 0, transform: "translate(-50%, -50%) scale(.72)" },
            { opacity: 1, transform: "translate(-50%, -50%) scale(1.045)", offset: 0.78 },
            { opacity: 1, transform: "translate(-50%, -50%) scale(1)" },
        ], {
            duration: 600,
            easing: "cubic-bezier(.2, .8, .2, 1)",
        });
        await pop.finished;
        pop.cancel();
        mark.style.opacity = "1";

        await new Promise((resolve) => window.setTimeout(resolve, 300));

        const start = mark.getBoundingClientRect();
        const end = target.getBoundingClientRect();
        const startStyle = window.getComputedStyle(mark);
        const endStyle = window.getComputedStyle(target);
        Object.assign(mark.style, {
            left: `${start.left}px`,
            top: `${start.top}px`,
            width: `${start.width}px`,
            height: `${start.height}px`,
            transform: "none",
        });

        const travel = mark.animate([
            {
                left: `${start.left}px`,
                top: `${start.top}px`,
                width: `${start.width}px`,
                height: `${start.height}px`,
                fontSize: startStyle.fontSize,
                borderRadius: startStyle.borderRadius,
                padding: startStyle.padding,
                backgroundColor: startStyle.backgroundColor,
                color: startStyle.color,
            },
            {
                left: `${end.left}px`,
                top: `${end.top}px`,
                width: `${end.width}px`,
                height: `${end.height}px`,
                fontSize: endStyle.fontSize,
                borderRadius: endStyle.borderRadius,
                padding: endStyle.padding,
                backgroundColor: endStyle.backgroundColor,
                color: endStyle.color,
            },
        ], {
            duration: 1000,
            easing: "cubic-bezier(.65, 0, .2, 1)",
        });
        await travel.finished;
        Object.assign(mark.style, {
            left: `${end.left}px`,
            top: `${end.top}px`,
            width: `${end.width}px`,
            height: `${end.height}px`,
            fontSize: endStyle.fontSize,
            borderRadius: endStyle.borderRadius,
            padding: endStyle.padding,
            backgroundColor: endStyle.backgroundColor,
            color: endStyle.color,
        });
        travel.cancel();

        page.style.visibility = "visible";
        const reveal = page.animate([
            { opacity: 0, transform: "translateY(8px)" },
            { opacity: 1, transform: "translateY(0)" },
        ], {
            duration: 600,
            easing: "cubic-bezier(.2, .8, .2, 1)",
        });
        const fade = overlay.animate(
            [{ opacity: 1 }, { opacity: 0 }],
            { duration: 450, delay: 150, easing: "ease-out" }
        );

        await Promise.all([reveal.finished, fade.finished]);
        finish();
        if (autoFocusTarget) autoFocusTarget.focus({ preventScroll: true });
    };

    document.body.style.overflow = "hidden";
    animateIntro().catch((error) => {
        console.error("IVM brand intro animation failed.", error);
        finish();
    });
})();
