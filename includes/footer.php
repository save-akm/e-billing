<?php
// Footer component
?>
<footer class="footer footer-center 2xl:p-4 p-3 bg-color-main text-white">
    <aside>
        <p>Copyright ©
            <?php echo date('Y'); ?> - <?= APP_NAME ?> (v<?= APP_VERSION ?>) สงวนลิขสิทธิ์
        </p>
    </aside>
</footer>

<!-- =================== Start Script ======================= -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/th.js"></script>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
<script defer src="<?= APP_URL ?>/assets/js/alpine.min.js"></script>
<!-- =================== End Script ======================= -->

<script>
    lucide.createIcons();
</script>

<script>
    document.addEventListener("click", async (e) => {

        let link = e.target.closest("a")

        if (!link) return

        // Condition: SPA only between specific pages
        const allowedPages = ["show_bill.php", "create_bill.php"];
        const isCurrentPageAllowed = allowedPages.some(page => location.pathname.includes(page));
        const isTargetPageAllowed = allowedPages.some(page => link.href.includes(page));

        if (!isCurrentPageAllowed || !isTargetPageAllowed) return;


        // skip external / new tab
        if (link.target === "_blank") return
        if (link.href.includes("#")) return
        if (link.origin !== location.origin) return
        if (link.href.includes("logout.php")) return


        e.preventDefault()

        await navigate(link.href)

    })

    async function navigate(url) {

        try {
            let res = await fetch(url, {
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })

            let html = await res.text()

            let parser = new DOMParser()
            let doc = parser.parseFromString(html, "text/html")

            let newContent = doc.querySelector("#app-content")

            if (!newContent) {
                window.location.href = url;
                return;
            }

            let container = document.querySelector("#app-content")
            container.innerHTML = newContent.innerHTML

            // Execute Scripts manually
            const scripts = container.querySelectorAll("script")
            scripts.forEach(oldScript => {
                const newScript = document.createElement("script")
                Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value))
                newScript.textContent = oldScript.textContent
                document.body.appendChild(newScript)
                // document.body.removeChild(newScript); // Optional cleanup
            })

            history.pushState({}, "", url)

            // Re-init icons
            if (window.lucide) lucide.createIcons()

            // Re-init Alpine
            if (window.Alpine) {
                Alpine.initTree(container)
            }
        } catch (err) {
            console.error("SPA Navigation failed", err);
            window.location.href = url;
        }

    }

    window.addEventListener("popstate", () => {
        // Simple reload on popstate to ensure clean state, or handle SPA back
        window.location.reload();
    })
</script>