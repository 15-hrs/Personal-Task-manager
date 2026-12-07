(function () {
    try {
        if (sessionStorage.getItem("ivm-intro-played") === "1") return;
        sessionStorage.setItem("ivm-intro-played", "1");

        if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

        document.documentElement.classList.add("ivm-intro-active");
        window.__ivmIntroFallback = window.setTimeout(function () {
            document.documentElement.classList.remove("ivm-intro-active");
            document.querySelector(".brand-intro")?.remove();
            document.querySelectorAll(".app, .auth").forEach(function (page) {
                page.removeAttribute("inert");
                page.style.visibility = "";
            });
            document.body.style.overflow = "";
            window.__ivmIntroFallback = null;
        }, 6000);
    } catch (error) {
        console.warn("IVM brand intro skipped because session storage is unavailable.", error);
    }

    window.addEventListener("error", function (event) {
        if (!event.target?.matches?.('script[src*="brand-intro.js"]')) return;
        window.clearTimeout(window.__ivmIntroFallback);
        window.__ivmIntroFallback = null;
        document.documentElement.classList.remove("ivm-intro-active");
        document.querySelector(".brand-intro")?.remove();
        document.querySelectorAll(".app, .auth").forEach(function (page) {
            page.removeAttribute("inert");
        });
        document.body.style.overflow = "";
    }, true);
})();
