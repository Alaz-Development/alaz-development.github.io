/* Google Tag Manager + Meta Pixel + WhatsApp Dönüşüm Takibi */
window.dataLayer = window.dataLayer || [];
function gtag() {
    window.dataLayer.push(arguments);
}
window.gtag = gtag;
gtag("js", new Date());

/* 1) Google Tag Manager */
(function () {
    var script = document.createElement("script");
    script.async = true;
    script.src = "https://www.googletagmanager.com/gtm.js?id=GTM-PMMQLJNF";
    (document.head || document.documentElement).appendChild(script);
})();

/* 2) Meta Pixel (1851953602711787) */
(function (f, b, e, v, n, t, s) {
    if (f.fbq) return;
    n = f.fbq = function () {
        n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
    };
    if (!f._fbq) f._fbq = n;
    n.push = n;
    n.loaded = !0;
    n.version = "2.0";
    n.queue = [];
    t = b.createElement(e);
    t.async = !0;
    t.src = v;
    s = b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t, s);
})(window, document, "script", "https://connect.facebook.net/en_US/fbevents.js");

window.fbq("init", "1851953602711787");
window.fbq("track", "PageView");

/* 3) WhatsApp (wa.me) Tıklama -> Meta 'Contact' & GTM 'whatsapp_click' */
document.addEventListener("click", function (e) {
    var link = e.target && e.target.closest ? e.target.closest('a[href*="wa.me/"]') : null;
    if (!link) return;

    var label = (link.getAttribute("data-track") || link.textContent || "whatsapp")
        .replace(/\s+/g, " ")
        .trim();
    var page = window.location.pathname || "/";

    if (typeof window.fbq === "function") {
        window.fbq("track", "Contact", {
            content_name: label,
            content_category: page
        });
    }

    window.dataLayer.push({
        event: "whatsapp_click",
        button_label: label,
        page_path: page
    });
});
