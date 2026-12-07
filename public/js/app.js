/* Task Manager — small, dependency-free behaviours. */
(function () {
    "use strict";

    const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || "";

    const request = async (url, options = {}) => {
        const response = await fetch(url, {
            headers: {
                "X-CSRF-TOKEN": csrf(),
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
                ...(options.headers || {}),
            },
            ...options,
        });

        if (!response.ok) {
            throw new Error("Request failed: " + response.status);
        }

        return response.status === 204 ? null : response.json();
    };

    /* ------------------------------------------------------------- modals */

    const openModal = (id, trigger) => {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.add("is-open");
        document.body.style.overflow = "hidden";

        const date = trigger?.dataset?.date;
        if (date) {
            const input = modal.querySelector('[name="due_date"]');
            if (input) {
                input.value = date;
                const allDay = modal.querySelector('[name="all_day"]');
                if (allDay) allDay.checked = true;
            }
        }

        const title = modal.querySelector('[name="title"]');
        setTimeout(() => title?.focus(), 40);
    };

    const closeModal = (modal) => {
        modal.classList.remove("is-open");
        if (!document.querySelector(".modal.is-open")) {
            document.body.style.overflow = "";
        }
    };

    document.addEventListener("click", (event) => {
        const opener = event.target.closest("[data-modal-open]");
        if (opener) {
            event.preventDefault();
            openModal(opener.dataset.modalOpen, opener);
            return;
        }

        const closer = event.target.closest("[data-modal-close]");
        if (closer) {
            event.preventDefault();
            closeModal(closer.closest(".modal"));
            return;
        }

        if (event.target.classList.contains("modal-backdrop")) {
            closeModal(event.target.closest(".modal"));
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            document.querySelectorAll(".modal.is-open").forEach(closeModal);
            document.querySelectorAll(".dropdown-panel.is-open").forEach((panel) => panel.classList.remove("is-open"));
        }

        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === "k") {
            event.preventDefault();
            document.querySelector(".quick-search input")?.focus();
        }
    });

    /* ----------------------------------------------------------- dropdowns */

    document.addEventListener("click", (event) => {
        const trigger = event.target.closest("[data-dropdown]");
        const panel = trigger ? document.getElementById(trigger.dataset.dropdown) : null;

        document.querySelectorAll(".dropdown-panel.is-open").forEach((open) => {
            if (open !== panel) open.classList.remove("is-open");
        });

        if (panel) {
            event.preventDefault();
            panel.classList.toggle("is-open");
            if (panel.classList.contains("is-open") && panel.dataset.feed !== undefined) {
                loadFeed(panel);
            }
        }
    });

    /* -------------------------------------------------------------- theme */

    const applyTheme = (theme) => {
        document.documentElement.classList.toggle("theme-dark", theme === "dark");
        document.querySelectorAll("[data-theme-label]").forEach((label) => {
            label.textContent = theme === "dark" ? "Dark" : "Light";
        });
        document.querySelectorAll("[data-theme-toggle]").forEach((button) => {
            button.setAttribute("aria-pressed", theme === "dark" ? "true" : "false");
        });
        try { localStorage.setItem("theme", theme); } catch (e) {}
    };

    document.addEventListener("click", async (event) => {
        const button = event.target.closest("[data-theme-toggle]");
        if (!button) return;

        const next = document.documentElement.classList.contains("theme-dark") ? "light" : "dark";
        applyTheme(next);

        try {
            await request("/settings/theme", {
                method: "PATCH",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ theme: next }),
            });
        } catch (error) {
            /* The visual switch still works offline; the server just won't remember it. */
        }
    });

    /* ---------------------------------------------------------- task toggle */

    document.addEventListener("submit", async (event) => {
        const form = event.target.closest("form[data-toggle-task]");
        if (!form) return;

        event.preventDefault();
        const task = form.closest(".task");

        try {
            const data = await request(form.action, { method: "POST", body: new FormData(form) });
            const done = data.status === "completed";

            task?.classList.toggle("is-done", done);
            form.querySelector(".task-check")?.classList.toggle("is-checked", done);
            task?.querySelectorAll(".js-status-pill").forEach((pill) => {
                pill.textContent = data.label;
                pill.className = "pill js-status-pill " + (done ? "pill-ok" : "pill-info");
            });

            if (done && data.next_due) {
                toast("Next repeat scheduled for " + new Date(data.next_due).toLocaleDateString());
            }
        } catch (error) {
            form.submit();
        }
    });

    /* --------------------------------------------------------- subtask toggle */

    document.addEventListener("click", async (event) => {
        const button = event.target.closest("[data-subtask-toggle]");
        if (!button) return;

        try {
            const data = await request(button.dataset.subtaskToggle, { method: "PATCH" });
            button.classList.toggle("is-checked", data.is_done);
            button.closest(".subtask")?.classList.toggle("is-done", data.is_done);

            const holder = button.closest(".task");
            const fill = holder?.querySelector(".subtask-bar span");
            const label = holder?.querySelector(".subtask-progress .pct");
            if (fill && data.progress !== null) fill.style.width = data.progress + "%";
            if (label && data.progress !== null) label.textContent = data.progress + "%";
        } catch (error) {
            window.location.reload();
        }
    });

    /* ------------------------------------------------------------ confirms */

    document.addEventListener("submit", (event) => {
        const form = event.target.closest("form[data-confirm]");
        if (form && !window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });

    /* ------------------------------------------------------- filter selects */

    document.querySelectorAll("[data-auto-submit]").forEach((control) => {
        control.addEventListener("change", () => control.form?.submit());
    });

    /* ------------------------------------------------------------ search box */

    const search = document.querySelector("[data-live-search]");
    if (search) {
        let timer;
        search.addEventListener("input", () => {
            clearTimeout(timer);
            timer = setTimeout(() => search.form?.submit(), 380);
        });
    }

    /* ---------------------------------------------------------- sidebar nav */

    document.querySelector("[data-sidebar-toggle]")?.addEventListener("click", () => {
        document.querySelector(".sidebar")?.classList.toggle("is-open");
    });

    /* ------------------------------------------------------------- feed */

    async function loadFeed(panel) {
        try {
            const data = await request("/notifications/feed");
            const badge = document.querySelector("[data-unread-count]");

            if (badge) {
                badge.textContent = data.unread;
                badge.style.display = data.unread ? "" : "none";
            }

            if (!data.items.length) {
                panel.innerHTML =
                    '<div class="dropdown-head">Notifications</div><div class="empty" style="padding:22px 10px"><p>Nothing yet. Reminders show up here.</p></div>';
                return;
            }

            panel.innerHTML =
                '<div class="dropdown-head"><span>Notifications</span><span class="muted">' +
                (data.unread ? data.unread + " unread" : "All read") +
                "</span></div>" +
                data.items
                    .map(
                        (item) =>
                            '<a class="dropdown-item" href="' +
                            (item.url || "/notifications") +
                            '"><div><div>' +
                            escapeHtml(item.title) +
                            '</div><div class="muted">' +
                            escapeHtml(item.body || "") +
                            " · " +
                            escapeHtml(item.time) +
                            "</div></div></a>"
                    )
                    .join("") +
                '<a class="dropdown-item" href="/notifications" style="justify-content:center;font-weight:600">See all</a>';
        } catch (error) {
            panel.innerHTML = '<div class="empty" style="padding:18px"><p>Could not load notifications.</p></div>';
        }
    }

    /* -------------------------------------------------------------- toast */

    function toast(message, isError) {
        let stack = document.querySelector(".toast-stack");
        if (!stack) {
            stack = document.createElement("div");
            stack.className = "toast-stack";
            document.body.appendChild(stack);
        }

        const element = document.createElement("div");
        element.className = "toast" + (isError ? " toast-error" : "");
        element.textContent = message;
        stack.appendChild(element);

        setTimeout(() => {
            element.style.opacity = "0";
            element.style.transform = "translateY(8px)";
            element.style.transition = "all 200ms ease";
            setTimeout(() => element.remove(), 220);
        }, 3200);
    }

    function escapeHtml(value) {
        const div = document.createElement("div");
        div.textContent = value == null ? "" : String(value);
        return div.innerHTML;
    }

    /* ------------------------------------------------------- task form bits */

    document.addEventListener("click", (event) => {
        const add = event.target.closest("[data-add-subtask]");
        if (!add) return;

        const rows = add.closest("[data-task-fields]")?.querySelector("[data-subtask-rows]");
        if (!rows) return;

        const input = document.createElement("input");
        input.className = "input";
        input.type = "text";
        input.name = "subtasks[]";
        input.maxLength = 255;
        input.placeholder = "Add a step";
        rows.appendChild(input);
        input.focus();
    });

    document.addEventListener("change", (event) => {
        const target = event.target;

        if (target.matches("[data-recurrence]")) {
            const extra = target.closest("[data-task-fields]")?.querySelector("[data-recurrence-extra]");
            if (extra) extra.hidden = !target.value;
        }

        if (target.matches("[data-all-day]")) {
            const time = target.closest("[data-task-fields]")?.querySelector('[name="due_time"]');
            if (time) {
                time.disabled = target.checked;
                if (target.checked) time.value = "";
            }
        }
    });

    document.querySelectorAll("[data-toast]").forEach((element) => {
        setTimeout(() => {
            element.style.opacity = "0";
            element.style.transition = "opacity 200ms ease";
            setTimeout(() => element.remove(), 220);
        }, 3600);
    });
})();
