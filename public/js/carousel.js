(function () {
    function initCarousel(root) {
        var track = root.querySelector('[data-track]');
        var slides = root.querySelectorAll('[data-slide]');
        var btnPrev = root.querySelector('[data-prev]');
        var btnNext = root.querySelector('[data-next]');
        var dotsBox = root.querySelector('[data-dots]');
        var delay = parseInt(root.getAttribute('data-interval'), 10) || 4000;
        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var timer = null;
        var hovering = false;
        var ticking = false;

        if (!track || slides.length === 0) return;

        // ---- ukuran ----
        function gap() { return parseFloat(getComputedStyle(track).columnGap) || 0; }
        function stepSize() { return slides[0].getBoundingClientRect().width + gap(); }
        function perView() { return Math.max(1, Math.round((track.clientWidth + gap()) / stepSize())); }
        function maxIndex() { return Math.max(0, slides.length - perView()); }
        function currentIndex() { return Math.min(maxIndex(), Math.round(track.scrollLeft / stepSize())); }

        // ---- pergerakan ----
        function goTo(index) {
            index = Math.max(0, Math.min(maxIndex(), index));
            track.scrollTo({ left: index * stepSize(), behavior: reduceMotion ? 'auto' : 'smooth' });
        }
        function next() { var i = currentIndex(); goTo(i >= maxIndex() ? 0 : i + 1); }
        function prev() { var i = currentIndex(); goTo(i <= 0 ? maxIndex() : i - 1); }

        // ---- titik indikator ----
        function updateDots() {
            var active = currentIndex();
            for (var i = 0; i < dotsBox.children.length; i++) {
                dotsBox.children[i].classList.toggle('active', i === active);
            }
        }
        function buildDots() {
            dotsBox.innerHTML = '';
            var count = maxIndex() + 1;
            root.classList.toggle('evt-static', count <= 1);

            for (var i = 0; i < count; i++) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'evt-dot';
                dot.setAttribute('aria-label', 'Ke posisi ' + (i + 1));
                (function (n) {
                    dot.addEventListener('click', function () { goTo(n); start(); });
                })(i);
                dotsBox.appendChild(dot);
            }
            updateDots();
        }

        // ---- geser otomatis ----
        function stop() {
            if (timer) { clearInterval(timer); timer = null; }
        }
        function start() {
            stop();
            if (reduceMotion || maxIndex() === 0) return;
            timer = setInterval(function () {
                if (!hovering && !document.hidden) next();
            }, delay);
        }

        // ---- event ----
        btnNext.addEventListener('click', function () { next(); start(); });
        btnPrev.addEventListener('click', function () { prev(); start(); });

        track.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(function () { updateDots(); ticking = false; });
        });

        root.addEventListener('mouseenter', function () { hovering = true; });
        root.addEventListener('mouseleave', function () { hovering = false; });
        root.addEventListener('focusin', function () { hovering = true; });
        root.addEventListener('focusout', function () { hovering = false; });
        root.addEventListener('touchstart', function () { hovering = true; }, { passive: true });
        root.addEventListener('touchend', function () {
            setTimeout(function () { hovering = false; }, 2500);
        }, { passive: true });

        window.addEventListener('resize', function () { buildDots(); start(); });

        buildDots();
        start();
    }

    function initAll() {
        document.querySelectorAll('[data-carousel]').forEach(initCarousel);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();