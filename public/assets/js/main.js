/* Alaz Development — Tema 2 */
(function () {
    "use strict";

    var root = document.documentElement;
    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    /* ---------- Üst menü: kaydırınca zemin ---------- */
    var header = document.querySelector("[data-header]");
    function onScrollHeader() {
        header.classList.toggle("is-scrolled", window.scrollY > 16);
    }
    onScrollHeader();
    window.addEventListener("scroll", onScrollHeader, { passive: true });

    /* ---------- Mobil menü ---------- */
    var toggle = document.querySelector("[data-menu-toggle]");
    var nav = document.getElementById("site-nav");
    var toggleLabel = toggle.querySelector(".sr");

    function setMenu(open) {
        toggle.setAttribute("aria-expanded", String(open));
        toggleLabel.textContent = open ? "Menüyü kapat" : "Menüyü aç";
        nav.classList.toggle("is-open", open);
        root.classList.toggle("menu-open", open);
    }

    toggle.addEventListener("click", function () {
        setMenu(toggle.getAttribute("aria-expanded") !== "true");
    });
    nav.addEventListener("click", function (e) {
        if (e.target.closest("a")) setMenu(false);
    });
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && nav.classList.contains("is-open")) {
            setMenu(false);
            toggle.focus();
        }
    });

    /* ---------- Yükleniş anı ---------- */
    document.querySelectorAll("[data-reveal]").forEach(function (el, idx) {
        el.style.setProperty("--i", idx);
    });

    function start() {
        requestAnimationFrame(function () {
            root.classList.add("is-ready");
            // İkonlar yerine oturduktan sonra kaydırma tepkisi hızlansın
            setTimeout(function () { root.classList.add("is-settled"); }, reduceMotion ? 0 : 2400);
        });
    }

    if (document.fonts && document.fonts.ready) {
        Promise.race([
            document.fonts.ready,
            new Promise(function (r) { setTimeout(r, 900); })
        ]).then(start);
    } else {
        start();
    }

    /* ---------- Sahne: kaydırınca dönen yörünge, imlece hafif tepki ---------- */
    var stage = document.querySelector("[data-stage]");
    if (stage && !reduceMotion) {
        var spinTicking = false;
        function updateSpin() {
            spinTicking = false;
            var y = Math.min(window.scrollY, window.innerHeight * 1.2);
            stage.style.setProperty("--spin", (y * 0.06).toFixed(2) + "deg");
        }
        window.addEventListener("scroll", function () {
            if (!spinTicking) { spinTicking = true; requestAnimationFrame(updateSpin); }
        }, { passive: true });

        if (window.matchMedia("(pointer: fine)").matches) {
            var hero = stage.closest(".hero");
            hero.addEventListener("pointermove", function (e) {
                var r = stage.getBoundingClientRect();
                var px = (e.clientX - (r.left + r.width / 2)) / r.width;
                var py = (e.clientY - (r.top + r.height / 2)) / r.height;
                stage.style.setProperty("--px", Math.max(-1, Math.min(1, px)).toFixed(3));
                stage.style.setProperty("--py", Math.max(-1, Math.min(1, py)).toFixed(3));
            });
            hero.addEventListener("pointerleave", function () {
                stage.style.setProperty("--px", 0);
                stage.style.setProperty("--py", 0);
            });
        }
    }

    /* ---------- Güneşin içinde yükselen kıvılcımlar ---------- */
    var canvas = document.querySelector("[data-embers]");
    if (canvas && !reduceMotion) {
        var ctx = canvas.getContext("2d");
        var box = canvas.parentElement;
        var w = 0, h = 0;
        var embers = [];
        var running = false;
        var visible = true;

        function spawn(anywhere) {
            return {
                x: w * (0.15 + Math.random() * 0.7),
                y: anywhere ? Math.random() * h : h + 6,
                r: 0.6 + Math.random() * 1.6,
                vy: 0.2 + Math.random() * 0.55,
                drift: (Math.random() - 0.5) * 0.25,
                phase: Math.random() * Math.PI * 2,
                amber: Math.random() > 0.55
            };
        }

        function resize() {
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            w = box.clientWidth;
            h = box.clientHeight;
            canvas.width = Math.round(w * dpr);
            canvas.height = Math.round(h * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            var target = Math.round(Math.max(18, Math.min(46, w / 9)));
            while (embers.length < target) embers.push(spawn(true));
            embers.length = target;
        }

        function frame() {
            if (!running) return;
            ctx.clearRect(0, 0, w, h);
            ctx.globalCompositeOperation = "lighter";
            for (var i = 0; i < embers.length; i++) {
                var e = embers[i];
                e.phase += 0.025;
                e.y -= e.vy;
                e.x += e.drift + Math.sin(e.phase) * 0.22;
                if (e.y < -6) { embers[i] = spawn(false); continue; }
                var a = Math.max(0, Math.min(1, (e.y / h) * 1.3)) * 0.85;
                var c = e.amber ? "255,180,0" : "255,107,0";
                ctx.beginPath();
                ctx.fillStyle = "rgba(" + c + "," + a.toFixed(3) + ")";
                ctx.shadowColor = "rgba(" + c + ",.9)";
                ctx.shadowBlur = 7;
                ctx.arc(e.x, e.y, e.r, 0, Math.PI * 2);
                ctx.fill();
            }
            requestAnimationFrame(frame);
        }

        function setRunning(on) {
            if (on === running) return;
            running = on;
            if (on) requestAnimationFrame(frame);
        }

        resize();
        window.addEventListener("resize", resize);

        if ("IntersectionObserver" in window) {
            new IntersectionObserver(function (entries) {
                visible = entries[0].isIntersecting;
                setRunning(visible && !document.hidden);
            }).observe(box);
        }
        document.addEventListener("visibilitychange", function () {
            setRunning(visible && !document.hidden);
        });
        setRunning(true);
    }

    /* ---------- E-posta adresini kopyala ---------- */
    var copyBtn = document.querySelector("[data-copy]");
    if (copyBtn) {
        var label = copyBtn.querySelector("[data-copy-label]");
        var original = label.textContent;
        var timer;

        copyBtn.addEventListener("click", function () {
            var text = copyBtn.getAttribute("data-copy");
            var done = function () {
                label.textContent = "Adres kopyalandı";
                copyBtn.classList.add("is-done");
                clearTimeout(timer);
                timer = setTimeout(function () {
                    label.textContent = original;
                    copyBtn.classList.remove("is-done");
                }, 2200);
            };
            var fail = function () {
                label.textContent = "Kopyalanamadı, adresi seçip kopyalayın";
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done, fail);
            } else {
                var ta = document.createElement("textarea");
                ta.value = text;
                ta.setAttribute("readonly", "");
                ta.style.position = "absolute";
                ta.style.left = "-9999px";
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand("copy") ? done() : fail(); }
                catch (err) { fail(); }
                document.body.removeChild(ta);
            }
        });
    }
})();
